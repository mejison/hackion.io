<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LessonCreateRequest;
use App\Http\Requests\Admin\LessonUpdateRequest;
use App\Models\Lesson;
use App\Models\Section;

class LessonController extends Controller
{
    public function index()
    {
        return view('admin.lesson.index');
    }

    public function create()
    {
        $section = Section::findOrFail(\request('section_id'));
        $lesson = new Lesson;
        $sections = Section::query()
            ->where('module_id', $section->module_id)
            ->get();

        return view('admin.lesson.create', compact('lesson', 'sections'));
    }

    public function store(LessonCreateRequest $request)
    {
        $validated = $request->validated();

        $validated['pos'] = 100;
        $validated['module_id'] = Section::findOrFail($request->input('section_id'))->module_id;

        if (!empty($validated['picture'])) {
            $validated['picture'] = '/storage/app/'.$request->file('picture')->store(path: 'public/lessons');
        }

        $lesson = Lesson::create($validated);

        $lesson->module->reCalculateProgressProperties();

        return redirect()->to(route('admin.lesson.edit', $lesson))
            ->with('success', 'Lesson successfully created');
    }

    public function show(Lesson $lesson)
    {
        return redirect()->route('admin.lesson.edit', $lesson);
    }

    public function edit(Lesson $lesson)
    {
        $sections = Section::query()
            ->where('module_id', $lesson->module_id)
            ->get();

        return view('admin.lesson.edit', compact('lesson', 'sections'));
    }

    public function update(LessonUpdateRequest $request, Lesson $lesson)
    {
        $validated = $request->validated();

        $validated['pos'] = 100;
        $validated['module_id'] = Section::findOrFail($request->input('section_id'))->module_id;

        if (!empty($validated['picture'])) {
            $validated['picture'] = '/storage/app/'.$request->file('picture')->store(path: 'public/lessons');
        }

        $lesson->update($validated);

        return redirect()->to(route('admin.lesson.edit', $lesson))
            ->with('success', 'Lesson successfully updated');
    }
}
