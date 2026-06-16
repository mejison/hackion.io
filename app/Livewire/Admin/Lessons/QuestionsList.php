<?php

namespace App\Livewire\Admin\Lessons;

use App\Models\Lesson;
use App\Models\Question;
use Livewire\Component;

class QuestionsList extends Component
{
    public Lesson $lesson;

    public $questions;

    public $selectedModel;

    protected $listeners = [
        'sort-questions' => 'sortQuestions',
        'question-created' => 'questionCreated',
    ];

    public function mount(): void
    {
        $this->questions = $this->lesson->questions()->orderBy('pos')->get();
    }

    public function sortQuestions(...$questionsData)
    {
        foreach ($questionsData as $questionsDatum) {
            Question::query()
                ->where('id', $questionsDatum['id'])
                ->update([
                    'pos' => $questionsDatum['pos'],
                ]);
        }
        $this->questions = $this->lesson->questions()->orderBy('pos')->get();
    }

    public function questionCreated(): void
    {
        $this->questions = $this->lesson->questions()->orderBy('pos')->get();
    }

    public function selectModel($id): void
    {
        $this->selectedModel = $this->lesson->questions()->find($id);
        $this->dispatch('select-question', $this->selectedModel);
    }

    public function deleteModel(): void
    {
        $this->selectedModel->delete();
        $this->selectedModel = null;
        $this->dispatch('reset-question');
        $this->questions = $this->lesson->questions()->orderBy('pos')->get();
    }

    public function resetSelectedModel(): void
    {
        $this->selectedModel = null;
        $this->dispatch('reset-question');
    }

    public function render()
    {
        return view('livewire.admin.lessons.questions-list');
    }
}
