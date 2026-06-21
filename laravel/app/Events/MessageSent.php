<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        // Memuat data user agar nama pengirim bisa dirender di chat bubble
        $this->message = $message->load('user');
    }

    public function broadcastOn(): array
    {
        // Channel disesuaikan dengan ID pesanan
        return [
            new Channel('order-chat.' . $this->message->order_id)
        ];
    }

    /**
     * 🔥 Sangat Penting: Menentukan nama broadcast secara eksplisit
     * agar Frontend (JS) cukup memanggil '.MessageSent'
     */
    public function broadcastAs(): string
    {
        return 'MessageSent';
    }
}