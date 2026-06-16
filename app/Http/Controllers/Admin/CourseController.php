<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseStoreRequest;
use App\Http\Requests\Admin\CourseUpdateRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\Level;

/**
 * Class CourseController
 */
class CourseController extends Controller
{
    public function index()
    {
        return view('admin.course.index');
    }

    public function create()
    {
        $course = new Course;
        $categories = Category::forContent()->select('id', 'name')->get();
        $levels = Level::select('id', 'name')->get();

        return view('admin.course.create', compact(
            'course',
            'categories',
            'levels'
        ));
    }

    public function store(CourseStoreRequest $request)
    {
        $validated = $request->validated();

        $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/courses');
        unset($validated['image']);

        $validated['author_id'] = $request->user()->id;

        $course = Course::create($validated);

        return redirect()->to(route('admin.course.edit', $course))
            ->with('success', 'Course successfully created');
    }

    public function show(Course $course)
    {
        return view('admin.course.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $categories = Category::forContent()->select('id', 'name')->get();
        $levels = Level::select('id', 'name')->get();

        return view('admin.course.edit', compact(
            'course',
            'categories',
            'levels'
        ));
    }

    public function update(CourseUpdateRequest $request, Course $course)
    {
        $validated = $request->validated();

        if (!empty($validated['image'])) {
            $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/courses');
            unset($validated['image']);
        }

        $course->update($validated);

        return redirect()->to(route('admin.course.index'))
            ->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully');
    }
}
