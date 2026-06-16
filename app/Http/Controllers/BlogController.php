<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;

class BlogController extends Controller
{
    public function index()
    {
        $featuredPosts = BlogPost::query()
            ->active()
            ->with('category')
            ->where('featured', true)
            ->get();

        return view('frontend.blog.index', compact('featuredPosts'));
    }

    public function showCategory($slug)
    {
        $featuredPosts = BlogPost::query()
            ->active()
            ->with('category')
            ->where('featured', true)
            ->get();

        $category = Category::findBySlugOrFail($slug);

        return view('frontend.blog.index', compact('featuredPosts', 'category'));
    }

    public function showPost($categorySlug, $postSlug)
    {
        $post = BlogPost::findByCategoryAndSlug($categorySlug, $postSlug);

        return view('frontend.blog.post', compact('post'));
    }
}
