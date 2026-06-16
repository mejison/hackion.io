<?php

namespace App\Livewire\Frontend\Laboratories;

use App\Actions\Laboratory\DestroyInstance;
use App\Actions\Laboratory\ResetInstance;
use Carbon\Carbon;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CurrentLaboratory extends Component
{
    public $instance;

    public $view = 'desktop';

    protected $listeners = [
        'instance-created' => 'instanceCreated',
        'instance-stopped' => 'instanceStopped',
    ];

    public function refresh(): StreamedResponse
    {
        [$this->instance, $connection] = (new ResetInstance())(
            instance: $this->instance
        );

        $this->dispatch('instance-refreshed');

        return response()->streamDownload(function () use ($connection) {
            echo $connection;
        }, 'client.ovpn');
    }

    public function addHour(): void
    {
        $this->instance->update([
            'deadline_at' => Carbon::parse($this->instance->deadline_at)->addHour(),
        ]);

        $this->resetErrorBag('createError');
        $this->dispatch('alert',
            ['type' => 'success', 'message' => __('messages.successfully_added_hour_to_instance')]);
    }

    public function stop(): void
    {
        (new DestroyInstance())($this->instance);

        $this->instance = null;

        $this->resetErrorBag('createError');
        $this->dispatch('instance-stopped');
    }

    public function instanceCreated($id)
    {
        $this->instance = auth()->user()->laboratoryInstances()->findOrFail($id);
    }

    public function instanceStopped()
    {
        $this->instance = null;
    }

    public function render()
    {
        return view('livewire.frontend.laboratories.current-laboratory');
    }
}
