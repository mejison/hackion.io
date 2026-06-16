<?php

namespace App\Actions\LessonQuestions\Validators;

use App\Models\Question;
use Exception;

class ValidateAdvancedFillInAnswerAction
{
    /**
     * @throws Exception
     */
    public function __invoke(Question $question, array $userAnswers): void
    {
        $correctAnswers = $question->answer;

        foreach ($correctAnswers as $index => $answerVariants) {
            if (!isset($userAnswers[$index])) {
                throw new Exception(__('Your answer is not correct.'));
            }

            if (!in_array($userAnswers[$index], explode(',', $answerVariants))) {
                throw new Exception(__('Your answer is not correct.'));
            }
        }
    }
}
