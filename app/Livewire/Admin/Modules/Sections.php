<?php

namespace App\Livewire\Admin\Modules;

use App\Models\Module;
use App\Models\Section;
use Livewire\Component;

class Sections extends Component
{
    public Module $module;

    public $name;

    public $description;

    public $pos;

    public $selectedModel;

    protected $listeners = ['sort-sections' => 'sortSections'];

    public function sortSections(...$sections)
    {
        foreach ($sections as $sectionData) {
            Section::query()
                ->where('id', $sectionData['id'])
                ->update(['pos' => $sectionData['pos']]);
        }
    }

    public function createSection()
    {
        $this->module->sections()->create([
            'title' => $this->name,
            'short_description' => $this->description,
            'pos' => $this->pos,
        ]);
        $this->name = '';
        $this->description = '';
        $this->pos = 100;
    }

    public function selectModel($id)
    {
        $this->selectedModel = Section::find($id);
    }

    public function selectModelForUpdate($id)
    {
        $this->selectedModel = Section::find($id);
        $this->name = $this->selectedModel->title;
        $this->description = $this->selectedModel->short_description;
        $this->pos = $this->selectedModel->pos;
    }

    public function updateSection()
    {
        $this->selectedModel->title = $this->name;
        $this->selectedModel->pos = $this->pos;
        $this->selectedModel->short_description = $this->description;
        $this->selectedModel->save();
        $this->name = '';
        $this->description = '';
        $this->pos = 100;
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function render()
    {
        $sections = $this->module->sections()
            ->withCount('lessons')
            ->orderBy('pos')
            ->get();

        return view('livewire.admin.modules.sections', compact('sections'));
    }
}
