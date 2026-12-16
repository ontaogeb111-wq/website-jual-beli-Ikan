<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pembeli', 'peternak', 'admin'])->default('pembeli')->after('password');
            $table->string('no_hp', 20)->nullable()->after('role');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->boolean('aktif')->default(true)->after('alamat'); // admin dapat menonaktifkan akun
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp', 'alamat', 'aktif']);
        });
    }
};
