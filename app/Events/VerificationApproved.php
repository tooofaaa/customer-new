<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VerificationApproved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $portalUserId;
    public $portalType;
    public $portalName;

    public function __construct($portalUserId, $portalType, $portalName)
    {
        $this->portalUserId = $portalUserId;
        $this->portalType = $portalType;
        $this->portalName = $portalName;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('customer:verification:' . $this->portalUserId);
    }

    public function broadcastWith()
    {
        return [
            'portalUserId' => $this->portalUserId,
            'portalType' => $this->portalType,
            'portalName' => $this->portalName,
        ];
    }
}
