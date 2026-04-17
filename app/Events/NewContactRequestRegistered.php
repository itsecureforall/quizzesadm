<?php

namespace App\Events;

use App\Models\CustomerMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewContactRequestRegistered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $customer;


    /**
     * Create a new event instance.
     */
    public function __construct(CustomerMessage $message)
    {
        $this->customer = $message->customer;
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
