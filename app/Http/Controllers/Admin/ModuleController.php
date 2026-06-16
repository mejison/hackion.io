<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModuleCreateRequest;
use App\Http\Requests\Admin\ModuleUpdateRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use App\Models\Module;

/**
 * Class ModuleController
 */
class ModuleController extends Controller
{
    public function index()
    {
        return view('admin.module.index');
    }

    public function create()
    {
        $module = new Module();
        $categories = Category::forContent()->select('id', 'name')->get();
        $levels = Level::select('id', 'name')->get();
        $courses = Course::select('id', 'title')->get();

        return view('admin.module.create', compact(
            'module',
            'categories',
            'levels',
            'courses'
        ));
    }

    public function store(ModuleCreateRequest $request)
    {
        $validated = $request->validated();

        if (!empty($validated['image'])) {
            $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/modules');
            unset($validated['image']);
        }

        $validated['author_id'] = auth()->id();

        $module = Module::create($validated);

        return redirect()->to(route('admin.module.edit', $module))
            ->with('success', 'Module successfully created');
    }

    public function show(Module $module)
    {
        return view('admin.module.show', compact('module'));
    }

    public function edit(Module $module)
    {
        $categories = Category::forContent()->select('id', 'name')->get();
        $levels = Level::select('id', 'name')->get();
        $courses = Course::select('id', 'title')->get();

        return view('admin.module.edit', compact(
            'module',
            'categories',
            'levels',
            'courses'
        ));
    }

    public function update(ModuleUpdateRequest $request, Module $module)
    {
        $validated = $request->validated();

        if (!empty($validated['image'])) {
            $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/modules');
            unset($validated['image']);
        }

        $module->update($validated);

        return redirect()->to(route('admin.module.index'))
            ->with('success', 'Module updated successfully');
    }

    /**
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function destroy(Module $module)
    {
        return redirect()->route('modules.index')
            ->with('success', 'Module deleted successfully');
    }
}
