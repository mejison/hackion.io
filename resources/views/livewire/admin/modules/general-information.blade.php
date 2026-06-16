<div class="nk-block">
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Details</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Name</span>
                <span class="data-value">{{$module->title}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Slug</span>
                <span class="data-value">{{$module->slug}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Status</span>
                <span class="data-value">
										@if($module->active)
                        <span class="badge badge-dim bg-success">Active</span>
                    @else
                        <span class="badge badge-dim bg-danger">Inactive</span>
                    @endif
									</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Course</span>
                <span class="data-value">
					@if($module->course)
                        <a href="{{route('admin.course.edit', $module->course)}}">{{$module->course->title}}</a>
                        @else
                            &mdash;
                    @endif
				</span>
            </div>
        </div><!-- data-item -->
        @if($module->category)
            <div class="data-item">
                <div class="data-col">
                    <span class="data-label">Category</span>
                    <span class="data-value"><a href="{{route('admin.category.index')}}">{{$module->category->name}}</a></span>
                </div>
            </div><!-- data-item -->
        @endif
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Difficulty</span>
                <span class="data-value"><a href="{{route('admin.level.index')}}">{{$module->level->name}}</a></span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Duration</span>
                <span class="data-value">{{$module->duration_minutes}} minutes</span>
            </div>
        </div><!-- data-item -->
    </div><!-- data-list -->
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Short description</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                {!! $module->short_description !!}
            </div>
        </div><!-- data-item -->
    </div>
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Full description</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                {!! $module->full_description !!}
            </div>
        </div><!-- data-item -->
    </div>
</div><!-- .nk-block -->
