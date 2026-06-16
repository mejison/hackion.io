<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laboratory;
use Illuminate\Http\Request;

class LaboratoryQuestionsController extends Controller
{
    public function __invoke(Request $request, Laboratory $laboratory)
    {
        $laboratory->questions()
            ->whereNotIn('id', array_keys($request->input('old_question', [])))
            ->delete();

        foreach ($request->input('old_question', []) as $id => $question) {
            $answers = array_filter(array_map(function ($item) {
                return trim($item);
            }, explode(',', $request->input('old_answers')[$id])), function ($item) {
                return !empty($item);
            });

            $laboratory->questions()
                ->where('id', $id)
                ->update(compact('question', 'answers'));
        }

        foreach ($request->input('new_question', []) as $i => $question) {
            $answers = array_filter(array_map(function ($item) {
                return trim($item);
            }, explode(',', $request->input('new_answers')[$i])), function ($item) {
                return !empty($item);
            });
            $laboratory->questions()
                ->create(compact('question', 'answers'));
        }

        return back();
    }
}
