<div class="mb-6">
    <div class="card card--base mb-4">
        <div class="card-header">
            <h6 class="card-header__heading flex-grow-1">{{__('pages.favorites.courses_you_like')}}</h6>
            <a href="{{route('courses.index')}}"
               class="btn btn-outline-secondary mb-0">{{__('pages.favorites.view_all_courses')}}</a>
        </div>
    </div>
    {{-- Courses List --}}
    <div class="d-flex flex-column gap-4 mb-6">
        @forelse($courses as $course)
            <x-frontend.courses.list-item :course="$course" :completedCourses="$completedCourses"/>
        @empty
            <p>{{__('pages.favorites.no_content')}}</p>
        @endforelse
    </div>
    {{-- Courses List / End --}}
</div>
