<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_ikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peternak_id')->constrained('users')->restrictOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->string('jenis', 30);
            $table->string('warna', 30);
            $table->unsignedTinyInteger('umur_bulan')->default(0);
            $table->string('grade', 1)->default('A');
            $table->unsignedInteger('harga_dasar')->default(0);
            $table->unsignedInteger('stok')->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_ikans');
    }
};
