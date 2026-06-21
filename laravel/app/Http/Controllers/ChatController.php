<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;

class ChatController extends Controller
{
    /**
     * Menyimpan pesan chat baru dan menyiarkannya secara real-time via Reverb.
     */
    public function sendLiveMessage(Request $request, $orderId)
    {
        // 1. Validasi input agar tidak mengirim chat kosong
        $request->validate([
            'message' => 'required|string',
        ]);

        // 2. Simpan data pesan ke dalam database
        $message = Message::create([
            'order_id' => $orderId,
            'user_id'  => auth()->id(), // ID Mahasiswa atau Driver yang sedang login
            'message'  => $request->message,
        ]);

        // 3. PENTING: Ledakkan sinyal ke Reverb agar boks chat langsung terisi secara otomatis
        broadcast(new MessageSent($message))->toOthers();

        // 4. Beri respons sukses ke browser pengirim
        return response()->json([
            'status' => 'success',
            'data'   => $message->load('user')
        ]);
    }
}