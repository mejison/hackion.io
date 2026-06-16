<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Services\ProgressService;

class CourseController extends Controller
{
    public function index()
    {
        return view('frontend.courses.index');
    }

    public function show($slug)
    {
        $course = Course::findBySlugOrFail($slug);

        $modulesByLevel = Module::getListForCourse($course);
        $activeModules = $course->activeModules()->withCount('activeLessons')->get();
        $activeModulesCount = $activeModules->count();
        $activeLessonsCount = $activeModules->sum('active_lessons_count');
        $durationInMinutes = $activeModules->sum('duration_minutes');
        $hours = floor($durationInMinutes / 60);
        $duration = $hours.' hrs '.($durationInMinutes - $hours * 60).' min';
        $completedModules = [];
        $completedModuleByLevel = [];

        $favorited = false;
        if ($user = auth()->user()) {
            $favorited = $course->hasBeenFavoritedBy($user);
            $completedModules = $user
                ->modulesProgress()
                ->whereIn('module_id', $activeModules->pluck('id')->toArray())
                ->where('progress', 100)
                ->pluck('module_id')
                ->toArray();

            $completedModuleByLevel = $course->modules()->where(function ($q) use ($user) {
                $q->with('progress')->whereHas('progress', function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                        ->where('progress', 100);
                });
            })->get()->groupBy('level_id')->map(function ($collection) {
                return $collection->count();
            });
        }

        $courseProgress = null;
        if ($user = auth()->user()) {
            $courseProgress = $user
                ->coursesProgress()
                ->where('course_id', $course->id)
                ->first();
        }

        return view('frontend.courses.show', compact(
            'favorited',
            'course',
            'modulesByLevel',
            'activeModulesCount',
            'activeLessonsCount',
            'duration',
            'courseProgress',
            'completedModules',
            'completedModuleByLevel',
        ));
    }

    public function start(ProgressService $progressService, string $slug)
    {
        $course = Course::findBySlugOrFail($slug);

        $progressService->startCourse(auth()->user(), $course);

        $firstUnfinishedModule = $course->unfinishedModule()->first();

        if (!$firstUnfinishedModule && !$firstUnfinishedModule = $course->activeModulesWithoutProgress()->first()) {
            return back();
        }

        if (!auth()->user()->moduleProgress($firstUnfinishedModule)->id) {
            auth()->user()->modulesProgress()->create([
                'module_id' => $firstUnfinishedModule->id,
                'progress' => 0,
            ]);
        }

        return redirect()->to(route('modules.start', $firstUnfinishedModule->slug));
    }
}
