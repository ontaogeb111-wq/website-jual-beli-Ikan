<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peternak_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nama_kolam');
            $table->string('lokasi');
            $table->string('komoditas')->nullable(); // contoh: "Lele, Gurame"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peternak_profiles');
    }
};
