@extends('layouts.default')

@section('content')
    @isset($category)
        <x-frontend.partials.breadcrumb :title="$category->name"
                                        :breadcrumbs="[['text' => __('pages.blog.title'), 'link' => route('blog.index')], ['text' => $category->name]]"
                                        :orientation="'horizontal'"/>
    @else
        <x-frontend.partials.breadcrumb :title="__('pages.blog.title')"
                                        :breadcrumbs="[['text' => __('pages.blog.title')]]"
                                        :orientation="'horizontal'"/>
    @endisset

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                @if($featuredPosts->count())
                    <!-- Featured Blog Posts -->
                    <div class="mb-8">
                        <h3 class="mb-5">Featured Posts</h3>
                        <!-- Slider main container -->
                        <div id="swiper-featured-posts" class="swiper swiper-featured-posts">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                @foreach($featuredPosts as $post)
                                    <div class="swiper-slide">
                                        <!-- Post Card with Background Image -->
                                        <div class="post-card-with-bg">
                                            <a href="{{route('blog.post-show', [$post->category->slug, $post->slug])}}"
                                               class="post-card-with-bg__link"></a>
                                            <img src="{{$post->thumbPicture}}" class="post-card-with-bg__img"
                                                 alt="{{$post->title}}"/>
                                            <div class="post-card-with-bg__inner">
                                                <div class="post-card-with-bg__meta">
                                                    <div class="post-card-with-bg__meta-item">
                                                        {{$post->created_at->format('M j, Y')}}
                                                    </div>
                                                    <div class="post-card-with-bg__meta-item">
                                                        {{$post->minutes_to_read}} min read
                                                    </div>
                                                </div>
                                                <h4 class="post-card-with-bg__title h3">{{$post->title}}</h4>
                                            </div>
                                            <div class="post-card-with-bg__badge-wrapper">
                                                @if($post->category)
                                                    <span class="badge badge--lg bg-primary m-0">
                                                        {{$post->category->name}}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="post-card-with-bg__overlay"></div>
                                        </div>
                                        <!-- Post Card with Background Image / End -->
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-featured-posts-pagination text-center"></div>
                        </div>
                    </div>
                    <!-- Featured Blog Posts / End -->
                @endif

                <livewire:frontend.blog-posts-list :category="$category??null"/>
            </div>
        </div>
    </div>
@endsection
