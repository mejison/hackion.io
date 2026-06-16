<?php

namespace App\Livewire\Frontend\Favourites;

use App\Models\Module;
use Livewire\Component;

class ModulesList extends Component
{
    protected $listeners = [
        'favourite-toggle' => 'refresh',
    ];

    public function render()
    {
        $modules = Module::getListFavouritedByUser(auth()->user());
        $completedModules = [];
        if (auth()->user()) {
            $completedModules = auth()->user()
                ->modulesProgress()
                ->whereIn('module_id', $modules->pluck('id')->toArray())
                ->where('progress', 100)
                ->pluck('module_id')
                ->toArray();
        }

        return view('livewire.frontend.favourites.modules-list', compact('modules', 'completedModules'));
    }
}
