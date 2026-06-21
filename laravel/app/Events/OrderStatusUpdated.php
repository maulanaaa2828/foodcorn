<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $orderId;
    public $status;

    // 🔥 PERBAIKAN: Sekarang hanya meminta 1 paket data (Model Order)
    public function __construct(Order $order)
    {
        // Data ID dan status langsung diekstrak dari object $order
        $this->orderId = $order->id;
        $this->status = $order->status;
    }

    public function broadcastOn(): array
    {
        // Memancarkan sinyal update status di channel yang sama dengan chat
        return [
            new Channel('order-chat.' . $this->orderId),
        ];
    }

    // 🔥 TAMBAHAN: Agar Frontend (JS) lebih mudah mengenali nama event ini
    public function broadcastAs(): string
    {
        return 'OrderStatusUpdated';
    }
}