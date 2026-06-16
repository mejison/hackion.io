@extends('layouts.admin')

@section('title', $course->title)

@section('content')
    <livewire:admin.courses.course-details :course="$course"/>
@endsection
@push('scripts')
    <script src="{{asset('admin/assets/js/libs/dragula.js')}}"></script>
@endpush
