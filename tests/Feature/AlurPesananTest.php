<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Menguji alur belanja dari keranjang sampai ulasan, serta hak akses tiap peran. */
class AlurPesananTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $penjual;
    private User $peternak;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->owner = User::where('email', 'owner@cekcupang.test')->first();
        $this->penjual = User::where('email', 'penjual@cekcupang.test')->first();
        $this->peternak = User::where('email', 'peternak@cekcupang.test')->first();
        $this->customer = User::where('email', 'pelanggan@cekcupang.test')->first();
    }

    private function buatPesanan(int $qty = 1): Pesanan
    {
        $listing = Listing::where('jumlah', '>=', $qty)->where('aktif', true)->first();

        $this->actingAs($this->customer)
            ->withSession(['cart' => [$listing->id => $qty]])
            ->post(route('checkout.store'), ['alamat' => 'Jl. Sudirman No. 12, Pekanbaru 28111', 'kurir' => 'JNE'])
            ->assertRedirect(route('pesanan.index'));

        return Pesanan::where('customer_id', $this->customer->id)->latest('id')->first();
    }

    public function test_halaman_publik_terbuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Cupang pilihan peternak');
        $this->get('/edukasi')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/staff/login')->assertOk();
    }

    public function test_tambah_ke_keranjang_dan_lihat_keranjang(): void
    {
        $listing = Listing::where('jumlah', '>', 0)->first();

        $this->actingAs($this->customer)->post(route('katalog.beli', $listing))->assertSessionHas('cart');

        $this->actingAs($this->customer)->withSession(['cart' => [$listing->id => 1]])
            ->get(route('keranjang.index'))->assertOk()->assertSee('Ringkasan');
        $this->actingAs($this->customer)->withSession(['cart' => [$listing->id => 1]])
            ->get(route('checkout.create'))->assertOk()->assertSee('Buat pesanan');
    }

    public function test_alur_lengkap_dari_checkout_sampai_ulasan(): void
    {
        $listing = Listing::where('jumlah', '>=', 2)->where('aktif', true)->first();
        $sebelum = $listing->jumlah;

        $pesanan = $this->buatPesanan(2);
        $this->assertSame('menunggu_bayar', $pesanan->status);
        $this->assertSame($sebelum - 2, $listing->fresh()->jumlah, 'Stok listing harus berkurang saat checkout.');
        $this->assertSame(Pesanan::KURIR['JNE'], $pesanan->ongkir);

        $this->actingAs($this->customer)
            ->post(route('pesanan.bayar', $pesanan), ['bukti' => UploadedFile::fake()->createWithContent('bukti.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))])
            ->assertSessionHasNoErrors();
        $pesanan->refresh();
        $this->assertNotNull($pesanan->bukti_bayar);

        $this->actingAs($this->penjual)->get(route('penjual.pesanan.index'))->assertOk();
        $this->actingAs($this->penjual)->get(route('penjual.pesanan.show', $pesanan))->assertOk();
        $this->actingAs($this->penjual)->patch(route('penjual.pesanan.update', $pesanan), ['aksi' => 'bayar']);
        $this->assertSame('dibayar', $pesanan->fresh()->status);
        $this->actingAs($this->penjual)->patch(route('penjual.pesanan.update', $pesanan), ['aksi' => 'kemas']);
        $this->assertSame('dikemas', $pesanan->fresh()->status);
        $this->actingAs($this->penjual)->patch(route('penjual.pesanan.update', $pesanan), ['aksi' => 'kirim'])->assertSessionHasErrors('resi');
        $this->actingAs($this->penjual)->patch(route('penjual.pesanan.update', $pesanan), ['aksi' => 'kirim', 'resi' => 'JN12345']);
        $this->assertSame('dikirim', $pesanan->fresh()->status);

        $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan))->assertOk()->assertSee('JN12345');
        $this->actingAs($this->customer)->post(route('pesanan.terima', $pesanan));
        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->actingAs($this->customer)->post(route('pesanan.ulasan', $pesanan), ['rating' => 5, 'komentar' => 'Mantap']);
        $this->assertSame(1, Ulasan::where('pesanan_id', $pesanan->id)->count());
        $this->actingAs($this->customer)->post(route('pesanan.ulasan', $pesanan), ['rating' => 1]);
        $this->assertSame(1, Ulasan::where('pesanan_id', $pesanan->id)->count(), 'Ulasan hanya boleh sekali.');
        $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan))->assertOk();

        $this->actingAs($this->owner)->get(route('owner.dashboard'))->assertOk()->assertSee('Komisi');
        $this->actingAs($this->owner)->get(route('owner.pesanan.index'))->assertOk();
        $this->actingAs($this->owner)->get(route('owner.pesanan.show', $pesanan))->assertOk();

        @unlink(public_path('uploads/bukti/'.$pesanan->bukti_bayar));
    }

    public function test_batal_mengembalikan_stok_dan_pesanan_dikirim_tidak_bisa_dibatalkan(): void
    {
        $listing = Listing::where('jumlah', '>=', 1)->where('aktif', true)->first();
        $sebelum = $listing->jumlah;

        $pesanan = $this->buatPesanan(1);
        $this->actingAs($this->customer)->post(route('pesanan.batal', $pesanan));
        $this->assertSame('batal', $pesanan->fresh()->status);
        $this->assertSame($sebelum, $listing->fresh()->jumlah);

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
        $listing = Listing::where('aktif', true)->first();

        $this->actingAs($this->customer)->withSession(['cart' => [$listing->id => $listing->jumlah + 5]])
            ->post(route('checkout.store'), ['alamat' => 'Jl. Sudirman No. 12, Pekanbaru', 'kurir' => 'JNE'])
            ->assertSessionHasErrors('alamat');
        $this->assertSame(0, Pesanan::where('kode', 'not like', 'CC-DEMO%')->count());
    }

    public function test_hak_akses_antar_peran(): void
    {
        $pesanan = Pesanan::where('kode', 'CC-DEMO02')->first();
        $lain = User::factory()->create()->fresh(); // fresh() agar kolom default (role, status) terbaca

        $this->actingAs($lain)->get(route('pesanan.show', $pesanan))->assertForbidden();
        $this->actingAs($this->customer)->get(route('owner.dashboard'))->assertRedirect();
        $this->actingAs($this->peternak)->get(route('penjual.pesanan.index'))->assertRedirect();
        $this->actingAs($this->penjual)->get(route('owner.pesanan.index'))->assertRedirect();

        $penjualLain = new User(['name' => 'Penjual Lain', 'email' => 'lain@cekcupang.test', 'password' => 'penjual123']);
        $penjualLain->role = 'penjual';
        $penjualLain->status = 'aktif';
        $penjualLain->save();
        $this->actingAs($penjualLain)->get(route('penjual.pesanan.show', $pesanan))->assertForbidden();
    }

    public function test_halaman_panel_dan_crud_tetap_berfungsi(): void
    {
        $this->actingAs($this->owner)->get(route('owner.pengguna.index'))->assertOk();
        $this->actingAs($this->penjual)->get(route('penjual.dashboard'))->assertOk()->assertSee('Pesanan diproses');
        $this->actingAs($this->penjual)->get(route('penjual.listing.index'))->assertOk();
        $this->actingAs($this->peternak)->get(route('peternak.dashboard'))->assertOk();
        $this->actingAs($this->peternak)->get(route('peternak.stok.index'))->assertOk();
        $this->actingAs($this->customer)->get(route('pesanan.index'))->assertOk()->assertSee('CC-DEMO01');
    }

    public function test_daftar_penjual_menunggu_verifikasi_owner(): void
    {
        // Peran tidak bisa dipaksa lewat form: 'role' => 'owner' harus diabaikan.
        $this->post('/register', [
            'name' => 'Toko Baru', 'email' => 'baru@cekcupang.test', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'sebagai' => 'penjual', 'role' => 'owner',
        ])->assertRedirect(route('staff.login'));

        $baru = User::where('email', 'baru@cekcupang.test')->first();
        $this->assertSame('penjual', $baru->role);
        $this->assertSame('menunggu', $baru->status);

        $this->post('/staff/login', ['email' => 'baru@cekcupang.test', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($this->owner)->patch(route('owner.pengguna.status', $baru), ['status' => 'aktif']);
        $this->assertSame('aktif', $baru->fresh()->status);

        auth()->logout();
        $this->post('/staff/login', ['email' => 'baru@cekcupang.test', 'password' => 'rahasia123'])->assertRedirect(route('penjual.dashboard'));
    }
}
