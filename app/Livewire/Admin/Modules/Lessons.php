<?php

namespace App\Livewire\Admin\Modules;

use App\Models\CompletedLesson;
use App\Models\Lesson;
use App\Models\Module;
use Livewire\Component;

class Lessons extends Component
{
    public Module $module;

    public $selectedModel;

    protected $listeners = ['sort-lessons' => 'sortLessons'];

    public function sortLessons(...$lessonsData)
    {
        foreach ($lessonsData as $lessonData) {
            Lesson::query()
                ->where('id', $lessonData['id'])
                ->update([
                    'section_id' => $lessonData['section_id'],
                    'pos' => $lessonData['pos'],
                ]);
        }
    }

    public function selectModel($id)
    {
        $this->selectedModel = Lesson::find($id);
    }

    public function deleteModel()
    {
        $lesson_id = $this->selectedModel->id;
        $module_id = $this->selectedModel->module->id;
        $module = Module::find($module_id);
        $allCompletedLesson = CompletedLesson::where('lesson_id', $lesson_id);

        $allCompletedLesson->delete();
        $this->selectedModel->delete();
        $module->reCalculateProgressProperties();
    }

    public function render()
    {
        $sections = $this->module
            ->sections()
            ->with('lessons')
            ->orderBy('pos')
            ->get();

        return view('livewire.admin.modules.lessons', compact('sections'));
    }
}
