<div class="nk-block">
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Details</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Name</span>
                <span class="data-value">{{$course->title}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Slug</span>
                <span class="data-value">{{$course->slug}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Status</span>
                <span class="data-value">
										@if($course->active)
                        <span class="badge badge-dim bg-success">Active</span>
                    @else
                        <span class="badge badge-dim bg-danger">Inactive</span>
                    @endif
									</span>
            </div>
        </div><!-- data-item -->
        @if($course->category)
            <div class="data-item">
                <div class="data-col">
                    <span class="data-label">Category</span>
                    <span class="data-value"><a href="{{route('admin.category.index')}}">{{$course->category->name}}</a></span>
                </div>
            </div><!-- data-item -->
        @endif
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Difficulty</span>
                <span class="data-value"><a href="{{route('admin.level.index')}}">{{$course->level->name}}</a></span>
            </div>
        </div><!-- data-item -->
    </div><!-- data-list -->
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Short description</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                {!! $course->short_description !!}
            </div>
        </div><!-- data-item -->
    </div>
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Full description</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                {!! $course->full_description !!}
            </div>
        </div><!-- data-item -->
    </div>
</div><!-- .nk-block -->
