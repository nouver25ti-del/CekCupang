<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Peran penjual dan peternak digabung menjadi ADMIN.
 * Tabel stok_ikans + listings digabung menjadi satu tabel: ikans.
 * Data lama dipindahkan: satu baris stok_ikans menjadi satu ikan (id dan kode tetap),
 * stok = sisa stok peternak + jumlah semua listing, harga = harga jual listing (atau harga dasar).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->whereIn('role', ['penjual', 'peternak'])->update(['role' => 'admin']);

        Schema::create('ikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->string('jenis', 30);
            $table->string('warna', 30);
            $table->unsignedTinyInteger('umur_bulan')->default(0);
            $table->string('grade', 1)->default('A');
            $table->unsignedInteger('harga')->default(0);
            $table->unsignedInteger('stok')->default(0);
            $table->boolean('aktif')->default(true);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        $adaListing = Schema::hasTable('listings');

        foreach (DB::table('stok_ikans')->get() as $s) {
            $listings = $adaListing ? DB::table('listings')->where('stok_ikan_id', $s->id)->get() : collect();
            $pertama = $listings->first();

            DB::table('ikans')->insert([
                'id'         => $s->id,
                'admin_id'   => $pertama->penjual_id ?? $s->peternak_id,
                'kode'       => $s->kode,
                'nama'       => $s->nama,
                'jenis'      => $s->jenis,
                'warna'      => $s->warna,
                'umur_bulan' => $s->umur_bulan,
                'grade'      => $s->grade,
                'harga'      => $pertama->harga_jual ?? $s->harga_dasar,
                'stok'       => $s->stok + $listings->sum('jumlah'),
                'aktif'      => $listings->isEmpty() || $listings->where('aktif', 1)->isNotEmpty(),
                'gambar'     => $s->gambar,
                'created_at' => $s->created_at,
                'updated_at' => now(),
            ]);
        }

        // Item pesanan: listing_id diganti ikan_id (listing lama menunjuk ke stok_ikan yang sama dengan id ikan).
        Schema::table('pesanan_items', function (Blueprint $table) {
            $table->unsignedBigInteger('ikan_id')->nullable()->after('pesanan_id');
        });

        if ($adaListing) {
            foreach (DB::table('pesanan_items')->whereNotNull('listing_id')->get() as $item) {
                $listing = DB::table('listings')->where('id', $item->listing_id)->first();
                if ($listing) {
                    DB::table('pesanan_items')->where('id', $item->id)->update(['ikan_id' => $listing->stok_ikan_id]);
                }
            }
        }

        Schema::table('pesanan_items', function (Blueprint $table) {
            $table->dropForeign(['listing_id']);
            $table->dropColumn('listing_id');
        });

        Schema::table('pesanan_items', function (Blueprint $table) {
            $table->foreign('ikan_id')->references('id')->on('ikans')->nullOnDelete();
        });

        Schema::dropIfExists('listings');
        Schema::dropIfExists('stok_ikans');
    }

    public function down(): void
    {
        throw new RuntimeException('Migrasi penggabungan penjual dan peternak tidak bisa dibatalkan. Pulihkan dari cadangan database.');
    }
};
