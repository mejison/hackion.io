<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Category;

class LearningController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $coursesProgress = $user->coursesProgress()->with([
            'course', 'course.category', 'course.level'
        ])->get()->sortByDesc('updated_at');
        $modulesProgress = $user->modulesProgress()->with('module')->get()->groupBy('module.category_id');

        $modulesProgress = $modulesProgress->map(function ($modules) {
            return $modules->sortByDesc('updated_at');
        })->sortByDesc(function ($category) {
            return $category->first()?->updated_at;
        });

        $categories = Category::forContent()->get()->keyBy('id');

        return view('frontend.account.learning', compact('coursesProgress', 'modulesProgress', 'categories'));
    }
}
