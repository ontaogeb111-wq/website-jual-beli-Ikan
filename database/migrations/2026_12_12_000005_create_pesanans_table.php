<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();             // contoh: FSH-0231
            $table->foreignId('pembeli_id')->constrained('users');
            $table->text('alamat_kirim');
            $table->enum('metode_bayar', ['transfer_bank', 'cod', 'e_wallet']);
            $table->unsignedInteger('ongkir')->default(10000);
            $table->unsignedInteger('total');                 // subtotal item + ongkir
            $table->enum('status', ['menunggu', 'diproses', 'dikirim', 'selesai'])->default('menunggu');
            $table->timestamps();

            $table->index(['pembeli_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
