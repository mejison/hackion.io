<?php

namespace App\Actions\LessonQuestions\Validators;

use App\Models\Question;
use App\Services\JudgeService;
use Exception;

class ValidateScriptingAnswerAction
{
    /**
     * Validate user scripting answer via Judge Service
     *
     * @throws Exception
     */
    public function __invoke(Question $question, array $userAnswers): void
    {
        if (empty($userAnswers[0])) {
            throw new Exception(__('Your answer is not correct.'));
        }

        resolve(JudgeService::class)
            ->checkSubmission(
                sourceCode: $userAnswers[0],
                stdIn: $question->answer[0]['text']
            );
    }
}
