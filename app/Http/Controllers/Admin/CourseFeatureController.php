<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseFeatureController extends Controller
{
    public function __invoke(Request $request, Course $course)
    {
        $course->features()
            ->whereNotIn('id', array_keys($request->input('old_name') ?: []))
            ->delete();

        foreach ($request->input('old_name', []) as $id => $name) {
            $description = $request->input('old_description')[$id];
            $course->features()
                ->where('id', $id)
                ->update(compact('name', 'description'));
        }

        foreach ($request->input('new_name', []) as $i => $name) {
            $description = $request->input('new_description')[$i];
            $course->features()
                ->create(compact('name', 'description'));
        }

        return back();
    }
}
