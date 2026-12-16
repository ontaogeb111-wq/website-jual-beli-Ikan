<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peternak_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategoris');
            $table->string('nama');
            $table->unsignedInteger('harga_per_kg');          // dalam Rupiah, mis. 25000
            $table->unsignedInteger('stok_kg')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();               // path file di storage
            $table->date('tanggal_panen')->nullable();
            $table->enum('status', ['aktif', 'perlu_review', 'nonaktif'])->default('aktif'); // moderasi admin
            $table->timestamps();

            $table->index(['kategori_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
