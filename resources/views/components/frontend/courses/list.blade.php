<div>
    <div class="d-flex flex-column gap-4 mb-6">
        @foreach($courses as $course)
            {{-- Course --}}
            <x-frontend.courses.list-item :course="$course" :completedCourses="$completedCourses"/>
            {{-- Course / End --}}
        @endforeach
    </div>

    {{ $courses->links('vendor.livewire.bootstrap') }}
</div>
