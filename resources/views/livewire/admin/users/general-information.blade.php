<div class="nk-block">
    <div class="nk-data data-list">
        <div class="data-head">
            <h6 class="overline-title">Details</h6>
        </div>
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Name</span>
                <span class="data-value">{{$user->username}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">First Name</span>
                <span class="data-value">{{$user->first_name}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Last Name</span>
                <span class="data-value">{{$user->last_name}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Email</span>
                <span class="data-value">{{$user->email}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Status</span>
                <span class="data-value">
					@if( ! $user->deleted_at)
                        <span class="badge badge-dim bg-success">Active</span>
                    @else
                        <span class="badge badge-dim bg-danger">Inactive</span>
                    @endif
				</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Points</span>
                <span class="data-value">{{$user->points}}</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Subscribed</span>
                <span class="data-value">
					@if($user->subscribed())
                        <span class="badge badge-dim bg-success">Yes</span>
                    @else
                        <span class="badge badge-dim bg-danger">No</span>
                    @endif
				</span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Solved Courses </span>
                <span class="data-value"><a
                        href="{{ route('admin.course.index') }}">{{ $user->solved_courses_count }}</a></span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Solved Modules </span>
                <span class="data-value"><a
                        href="{{ route('admin.module.index') }}">{{ $user->solved_modules_count }}</a></span>
            </div>
        </div><!-- data-item -->
        <div class="data-item">
            <div class="data-col">
                <span class="data-label">Solved Laboratories </span>
                <span class="data-value"><a
                        href="{{ route('admin.laboratory.index') }}">{{ $user->solved_laboratories_count }}</a></span>
            </div>
        </div><!-- data-item -->
    </div><!-- data-list -->
</div><!-- .nk-block -->
