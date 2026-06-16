<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LaboratoryInstanceUpdateRequest;
use App\Models\Laboratory;
use App\Models\LaboratoryInstance;
use App\Models\User;

class InstancesController extends Controller
{
    public function index()
    {
        return view('admin.instance.index');
    }

    public function edit($id)
    {
        $instance = LaboratoryInstance::withTrashed()->find($id);
        $laboratories = Laboratory::get();
        $users = User::query()
            ->withTrashed()
            ->withoutRole('admin')
            ->get();

        return view('admin.instance.edit', compact(
            'instance',
            'users',
            'laboratories',
        ));
    }

    public function update(LaboratoryInstanceUpdateRequest $request, $id)
    {
        $instance = LaboratoryInstance::withTrashed()->find($id);
        $validated = $request->validated();

        $instance->update($validated);

        return redirect()->to(route('admin.instance.index'))
            ->with('success', 'Instance updated successfully');
    }

    public function show($id)
    {
        return redirect()->to(route('admin.instance.edit', $id))
            ->with('success', 'Instance successfully created');
    }
}
