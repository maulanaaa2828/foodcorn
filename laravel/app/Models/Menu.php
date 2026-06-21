<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Pastikan 'stand' ada di dalam array ini ya!
    protected $fillable = [
        'name', 
        'category', 
        'price', 
        'stock', 
        'image', 
        'stand' // <--- INI BIANG KEROKNYA KALO GAK ADA
    ];
}