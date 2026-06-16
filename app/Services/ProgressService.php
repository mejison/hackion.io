<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Module;
use App\Models\User;

class ProgressService
{
    /**
     * Create module and course progress for user
     */
    public function startModule(User $user, Module $module): void
    {
        if (!$user->moduleProgress($module)->id) {
            $user->modulesProgress()->create([
                'module_id' => $module->id,
                'progress' => 0,
            ]);
        }

        $this->startCourse($user, $module->course);
    }

    /**
     * Create course progress for user
     */
    public function startCourse(User $user, Course $course): void
    {
        if (!$user->courseProgress($course)->id) {
            $course->progress()->create([
                'user_id' => auth()->id(),
                'progress' => 0,
            ]);
        }
    }
}
