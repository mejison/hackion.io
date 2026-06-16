<?php

namespace App\Livewire\Frontend\Lessons;

use Livewire\Component;

class LessonQuestions extends Component
{
    public $lesson;

    public $currentQuestion;

    public function mount()
    {
        $this->currentQuestion = $this->lesson->questions->first();
    }

    public function render()
    {
        return view('livewire.frontend.lessons.lesson-questions');
    }
}
