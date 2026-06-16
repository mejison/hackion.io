<?php

namespace App\Events\Completed;

use App\Models\Laboratory;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LaboratoryCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $laboratory;

    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, Laboratory $laboratory)
    {
        $this->user = $user;
        $this->laboratory = $laboratory;
    }
}
