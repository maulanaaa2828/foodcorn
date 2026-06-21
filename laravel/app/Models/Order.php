<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Message; // <-- Pastikan model Message di-import

class Order extends Model
{
    use HasFactory;

    // Tambahkan driver_id di dalam array fillable
    protected $fillable = [
        'user_id', 
        'driver_id', 
        'total_price', 
        'order_type', 
        'payment_method', 
        'delivery_notes', 
        'status'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke tabel users khusus untuk Driver
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    // --- TAMBAHAN BARU: Relasi ke tabel messages ---
    public function messages()
    {
        return $this->hasMany(Message::class, 'order_id', 'id');
    }
}