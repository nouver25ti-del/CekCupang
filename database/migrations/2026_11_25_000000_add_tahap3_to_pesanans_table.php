<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->unsignedInteger('ongkir')->default(0)->after('total');
            $table->string('bukti_bayar')->nullable()->after('resi');
            $table->text('catatan')->nullable()->after('bukti_bayar'); // alasan klaim
        });

        Schema::create('ulasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('penjual_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['ongkir', 'bukti_bayar', 'catatan']);
        });
    }
};
