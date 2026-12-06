<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast when a customer places a new order.
 *
 * Channels:
 *   - supplier:orders:{supplierId}  -> notifies the supplier of a new order
 *   - admin:orders:all             -> notifies all admin listeners
 */
class OrderCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $orderId;
    public int $supplierId;
    public int $customerId;
    public array $data;

    /**
     * Create a new event instance.
     */
    public function __construct(int $orderId, int $supplierId, int $customerId, array $data = [])
    {
        $this->orderId = $orderId;
        $this->supplierId = $supplierId;
        $this->customerId = $customerId;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("supplier:orders:{$this->supplierId}"),
            new PrivateChannel('admin:orders:all'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'order_id' => $this->orderId,
            'supplier_id' => $this->supplierId,
            'customer_id' => $this->customerId,
            'event' => 'order.created',
            'data' => $this->data,
        ];
    }
}