@extends('layouts.admin')

@section('title', $module->title)

@section('content')
    <livewire:admin.modules.module-details :module="$module"/>
@endsection
@push('scripts')
    <script src="{{asset('admin/assets/js/libs/dragula.js')}}"></script>
@endpush
