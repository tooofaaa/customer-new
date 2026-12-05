<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WalletTransactionCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $walletType;
    public $walletId;
    public $type;
    public $amount;
    public $balanceAfter;

    public function __construct($walletType, $walletId, $type, $amount, $balanceAfter)
    {
        $this->walletType = $walletType;
        $this->walletId = $walletId;
        $this->type = $type;
        $this->amount = $amount;
        $this->balanceAfter = $balanceAfter;
    }

    public function broadcastOn()
    {
        return new Channel('supplier:wallet:' . $this->walletId);
    }

    public function broadcastWith()
    {
        return [
            'walletType' => $this->walletType,
            'walletId' => $this->walletId,
            'type' => $this->type,
            'amount' => $this->amount,
            'balanceAfter' => $this->balanceAfter,
        ];
    }
}
