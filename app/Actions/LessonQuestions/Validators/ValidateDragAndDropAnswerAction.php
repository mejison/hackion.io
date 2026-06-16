<?php

namespace App\Actions\LessonQuestions\Validators;

use App\Models\Question;
use Exception;

class ValidateDragAndDropAnswerAction
{
    /**
     * @throws Exception
     */
    public function __invoke(Question $question, array $userAnswers): void
    {
        $correctAnswers = [];
        foreach ($question->answer as $item) {
            $correctAnswers['a'.$item['text']] = $item['result'];
        }

        if (isset($userAnswers['a'])) {
            unset($userAnswers['a']);
        }

        ksort($userAnswers);
        ksort($correctAnswers);

        if ($userAnswers !== $correctAnswers) {
            throw new Exception(__('Your answer is not correct.'));
        }
    }
}
