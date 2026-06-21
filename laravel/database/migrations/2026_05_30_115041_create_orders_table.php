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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke user (pembeli)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // --- INI TAMBAHANNYA ---
            // Relasi ke user (sebagai driver), boleh kosong (nullable) jika metode Pick Up
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null'); 
            // -----------------------

            $table->integer('total_price');
            $table->string('order_type');
            $table->string('payment_method')->nullable();
            $table->string('delivery_notes')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};