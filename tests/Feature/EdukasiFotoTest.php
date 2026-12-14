<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Kartu jenis cupang di /edukasi memakai foto asli bila ada, dan ilustrasi bila belum. */
class EdukasiFotoTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    private array $dibuat = [];
    private array $dipindah = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Singkirkan sementara foto asli yang sudah ada di folder, supaya tes tidak terpengaruh.
        foreach (glob(public_path('images/jenis/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [] as $f) {
            rename($f, $f.'.bak');
            $this->dipindah[] = $f;
        }
    }

    private function taruhFoto(string $nama): void
    {
        $dir = public_path('images/jenis');
        @mkdir($dir, 0775, true);
        file_put_contents("{$dir}/{$nama}", base64_decode(self::PNG));
        $this->dibuat[] = "{$dir}/{$nama}";
    }

    protected function tearDown(): void
    {
        foreach ($this->dibuat as $f) {
            @unlink($f);
        }
        foreach ($this->dipindah as $f) {
            rename($f.'.bak', $f);
        }
        parent::tearDown();
    }

    public function test_tanpa_foto_memakai_ilustrasi(): void
    {
        $this->get('/edukasi')->assertOk()->assertDontSee('images/jenis/', false)->assertSee('Jenis-jenis cupang');
    }

    public function test_foto_terdeteksi_dari_nama_jenis(): void
    {
        $this->taruhFoto('plakat.jpg');
        $this->taruhFoto('double-tail.webp');

        $this->get('/edukasi')->assertOk()
            ->assertSee('images/jenis/plakat.jpg', false)
            ->assertSee('images/jenis/double-tail.webp', false)
            ->assertDontSee('images/jenis/halfmoon', false); // jenis lain tetap ilustrasi
    }

    public function test_nama_file_bebas_lewat_config_dan_kredit_tampil(): void
    {
        $jenis = config('edukasi.jenis');
        $jenis[1]['foto'] = 'halfmoon-biru.jpg';
        $jenis[1]['kredit'] = 'Foto: Contoh Fotografer';
        config(['edukasi.jenis' => $jenis]);
        $this->taruhFoto('halfmoon-biru.jpg');

        $this->get('/edukasi')->assertOk()
            ->assertSee('images/jenis/halfmoon-biru.jpg', false)
            ->assertSee('Foto: Contoh Fotografer');
    }
}
