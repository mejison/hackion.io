<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Services\ProgressService;

class ModuleController extends Controller
{
    public function index()
    {
        return view('frontend.modules.index');
    }

    public function show($slug)
    {
        $module = Module::findBySlugOrFail($slug);

        $user = auth()->user();

        $moduleProgress = null;
        if ($user) {
            $moduleProgress = $user->modulesProgress()
                ->where('module_id', $module->id)
                ->first();
        }

        $sections = $module->sections()
            ->select('id', 'title', 'duration_minutes')
            ->get();

        return view('frontend.modules.show', compact('module', 'sections', 'moduleProgress'));
    }

    public function start(ProgressService $progressService, string $slug)
    {
        $module = Module::findBySlugOrFail($slug);

        $progressService->startModule(auth()->user(), $module);

        $completedLessonsIds = auth()->user()->completedLessons()->pluck('lesson_id');

        $lesson = $module->activeLessons()
            ->whereNotIn('id', $completedLessonsIds)
            ->orderBy('pos')
            ->first();

        if (!$lesson) {
            return back();
        }

        return redirect()->to(route('lessons.show', $lesson->slug));
    }
}
