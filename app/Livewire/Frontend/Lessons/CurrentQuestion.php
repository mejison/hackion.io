<?php

namespace App\Livewire\Frontend\Lessons;

use App\Actions\LessonQuestions\ValidateAnswerAction;
use App\Models\Question;
use Illuminate\View\View;
use Livewire\Component;

class CurrentQuestion extends Component
{
    public $currentQuestion;

    public $answers = [];

    protected $listeners = [
        'next-question' => 'saveQuestionAnswers',
        'save-and-exit' => 'saveAndExit',
        'change-current-question' => 'changeQuestion',
        'answers-updated' => 'answersUpdated',
        'lesson-time-expired' => 'lessonTimeExpired',
    ];

    public function mount(): void
    {
        $questionAnswers = session('lesson_answers_'.$this->currentQuestion->lesson_id,
            [])[$this->currentQuestion->id] ?? [];

        if (!empty($questionAnswers['answers'])) {
            $this->answers = $questionAnswers['answers'];
        }
    }

    public function lessonTimeExpired(): void
    {
        session()->forget('lesson_remaining_seconds:'.$this->currentQuestion->lesson->id);

        $this->redirect(route('lessons.show', $this->currentQuestion->lesson));
    }

    public function answersUpdated($answers): void
    {
        $this->answers = $answers;
    }

    public function changeQuestion(Question $question): void
    {
        $this->currentQuestion = $question;
        $questionAnswers = session('lesson_answers_'.$this->currentQuestion->lesson_id,
            [])[$this->currentQuestion->id] ?? [];

        if (!empty($questionAnswers['answers'])) {
            $this->answers = $questionAnswers['answers'];
        } else {
            $this->answers = [];
        }

        $this->dispatch('questionChanged');
    }

    public function saveQuestionAnswers(): void
    {
        $this->resetErrorBag('answers');

        $this->validateAnswers();

        if (!$this->getErrorBag()->has('answers')) {
            $answers = session('lesson_answers_'.$this->currentQuestion->lesson->id, []);
            $answers[$this->currentQuestion->id] = [
                'status' => 'solved',
                'answers' => $this->answers,
            ];
            session()->put('lesson_answers_'.$this->currentQuestion->lesson->id, $answers);

            $this->dispatch('go-to-next-question');
        }
    }

    public function saveAndExit($secondsRemaining): void
    {
        session()->put('lesson_remaining_seconds:'.$this->currentQuestion->lesson->id, $secondsRemaining);
        $this->redirect(route('modules.show', $this->currentQuestion->lesson->module));
    }

    public function render(): View
    {
        $formattedQuestion = preg_replace_callback('/_input_(\d+)_/', function ($res) {
            return '<input type="text" wire:model.live.debounce.500ms="answers.'.$res[1].'" class="form-control form-control--alt form-control__8ch">';
        }, $this->currentQuestion->question);

        return view('livewire.frontend.lessons.current-question', compact('formattedQuestion'));
    }

    private function validateAnswers(): void
    {
        try {
            (new ValidateAnswerAction())(
                question: $this->currentQuestion,
                userAnswers: $this->answers
            );
        } catch (\Exception $exception) {
            $this->addError('answers', $exception->getMessage());
        }
    }
}
