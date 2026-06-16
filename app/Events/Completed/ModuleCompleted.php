<?php

namespace App\Events\Completed;

use App\Models\Module;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ModuleCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $module;

    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, Module $module)
    {
        $this->module = $module;
        $this->user = $user;
    }
}
