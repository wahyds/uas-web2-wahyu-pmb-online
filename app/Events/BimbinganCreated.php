<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; // <--- ini penting
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BimbinganCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $tiket;

    /**
     * Create a new event instance.
     */
    public function __construct($tiket)
    {
        $this->tiket = $tiket;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new Channel('bimbingan-channel');
    }

    /**
     * Optional: ubah data yang dikirim ke frontend
     */
    public function broadcastWith()
    {
        return [
            'tiket' => [
                'id' => $this->tiket->id,
                'judul' => $this->tiket->judul,
                'user' => $this->tiket->user->name ?? 'Guest',
                'status' => $this->tiket->status ?? 'baru',
            ]
        ];
    }
}
