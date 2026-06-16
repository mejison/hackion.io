<?php

namespace App\Livewire\Admin;

use App\Models\Level;
use Livewire\Component;
use Livewire\WithPagination;

class LevelsList extends Component
{
    use WithPagination;

    public $name;

    public $active = 1;

    public $selectedModel;

    public function createLevel()
    {
        Level::create([
            'name' => $this->name,
            'active' => $this->active ?? 1,
        ]);

        $this->name = '';
        $this->active = 1;

        session()->flash('success', 'Level successfully created');

        $this->redirect(route('admin.level.index'));
    }

    public function selectModel($id)
    {
        $this->selectedModel = Level::find($id);
    }

    public function selectModelForUpdate($id)
    {
        $this->selectedModel = Level::find($id);
        $this->name = $this->selectedModel->name;
        $this->active = $this->selectedModel->active;
    }

    public function updateLevel()
    {
        $this->selectedModel->name = $this->name;
        $this->selectedModel->active = $this->active;
        $this->selectedModel->save();
        session()->flash('success', 'Level successfully updated');

        $this->redirect(route('admin.level.index'));
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function render()
    {
        $levels = Level::query()
            ->paginate();

        return view('livewire.admin.levels-list', compact('levels'));
    }
}
