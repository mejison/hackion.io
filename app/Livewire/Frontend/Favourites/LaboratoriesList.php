<?php

namespace App\Livewire\Frontend\Favourites;

use App\Models\Laboratory;
use App\Models\LaboratoryInstance;
use Livewire\Component;

class LaboratoriesList extends Component
{
    public function render()
    {
        $laboratories = Laboratory::getListFavouritedByUser(auth()->user());
        $completedLaboratories = [];
        if (auth()->id()) {
            $completedLaboratories = LaboratoryInstance::query()
                ->where('user_id', auth()->id())
                ->whereIn('laboratory_id', $laboratories->pluck('id'))
                ->where('user_flag_solved', 1)
                ->where('root_flag_solved', 1)
                ->pluck('laboratory_id')
                ->toArray();
        }

        return view('livewire.frontend.favourites.laboratories-list', compact('laboratories', 'completedLaboratories'));
    }
}
