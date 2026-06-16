<!-- Blog Posts -->
<div>
    <!-- Posts Heading -->
    <div id="latestPosts"
         class="posts-heading d-flex flex-column align-items-md-center flex-md-row justify-content-between row-gap-3 mb-5">
        <h3 class="mb-0">Latest Posts</h3>
        <!-- Posts Filter -->
        <div class="posts-filter">
            <div class="list-unstyled m-0 d-grid d-md-flex flex-wrap gap-1">
                <a href="#" wire:click.prevent="setCategory(null)"
                   class="btn {{ ! $category ? 'btn-secondary' : '' }}">All</a>
                @foreach($categories as $categoryItem)
                    <a href="#" wire:click.prevent="setCategory({{$categoryItem}})"
                       class="btn btn-link {{ $categoryItem->id === $category?->id ? 'btn-secondary' : ''  }}">{{$categoryItem->name}}</a>
                @endforeach
            </div>
        </div>
        <!-- Posts Filter / End -->
    </div>
    <!-- Posts Headings / End -->

    <!-- Posts -->
    <div class="posts row row-gap-4 mb-6">
        @foreach($posts as $post)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card card--post h-100">
                    <a href="{{route('blog.post-show', [$post->category->slug, $post->slug])}}"
                       class="d-block position-relative">
                        <figure class="overflow-hidden position-relative mb-0">
                            <img src="{{$post->thumbPicture}}" class="card-img-top" alt="{{$post->title}}">
                        </figure>
                        <div class="card-img-badge">
                            <span class="badge bg-primary m-0">{{$post->category?->name}}</span>
                        </div>
                    </a>

                    <div class="card-body">
                        <div class="post-meta">
                            <div class="post-meta__item">{{$post->created_at->format('M j, Y')}}</div>
                            <div class="post-meta__item">{{$post->minutes_to_read}} min read</div>
                        </div>
                        <h4 class="card-title">{{$post->title}}</h4>
                        <div class="card-text text-sm">{{$post->short_description}}</div>
                    </div>
                    <div class="card-footer">
                        <a href="{{route('blog.post-show', [$post->category->slug, $post->slug])}}"
                           class="btn btn-outline-secondary mb-0">Read More</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- Posts / End -->
    {{ $posts->links('vendor.livewire.bootstrap', ['scrollTo' => '#latestPosts']) }}
</div>
<!-- Blog Posts / End -->
