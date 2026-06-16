<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.user.index');
    }

    public function show($id)
    {
        $user = User::withTrashed()->find($id);

        return view('admin.user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::withTrashed()->find($id);

        return view('admin.user.edit', compact(
            'user',
        ));
    }

    public function update(UserUpdateRequest $request)
    {
        $user = User::withTrashed()
            ->where('email', $request->email)
            ->first();

        $validated = $request->validated();

        if (!empty($validated['photo'])) {
            $validated['photo'] = $request->file('photo')->store(path: 'public/photos');
            $validated['profile_img_type'] = 'uploaded';
        }

        $user->update($validated);

        return redirect()->to(route('admin.user.index'))
            ->with('success', 'User updated successfully');
    }
}
