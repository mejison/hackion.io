<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostStoreRequest;
use App\Http\Requests\Admin\BlogPostUpdateRequest;
use App\Models\BlogPost;
use App\Models\Category;

class BlogPostController extends Controller
{
    public function index()
    {
        return view('admin.blog-post.index');
    }

    public function create()
    {
        $post = new BlogPost;
        $categories = Category::forBlog()->select('id', 'name')->get();

        return view('admin.blog-post.create', compact(
            'post',
            'categories',
        ));
    }

    public function store(BlogPostStoreRequest $request)
    {
        $validated = $request->validated();

        $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/blog-posts');
        unset($validated['image']);

        $post = BlogPost::create($validated);

        return redirect()->to(route('admin.blog.post.edit', $post))
            ->with('success', 'Blog post successfully created');
    }

    public function show(BlogPost $post)
    {
        return redirect()->to(route('admin.blog.post.edit', $post))
            ->with('success', 'BlogPost successfully created');
    }

    public function edit(BlogPost $post)
    {
        $categories = Category::forBlog()->select('id', 'name')->get();

        return view('admin.blog-post.edit', compact(
            'post',
            'categories',
        ));
    }

    public function update(BlogPostUpdateRequest $request, BlogPost $post)
    {
        $validated = $request->validated();

        if (!empty($validated['image'])) {
            $validated['picture'] = '/storage/app/'.$request->file('image')->store('public/blog-posts');
            unset($validated['image']);
        }

        $post->update($validated);

        return redirect()->to(route('admin.blog.post.index'))
            ->with('success', 'Blog post updated successfully');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();

        return redirect()->route('admin.blog.post.index')
            ->with('success', 'Blog post deleted successfully');
    }
}
