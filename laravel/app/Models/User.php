<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'nim', 'role', 'is_online', 'password', 'email', 'is_first_login'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_online' => 'boolean',
            'is_first_login' => 'boolean',
        ];
    }

    // --- TAMBAHAN RELASI UNTUK FITUR PESANAN & DRIVER ---

    /**
     * Relasi untuk pesanan yang dibuat oleh user (sebagai pembeli/mahasiswa)
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    /**
     * Relasi untuk pesanan yang ditugaskan ke user ini (sebagai driver)
     */
    public function driverOrders()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    /**
     * 🔥 RELASI BARU: Menghubungkan User ke Riwayat Chat
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'user_id');
    }
}