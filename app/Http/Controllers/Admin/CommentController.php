<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CommentUpdateRequest;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        return view('admin.comment.index');
    }

    public function edit($id)
    {
        $comment = Comment::find($id);

        return view('admin.comment.edit', compact(
            'comment',
        ));
    }

    public function update(CommentUpdateRequest $request, $id)
    {
        $validated = $request->validated();

        $comment = Comment::findOrFail($id);
        $comment->update($validated);

        return redirect()->to(route('admin.comment.index'))
            ->with('success', 'Comment updated successfully');
    }

    public function show($id)
    {
        return redirect()->to(route('admin.comment.edit', $id))
            ->with('success', 'Comment successfully created');
    }
}
