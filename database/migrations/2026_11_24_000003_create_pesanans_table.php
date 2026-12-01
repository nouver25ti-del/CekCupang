<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Tabel disiapkan sekarang, dipakai di Tahap 3. Satu pesanan = satu penjual. */
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('penjual_id')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('total')->default(0);
            $table->string('status', 20)->default('menunggu_bayar')->index();
            $table->text('alamat')->nullable();
            $table->string('kurir', 30)->nullable();
            $table->string('resi', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('pesanan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('listing_id')->nullable()->constrained('listings')->nullOnDelete();
            $table->string('nama', 100);
            $table->unsignedInteger('harga');
            $table->unsignedInteger('jumlah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_items');
        Schema::dropIfExists('pesanans');
    }
};
