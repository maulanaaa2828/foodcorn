<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Mengizinkan mass assignment untuk kolom-kolom krusial
    protected $fillable = [
        'order_id',
        'user_id',
        'message',
    ];

    // Relasi: Sebuah pesan dimiliki oleh satu user (Mahasiswa atau Driver)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Sebuah pesan merujuk pada satu orderan tertentu
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}