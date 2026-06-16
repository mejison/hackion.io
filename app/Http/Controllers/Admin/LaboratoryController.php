<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LaboratoryCreateRequest;
use App\Http\Requests\Admin\LaboratoryUpdateRequest;
use App\Models\Category;
use App\Models\Laboratory;

class LaboratoryController extends Controller
{
    public function index()
    {
        return view('admin.laboratory.index');
    }

    public function create()
    {
        $laboratory = new Laboratory();
        $levels = range(1, 4);
        $categories = Category::forLabs()->get();

        return view('admin.laboratory.create', compact('laboratory', 'levels', 'categories'));
    }

    public function store(LaboratoryCreateRequest $request)
    {
        $validated = $request->validated();

        $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/laboratories');
        unset($validated['image']);

        $laboratory = Laboratory::create($validated);

        return redirect()->to(route('admin.laboratory.edit', $laboratory))
            ->with('success', 'Laboratory successfully created');
    }

    public function edit(Laboratory $laboratory)
    {
        $levels = range(1, 4);
        $categories = Category::forLabs()->get();

        return view('admin.laboratory.edit', compact('laboratory', 'levels', 'categories'));
    }

    public function update(LaboratoryUpdateRequest $request, Laboratory $laboratory)
    {
        $validated = $request->validated();

        if (!empty($validated['image'])) {
            $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/laboratories');
            unset($validated['image']);
        }

        $laboratory->update($validated);

        return redirect()->to(route('admin.laboratory.edit', $laboratory))
            ->with('success', 'Laboratory successfully updated');
    }
}
