<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonQuestionsController extends Controller
{
    public function __invoke(Request $request, Lesson $lesson)
    {
        $lesson->questions()
            ->whereNotIn('id', array_keys($request->input('old_question', [])))
            ->delete();

        foreach ($request->input('old_question', []) as $id => $question) {
            $answer = array_filter(array_map(function ($item) {
                return trim($item);
            }, explode(',', $request->input('old_answers')[$id])), function ($item) {
                return !empty($item);
            });

            $details = $request->input('old_description')[$id];

            $lesson->questions()
                ->where('id', $id)
                ->update(compact('question', 'answer', 'details'));
        }

        foreach ($request->input('new_question', []) as $i => $question) {
            $answer = array_filter(array_map(function ($item) {
                return trim($item);
            }, explode(',', $request->input('new_answers')[$i])), function ($item) {
                return !empty($item);
            });

            $type = 'fill_in';

            $pos = ($i + 1 + count($request->input('old_question', []))) * 100;

            $details = $request->input('new_description')[$i];
            $title = $request->input('new_title')[$i];

            $lesson->questions()
                ->create(compact(
                    'title',
                    'type',
                    'pos',
                    'details',
                    'question',
                    'answer'
                ));
        }

        return back();
    }
}
