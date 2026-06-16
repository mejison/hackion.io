<?php

namespace App\Actions\LessonQuestions\Validators;

use App\Models\Question;
use Exception;

class ValidateMultipleChoiceAnswerAction
{
    /**
     * @throws Exception
     */
    public function __invoke(Question $question, array $userAnswers): void
    {
        $correctAnswers = array_keys(array_filter($question->answer, function ($answer) {
            return $answer['correct'] ?? false;
        }));

        sort($correctAnswers);

        $userAnswers = array_keys(array_filter($userAnswers, function ($answer) {
            return !empty($answer);
        }));

        sort($userAnswers);

        if ($userAnswers !== $correctAnswers) {
            throw new Exception(__('Your answer is not correct.'));
        }
    }
}
