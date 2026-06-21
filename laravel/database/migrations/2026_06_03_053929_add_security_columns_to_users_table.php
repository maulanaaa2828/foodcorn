<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menyimpan email mahasiswa, diletakkan setelah kolom 'nim'
            $table->string('email')->nullable()->unique()->after('nim'); 
            
            // Menandai login pertama kali, diletakkan setelah kolom 'password'
            $table->boolean('is_first_login')->default(true)->after('password'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Membatalkan penambahan kolom jika dilakukan rollback
            $table->dropColumn(['email', 'is_first_login']);
        });
    }
};