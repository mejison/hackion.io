@extends('layouts.admin')

@section('title', 'FAQs')

@section('content')
    <livewire:admin.faqs-list/>
@endsection
@push('scripts')
    <script src="{{asset('admin/assets/js/libs/dragula.js')}}"></script>
@endpush
