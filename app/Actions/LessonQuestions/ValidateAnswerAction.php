<?php

namespace App\Actions\LessonQuestions;

use App\Actions\LessonQuestions\Validators\ValidateAdvancedFillInAnswerAction;
use App\Actions\LessonQuestions\Validators\ValidateDragAndDropAnswerAction;
use App\Actions\LessonQuestions\Validators\ValidateMultipleChoiceAnswerAction;
use App\Actions\LessonQuestions\Validators\ValidateScriptingAnswerAction;
use App\Actions\LessonQuestions\Validators\ValidateSimpleFillInAnswerAction;
use App\Models\Question;
use Exception;

class ValidateAnswerAction
{
    /**
     * Validate answer questions by type
     *
     * @throws Exception
     */
    public function __invoke(Question $question, array $userAnswers): void
    {
        match ($question->type) {
            Question::TYPE_FILL_IN_ADVANCE => (new ValidateAdvancedFillInAnswerAction())(
                question: $question,
                userAnswers: $userAnswers
            ),
            Question::TYPE_FILL_IN_SHORT, Question::TYPE_FILL_IN_LONG => (new ValidateSimpleFillInAnswerAction())(
                question: $question,
                userAnswers: $userAnswers
            ),
            Question::TYPE_CHOICE_MULTIPLE => (new ValidateMultipleChoiceAnswerAction())(
                question: $question,
                userAnswers: $userAnswers
            ),
            Question::TYPE_DRAG_AND_DROP => (new ValidateDragAndDropAnswerAction())(
                question: $question,
                userAnswers: $userAnswers
            ),
            Question::TYPE_SCRIPTING => (new ValidateScriptingAnswerAction())(
                question: $question,
                userAnswers: $userAnswers
            ),
            default => throw new Exception('Unsupported question type'),
        };
    }
}
