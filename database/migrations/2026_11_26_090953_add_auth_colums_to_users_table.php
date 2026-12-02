<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nama_lengkap')->after('name');
            $table->string('username')->unique()->after('email');
            $table->string('nomor_hp')->nullable()->after('username');
            $table->string('jabatan')->nullable()->after('nomor_hp');
            $table->string('instansi')->nullable()->after('jabatan');
            $table->text('alamat')->nullable()->after('instansi');
            $table->enum('role', ['admin', 'dosen', 'mahasiswa'])->default('mahasiswa')->after('alamat');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif')->after('role');
            $table->timestamp('last_login')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nama_lengkap', 'username', 'nomor_hp', 'jabatan',
                'instansi', 'alamat', 'role', 'status', 'last_login'
            ]);
        });
    }
};