<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PujaActualizada implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $remate;

    public function __construct($remate)
    {
        $this->remate = $remate;
    }

    public function broadcastOn()
    {
        return new PresenceChannel('remate.' . $this->remate->id);
    }

    public function broadcastWith()
    {
        return [
            'puja_actual' => $this->remate->puja_actual,
        ];
    }
}
