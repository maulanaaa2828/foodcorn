<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Message;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * 🔥 Tugas Otomatis: Membersihkan data chat yang usianya sudah lebih dari 24 jam.
 * Berjalan secara otomatis di background setiap hari sekali.
 */
Schedule::call(function () {
    Message::where('created_at', '<', now()->subHours(24))->delete();
})->daily();