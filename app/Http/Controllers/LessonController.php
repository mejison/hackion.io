<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $lesson = Lesson::findBySlugOrFail($slug);

        $currentUser = auth()->user();

        if (!$currentUser && !$lesson->is_preview) {
            session()->flash('error', __('messages.need_to_login'));

            return back();
        }

        if (!$lesson->is_preview && !$currentUser->subscribed()) {
            return redirect()->route('account.billing', ['requires_subscription' => 'true']);
        }

        $previousLesson = $lesson->getPreviousLesson();
        $nextLesson = $lesson->getNextLesson();

        if ($lesson->isVideo() || $lesson->isText()) {
            if ($request->user()) {
                if (!$request->user()->lessonCompleted($lesson)) {
                    $request->user()->completedLessons()->create([
                        'lesson_id' => $lesson->id,
                    ]);
                }
            }
        }

        $view = $lesson->isQuiz() ? 'quiz' : 'text-video';

        return view('frontend.lesson.'.$view, compact('lesson', 'previousLesson', 'nextLesson'));
    }
}
