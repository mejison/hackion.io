<?php

namespace App\Actions\LessonQuestions\Validators;

use App\Models\Question;
use Exception;

class ValidateSimpleFillInAnswerAction
{
    /**
     * @throws Exception
     */
    public function __invoke(Question $question, array $userAnswers): void
    {
        $correctAnswers = $question->answer;
        $userAnswer = array_shift($userAnswers);

        if (empty($userAnswer)) {
            throw new Exception(__('Your answer is not correct.'));
        }

        if (!in_array($userAnswer, $correctAnswers)) {
            throw new Exception(__('Your answer is not correct.'));
        }
    }
}
