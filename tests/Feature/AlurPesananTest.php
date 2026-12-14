<?php

namespace Tests\Feature;

use App\Models\Ikan;
use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Menguji alur belanja, CRUD ikan oleh admin, dan hak akses tiga peran: owner, admin, customer. */
class AlurPesananTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    private User $owner;
    private User $admin;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->owner = User::where('email', 'owner@cekcupang.test')->first();
        $this->admin = User::where('email', 'admin@cekcupang.test')->first();
        $this->customer = User::where('email', 'pelanggan@cekcupang.test')->first();
    }

    private function buatPesanan(int $qty = 1): Pesanan
    {
        $ikan = Ikan::where('stok', '>=', $qty)->where('aktif', true)->first();

        $this->actingAs($this->customer)
            ->withSession(['cart' => [$ikan->id => $qty]])
            ->post(route('checkout.store'), ['alamat' => 'Jl. Sudirman No. 12, Pekanbaru 28111', 'kurir' => 'JNE'])
            ->assertRedirect(route('pesanan.index'));

        return Pesanan::where('customer_id', $this->customer->id)->latest('id')->first();
    }

    public function test_halaman_publik_terbuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Cupang pilihan peternak')->assertSee('hero-foto', false)->assertSee('Halfmoon Red Dragon');
        $this->get('/')->assertDontSee('Double Tail Snow'); // ikan yang disembunyikan admin
        $this->get('/edukasi')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk()->assertDontSee('Peternak');
        $this->get('/staff/login')->assertRedirect('/login');
    }

    public function test_tambah_ke_keranjang_dan_lihat_keranjang(): void
    {
        $ikan = Ikan::where('stok', '>', 0)->where('aktif', true)->first();

        $this->actingAs($this->customer)->post(route('katalog.beli', $ikan))->assertSessionHas('cart');
        $this->actingAs($this->customer)->withSession(['cart' => [$ikan->id => 1]])
            ->get(route('keranjang.index'))->assertOk()->assertSee('Ringkasan');
        $this->actingAs($this->customer)->withSession(['cart' => [$ikan->id => 1]])
            ->get(route('checkout.create'))->assertOk()->assertSee('Buat pesanan');
    }

    public function test_alur_lengkap_dari_checkout_sampai_ulasan(): void
    {
        $ikan = Ikan::where('stok', '>=', 2)->where('aktif', true)->first();
        $sebelum = $ikan->stok;

        $pesanan = $this->buatPesanan(2);
        $this->assertSame('menunggu_bayar', $pesanan->status);
        $this->assertSame($sebelum - 2, $ikan->fresh()->stok, 'Stok harus berkurang saat checkout.');
        $this->assertSame($this->admin->id, $pesanan->penjual_id);

        $this->actingAs($this->customer)
            ->post(route('pesanan.bayar', $pesanan), ['bukti' => UploadedFile::fake()->createWithContent('bukti.png', base64_decode(self::PNG))])
            ->assertSessionHasNoErrors();
        $pesanan->refresh();
        $this->assertNotNull($pesanan->bukti_bayar);

        $this->actingAs($this->admin)->get(route('admin.pesanan.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pesanan.show', $pesanan))->assertOk();
        $this->actingAs($this->admin)->patch(route('admin.pesanan.update', $pesanan), ['aksi' => 'bayar']);
        $this->assertSame('dibayar', $pesanan->fresh()->status);
        $this->actingAs($this->admin)->patch(route('admin.pesanan.update', $pesanan), ['aksi' => 'kemas']);
        $this->assertSame('dikemas', $pesanan->fresh()->status);
        $this->actingAs($this->admin)->patch(route('admin.pesanan.update', $pesanan), ['aksi' => 'kirim'])->assertSessionHasErrors('resi');
        $this->actingAs($this->admin)->patch(route('admin.pesanan.update', $pesanan), ['aksi' => 'kirim', 'resi' => 'JN12345']);
        $this->assertSame('dikirim', $pesanan->fresh()->status);

        $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan))->assertOk()->assertSee('JN12345');
        $this->actingAs($this->customer)->post(route('pesanan.terima', $pesanan));
        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->actingAs($this->customer)->post(route('pesanan.ulasan', $pesanan), ['rating' => 5, 'komentar' => 'Mantap']);
        $this->assertSame(1, Ulasan::where('pesanan_id', $pesanan->id)->count());
        $this->actingAs($this->customer)->post(route('pesanan.ulasan', $pesanan), ['rating' => 1]);
        $this->assertSame(1, Ulasan::where('pesanan_id', $pesanan->id)->count(), 'Ulasan hanya boleh sekali.');

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Penjualan selesai');
        $this->actingAs($this->owner)->get(route('owner.dashboard'))->assertOk()->assertSee('Komisi');
        $this->actingAs($this->owner)->get(route('owner.pesanan.index'))->assertOk();
        $this->actingAs($this->owner)->get(route('owner.pesanan.show', $pesanan))->assertOk();

        @unlink(public_path('uploads/bukti/'.$pesanan->bukti_bayar));
    }

    public function test_batal_mengembalikan_stok_dan_pesanan_dikirim_tidak_bisa_dibatalkan(): void
    {
        $ikan = Ikan::where('stok', '>=', 1)->where('aktif', true)->first();
        $sebelum = $ikan->stok;

        $pesanan = $this->buatPesanan(1);
        $this->actingAs($this->customer)->post(route('pesanan.batal', $pesanan));
        $this->assertSame('batal', $pesanan->fresh()->status);
        $this->assertSame($sebelum, $ikan->fresh()->stok);

        $dikirim = Pesanan::where('kode', 'CC-DEMO02')->first();
        $this->actingAs($this->customer)->post(route('pesanan.batal', $dikirim));
        $this->assertSame('dikirim', $dikirim->fresh()->status);
    }

    public function test_klaim_dan_putusan_owner(): void
    {
        $dikirim = Pesanan::where('kode', 'CC-DEMO02')->first();

        $this->actingAs($this->customer)->post(route('pesanan.klaim', $dikirim), ['catatan' => 'Ikan mati saat tiba, ada video.']);
        $this->assertSame('klaim', $dikirim->fresh()->status);

        $this->actingAs($this->owner)->get(route('owner.pesanan.show', $dikirim))->assertOk()->assertSee('Putuskan klaim');
        $this->actingAs($this->owner)->patch(route('owner.pesanan.klaim', $dikirim), ['putusan' => 'setujui']);
        $this->assertSame('batal', $dikirim->fresh()->status);
    }

    public function test_stok_tidak_cukup_ditolak(): void
    {
        $ikan = Ikan::where('aktif', true)->where('stok', '>', 0)->first();

        $this->actingAs($this->customer)->withSession(['cart' => [$ikan->id => $ikan->stok + 5]])
            ->post(route('checkout.store'), ['alamat' => 'Jl. Sudirman No. 12, Pekanbaru', 'kurir' => 'JNE'])
            ->assertSessionHasErrors('alamat');
        $this->assertSame(0, Pesanan::where('kode', 'not like', 'CC-DEMO%')->count());
    }

    public function test_admin_crud_ikan_dan_stok(): void
    {
        $this->actingAs($this->admin)->get(route('admin.ikan.index'))->assertOk()->assertSee('Giant Koi');
        $this->actingAs($this->admin)->get(route('admin.ikan.create'))->assertOk();

        // Tambah
        $this->actingAs($this->admin)->post(route('admin.ikan.store'), [
            'kode' => 'CP-100', 'nama' => 'Halfmoon Galaxy', 'jenis' => 'Halfmoon', 'warna' => 'Biru',
            'umur_bulan' => 4, 'grade' => 'A', 'harga' => 99000, 'stok' => 7, 'aktif' => 1,
            'gambar' => UploadedFile::fake()->createWithContent('ikan.png', base64_decode(self::PNG)),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.ikan.index'));

        $ikan = Ikan::where('kode', 'CP-100')->first();
        $this->assertSame($this->admin->id, $ikan->admin_id);
        $this->assertNotNull($ikan->gambar);
        $this->get('/')->assertSee('Halfmoon Galaxy');

        // Kode harus unik
        $this->actingAs($this->admin)->post(route('admin.ikan.store'), [
            'kode' => 'CP-100', 'nama' => 'Dobel', 'jenis' => 'Plakat', 'warna' => 'Merah',
            'umur_bulan' => 3, 'grade' => 'B', 'harga' => 1000, 'stok' => 1,
        ])->assertSessionHasErrors('kode');

        // Ubah (tanpa centang "tampilkan" = disembunyikan dari toko)
        $this->actingAs($this->admin)->get(route('admin.ikan.edit', $ikan))->assertOk();
        $this->actingAs($this->admin)->put(route('admin.ikan.update', $ikan), [
            'kode' => 'CP-100', 'nama' => 'Halfmoon Galaxy', 'jenis' => 'Halfmoon', 'warna' => 'Biru',
            'umur_bulan' => 4, 'grade' => 'A', 'harga' => 105000, 'stok' => 7,
        ])->assertSessionHasNoErrors();
        $this->assertSame(105000, $ikan->fresh()->harga);
        $this->assertFalse($ikan->fresh()->aktif);
        $this->get('/')->assertDontSee('Halfmoon Galaxy');

        // Stok cepat
        $this->actingAs($this->admin)->patch(route('admin.ikan.stok', $ikan), ['stok' => 12]);
        $this->assertSame(12, $ikan->fresh()->stok);
        $this->actingAs($this->admin)->patch(route('admin.ikan.stok', $ikan), ['stok' => -1])->assertSessionHasErrors('stok');

        // Hapus (foto ikut terhapus)
        $foto = public_path('uploads/ikan/'.$ikan->gambar);
        $this->assertFileExists($foto);
        $this->actingAs($this->admin)->delete(route('admin.ikan.destroy', $ikan));
        $this->assertNull(Ikan::find($ikan->id));
        $this->assertFileDoesNotExist($foto);
    }

    public function test_ikan_di_pesanan_berjalan_tidak_bisa_dihapus(): void
    {
        $pesanan = $this->buatPesanan(1);
        $ikan = $pesanan->items->first()->ikan;

        $this->actingAs($this->admin)->delete(route('admin.ikan.destroy', $ikan));
        $this->assertNotNull(Ikan::find($ikan->id), 'Ikan di pesanan berjalan tidak boleh terhapus.');
    }

    public function test_hak_akses_antar_peran(): void
    {
        $pesanan = Pesanan::where('kode', 'CC-DEMO02')->first();
        $ikan = Ikan::first();
        $lain = User::factory()->create()->fresh();

        $this->actingAs($lain)->get(route('pesanan.show', $pesanan))->assertForbidden();
        $this->actingAs($this->customer)->get(route('owner.dashboard'))->assertRedirect();
        $this->actingAs($this->customer)->get(route('admin.dashboard'))->assertRedirect();
        $this->actingAs($this->admin)->get(route('owner.pesanan.index'))->assertRedirect();
        $this->actingAs($this->owner)->get(route('admin.ikan.index'))->assertRedirect();

        $adminLain = new User(['name' => 'Admin Lain', 'email' => 'lain@cekcupang.test', 'password' => 'admin12345']);
        $adminLain->role = 'admin';
        $adminLain->status = 'aktif';
        $adminLain->save();
        $this->actingAs($adminLain)->get(route('admin.pesanan.show', $pesanan))->assertForbidden();
        $this->actingAs($adminLain)->get(route('admin.ikan.edit', $ikan))->assertForbidden();
        $this->actingAs($adminLain)->delete(route('admin.ikan.destroy', $ikan))->assertForbidden();
    }

    public function test_pendaftaran_publik_hanya_pelanggan(): void
    {
        // 'role' dan 'sebagai' dari form harus diabaikan.
        $this->post('/register', [
            'name' => 'Pembeli Baru', 'email' => 'baru@cekcupang.test', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'role' => 'owner', 'sebagai' => 'admin',
        ])->assertRedirect(route('katalog.index'));

        $baru = User::where('email', 'baru@cekcupang.test')->first();
        $this->assertSame('customer', $baru->role);
        $this->assertSame('aktif', $baru->status);
    }

    public function test_owner_membuat_akun_admin_dan_admin_bisa_masuk(): void
    {
        $this->actingAs($this->owner)->post(route('owner.pengguna.store'), [
            'name' => 'Admin Baru', 'email' => 'adminbaru@cekcupang.test', 'password' => 'rahasia123',
            'role' => 'admin', 'status' => 'aktif',
        ])->assertSessionHasNoErrors();

        $baru = User::where('email', 'adminbaru@cekcupang.test')->first();
        $this->assertSame('admin', $baru->role);

        auth()->logout();
        $this->post('/login', ['email' => 'adminbaru@cekcupang.test', 'password' => 'rahasia123'])->assertRedirect(route('admin.dashboard'));

        // Diblokir owner = tidak bisa masuk lagi.
        auth()->logout();
        $this->actingAs($this->owner)->patch(route('owner.pengguna.status', $baru), ['status' => 'blokir']);
        auth()->logout();
        $this->post('/login', ['email' => 'adminbaru@cekcupang.test', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_satu_halaman_login_mengarahkan_setiap_peran_ke_halamannya(): void
    {
        $tujuan = [
            'owner@cekcupang.test'     => ['owner12345', route('owner.dashboard')],
            'admin@cekcupang.test'     => ['admin12345', route('admin.dashboard')],
            'pelanggan@cekcupang.test' => ['pelanggan123', route('katalog.index')],
        ];

        foreach ($tujuan as $email => [$sandi, $url]) {
            auth()->logout();
            $this->post('/login', ['email' => $email, 'password' => $sandi])->assertRedirect($url);
            $this->assertAuthenticated();
        }

        auth()->logout();
        $this->post('/login', ['email' => 'owner@cekcupang.test', 'password' => 'salah-banget'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->get('/owner')->assertRedirect(route('login'));
        $this->get('/admin/pesanan')->assertRedirect(route('login'));
    }

    public function test_halaman_panel_tampil(): void
    {
        $this->actingAs($this->owner)->get(route('owner.pengguna.index'))->assertOk();
        $this->actingAs($this->owner)->get(route('owner.pengguna.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Pesanan diproses');
        $this->actingAs($this->admin)->get(route('admin.ikan.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pesanan.index'))->assertOk();
        $this->actingAs($this->customer)->get(route('pesanan.index'))->assertOk()->assertSee('CC-DEMO01');
    }
}
