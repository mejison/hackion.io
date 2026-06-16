<?php

namespace App\Livewire\Frontend\Lessons;

use App\Models\Lesson;
use App\Models\Question;
use Livewire\Component;

class QuestionsMenu extends Component
{
    public Lesson $lesson;

    public $questions;

    public $currentQuestion;

    public $currentQuestionIndex = 1;

    protected $listeners = ['go-to-next-question' => 'goToNextQuestion'];

    public function mount()
    {
        $this->questions = $this->lesson->questions()->orderBy('pos')->get();
    }

    public function changeQuestion($id)
    {
        $this->currentQuestion = $this->lesson->questions()->findOrFail($id);
        $this->currentQuestionIndex = $this->currentQuestion->positionForHuman;
        $this->dispatch('change-current-question', $this->currentQuestion);
    }

    public function skipQuestion()
    {
        $answers = session('lesson_answers_'.$this->lesson->id, []);
        $answers[$this->currentQuestion->id] = [
            'status' => 'skipped',
        ];
        session()->put('lesson_answers_'.$this->lesson->id, $answers);
        $this->goToNextQuestion();
    }

    public function nextQuestion()
    {
        $this->dispatch('next-question');
    }

    public function previousQuestion()
    {
        $question = $this->lesson->questions()
            ->where('pos', '<=', $this->currentQuestion->pos)
            ->where('id', '!=', $this->currentQuestion->id)
            ->orderBy('pos', 'desc')
            ->first();

        if ($question) {
            $this->changeQuestion($question->id);
        }
    }

    public function goToNextQuestion()
    {
        $question = $this->lesson->questions()
            ->where('pos', '>=', $this->currentQuestion->pos)
            ->where('id', '!=', $this->currentQuestion->id)
            ->orderBy('pos')
            ->first();

        if ($question) {
            $this->changeQuestion($question->id);
        } else {
            $answers = array_filter(session('lesson_answers_'.$this->currentQuestion->lesson_id),
                function ($answerInfo) {
                    return !empty($answerInfo['answers']);
                });

            $currentUser = auth()->user();

            if (count($answers) == $this->currentQuestion->lesson->questions->count()) {
                if (!$currentUser->completedLessons()->where('lesson_id',
                    $this->currentQuestion->lesson_id)->exists()) {
                    $currentUser->completedLessons()->create([
                        'lesson_id' => $this->currentQuestion->lesson_id,
                        'answer' => $answers,
                    ]);
                }

                $this->redirect(route('modules.show', $this->currentQuestion->lesson->module->slug));
            } else {
                $this->addError('error', 'You need to answer all questions to finish');
            }
        }
    }

    public function render()
    {
        $answers = session('lesson_answers_'.$this->lesson->id, []);
        $questionStatus = function (Question $question) use ($answers) {
            if ($this->currentQuestion->id === $question->id) {
                return 'current';
            }

            if (isset($answers[$question->id]) && isset($answers[$question->id]['status'])) {
                return $answers[$question->id]['status'];
            }

            return 'not-started';
        };

        return view('livewire.frontend.lessons.questions-menu', compact('questionStatus'));
    }
}
