<?php

namespace App\Livewire\Admin\Questions;

use App\Models\Lesson;
use App\Models\Question;
use Livewire\Component;

class CreateQuestion extends Component
{
    public Lesson $lesson;

    public $name;

    public $question;

    public $description;

    public ?string $type = '';

    public ?Question $model = null;

    public $answers = [''];

    protected $listeners = [
        'select-question' => 'selectQuestion',
        'reset-question' => 'resetQuestion',
    ];

    public function selectQuestion(Question $question): void
    {
        $this->model = $question;

        $this->fillForm();
    }

    public function resetQuestion(): void
    {
        $this->model = null;
    }

    public function addAnswer(): void
    {
        if ($this->type === Question::TYPE_CHOICE_MULTIPLE) {
            $this->answers[] = [
                'text' => '',
                'correct' => false,
            ];
        } elseif ($this->type === Question::TYPE_DRAG_AND_DROP) {
            $this->answers[] = [
                'text' => '',
                'result' => '',
            ];
        } else {
            $this->answers[] = '';
        }
    }

    public function removeAnswer($i): void
    {
        if (count($this->answers) > 1) {
            unset($this->answers[$i]);
        }
    }

    public function updatedQuestion()
    {
        if ($this->type === Question::TYPE_FILL_IN_ADVANCE) {
            preg_match_all('/_input_(\d+)_/', $this->question, $matches);

            $answersCount = count($matches[0]);
            $originalAnswers = $this->answers;
            $this->answers = [];
            for ($i = 0; $i < $answersCount; $i++) {
                $this->answers[] = $originalAnswers[$i] ?? '';
            }
        }
    }

    public function updatedType()
    {
        if ($this->type === Question::TYPE_CHOICE_MULTIPLE) {
            $this->answers = [
                [
                    'text' => '',
                    'correct' => false,
                ]
            ];
        } elseif ($this->type === Question::TYPE_DRAG_AND_DROP) {
            $this->answers = [
                [
                    'text' => '',
                    'result' => '',
                ]
            ];
        } else {
            $this->answers = [''];
        }
    }

    public function saveQuestion(): void
    {
        $this->validate([
            'name' => 'required',
            'question' => 'required',
            'type' => 'required',
        ]);

        if (!$this->model) {
            $question = $this->lesson->questions()->create([
                'title' => $this->name,
                'question' => $this->question,
                'details' => $this->description,
                'type' => $this->type,
                'answer' => array_filter($this->answers, function ($answer) {
                    return is_array($answer) ? !empty(trim($answer['text'])) : !empty(trim($answer));
                }),
                'pos' => $this->lesson->questions()->orderBy('pos', 'desc')->first()?->pos + 100,
            ]);

            $this->dispatch('question-created', $question);
        } else {
            $this->model->update([
                'title' => $this->name,
                'question' => $this->question,
                'details' => $this->description,
                'type' => $this->type,
                'answer' => array_filter($this->answers, function ($answer) {
                    return is_array($answer) ? !empty(trim($answer['text'])) : !empty(trim($answer));
                }),
            ]);

            $this->dispatch('question-updated', $this->model);
        }

        $this->resetForm();
    }

    public function render()
    {
        $types = Question::TYPES;

        return view('livewire.admin.questions.create-question', compact('types'));
    }

    private function resetForm(): void
    {
        $this->question = '';
        $this->name = '';
        $this->description = '';
        $this->type = '';
        $this->answers = [''];
    }

    private function fillForm()
    {
        $this->question = $this->model->question;
        $this->name = $this->model->title;
        $this->description = $this->model->details;
        $this->type = $this->model->type;
        $this->answers = $this->model->answer;
    }
}
