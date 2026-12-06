<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast when an order's status changes.
 *
 * Channels:
 *   - customer:orders:{customerId} -> notifies the order owner
 *   - admin:orders:all             -> notifies all admin listeners
 */
class OrderStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $orderId;
    public int $customerId;
    public int $supplierId;
    public string $oldStatus;
    public string $newStatus;

    /**
     * Create a new event instance.
     */
    public function __construct(
        int $orderId,
        int $customerId,
        int $supplierId,
        string $oldStatus,
        string $newStatus
    ) {
        $this->orderId = $orderId;
        $this->customerId = $customerId;
        $this->supplierId = $supplierId;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("customer:orders:{$this->customerId}"),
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
            'customer_id' => $this->customerId,
            'supplier_id' => $this->supplierId,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'event' => 'order.status_changed',
        ];
    }
}