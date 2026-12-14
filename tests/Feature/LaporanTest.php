<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Laporan owner, ekspor CSV, dan perintah pembuat akun untuk server sungguhan. */
class LaporanTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_laporan_menampilkan_omzet_pesanan_selesai(): void
    {
        $omzet = (int) Pesanan::where('status', 'selesai')->sum('total');
        $this->assertGreaterThan(0, $omzet);

        $res = $this->actingAs($this->owner)->get(route('owner.laporan.index'))->assertOk();
        $res->assertSee('Laporan penjualan')
            ->assertSee('Rp '.number_format($omzet, 0, ',', '.'))
            ->assertSee('Penjualan per admin')
            ->assertSee('Admin CekCupang')
            ->assertSee('Plakat Blue Rim'); // ikan terlaris dari pesanan selesai
        // Komisi 10% dari omzet.
        $res->assertSee('Rp '.number_format((int) round($omzet * 0.10), 0, ',', '.'));
    }

    public function test_periode_di_luar_data_kosong_dan_tanggal_salah_ditolak(): void
    {
        $this->actingAs($this->owner)->get(route('owner.laporan.index', ['dari' => '2020-01-01', 'sampai' => '2020-01-31']))
            ->assertOk()->assertSee('Belum ada pesanan selesai di periode ini.');

        $this->actingAs($this->owner)->get(route('owner.laporan.index', ['dari' => '2026-12-31', 'sampai' => '2026-01-01']))
            ->assertSessionHasErrors('sampai');
        $this->actingAs($this->owner)->get(route('owner.laporan.index', ['dari' => 'bukan-tanggal']))
            ->assertSessionHasErrors('dari');
    }

    public function test_periode_panjang_memakai_grafik_bulanan(): void
    {
        $this->actingAs($this->owner)->get(route('owner.laporan.index', ['dari' => '2025-01-01', 'sampai' => now()->format('Y-m-d')]))
            ->assertOk()->assertSee('Omzet per bulan');
    }

    public function test_ekspor_csv(): void
    {
        $res = $this->actingAs($this->owner)->get(route('owner.laporan.ekspor'));
        $res->assertOk();
        $this->assertStringStartsWith('text/csv', $res->headers->get('Content-Type'));
        $this->assertStringContainsString('laporan-cekcupang-', $res->headers->get('Content-Disposition'));

        $isi = $res->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi, 'Harus ada BOM UTF-8 untuk Excel.');
        $this->assertStringContainsString('Kode;Tanggal;Pembeli', $isi);
        $this->assertStringContainsString('CC-DEMO01', $isi);
        $this->assertStringContainsString('Plakat Blue Rim x1', $isi);

        // Periode kosong: hanya baris judul.
        $kosong = $this->actingAs($this->owner)->get(route('owner.laporan.ekspor', ['dari' => '2020-01-01', 'sampai' => '2020-01-31']))->streamedContent();
        $this->assertStringNotContainsString('CC-DEMO', $kosong);
    }

    public function test_ekspor_menetralkan_injeksi_rumus_spreadsheet(): void
    {
        $jahat = new User(['name' => '=HYPERLINK("http://jahat.test")', 'email' => 'jahat@cekcupang.test', 'password' => 'rahasia123']);
        $jahat->role = 'customer';
        $jahat->status = 'aktif';
        $jahat->save();

        $p = new Pesanan(['kode' => 'CC-JAHAT1', 'total' => 1000, 'ongkir' => 0, 'status' => 'selesai', 'alamat' => 'x', 'kurir' => 'JNE']);
        $p->customer_id = $jahat->id;
        $p->penjual_id = $this->admin->id;
        $p->save();

        $isi = $this->actingAs($this->owner)->get(route('owner.laporan.ekspor'))->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $isi);
        $this->assertStringNotContainsString(';=HYPERLINK', $isi);
    }

    public function test_hanya_owner_yang_boleh_membuka_laporan(): void
    {
        $this->actingAs($this->admin)->get(route('owner.laporan.index'))->assertRedirect();
        $this->actingAs($this->admin)->get(route('owner.laporan.ekspor'))->assertRedirect();
        $this->actingAs($this->customer)->get(route('owner.laporan.index'))->assertRedirect();
        auth()->logout();
        $this->get(route('owner.laporan.ekspor'))->assertRedirect(route('login'));
    }

    public function test_perintah_buat_akun_owner(): void
    {
        $this->artisan('cekcupang:akun', ['email' => 'pemilik@tokoanda.test', '--nama' => 'Pemilik Toko', '--peran' => 'owner'])
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'sandi-kuat-123')
            ->expectsQuestion('Ulangi kata sandi', 'sandi-kuat-123')
            ->assertSuccessful();

        $u = User::where('email', 'pemilik@tokoanda.test')->first();
        $this->assertSame('owner', $u->role);
        $this->assertSame('aktif', $u->status);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('sandi-kuat-123', $u->password));

        auth()->logout();
        $this->post('/login', ['email' => 'pemilik@tokoanda.test', 'password' => 'sandi-kuat-123'])->assertRedirect(route('owner.dashboard'));
    }

    public function test_perintah_buat_akun_menolak_sandi_lemah_atau_beda_dan_peran_salah(): void
    {
        $this->artisan('cekcupang:akun', ['email' => 'a@tokoanda.test', '--nama' => 'A', '--peran' => 'owner'])
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'pendek')->assertFailed();
        $this->artisan('cekcupang:akun', ['email' => 'b@tokoanda.test', '--nama' => 'B', '--peran' => 'owner'])
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'sandi-kuat-123')
            ->expectsQuestion('Ulangi kata sandi', 'beda-sandi-123')->assertFailed();
        $this->artisan('cekcupang:akun', ['email' => 'c@tokoanda.test', '--peran' => 'customer'])->assertFailed();
        $this->assertSame(0, User::whereIn('email', ['a@tokoanda.test', 'b@tokoanda.test', 'c@tokoanda.test'])->count());
    }

    public function test_seeder_demo_tidak_jalan_di_produksi(): void
    {
        // Kosongkan database (urutan mengikuti kunci asing), lalu seed di lingkungan produksi.
        foreach (['ulasans', 'pesanan_items', 'pesanans', 'ikans', 'users'] as $tabel) {
            \Illuminate\Support\Facades\DB::table($tabel)->delete();
        }
        $this->app['env'] = 'production';

        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->assertSame(0, User::count(), 'Tidak boleh ada akun demo di produksi.');
    }
}
