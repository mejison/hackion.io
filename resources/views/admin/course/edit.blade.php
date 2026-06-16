@extends('layouts.admin')

@section('title', 'Edit Course')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <h2 class="nk-block-title fw-normal">Edit course</h2>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Courses', 'link' => route('admin.course.index')], ['text' => 'Edit course']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">General Information</h5>
                </div>
                <form action="{{route('admin.course.update', $course)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        @include('admin.course._form_fields')
                        <div class="col-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn-lg btn-primary">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">Features</h5>
                </div>
                @include('admin.course._features_form')
            </div>
        </div>
    </div><!-- .nk-block -->
@endsection
@push('scripts')
    @include('admin.partials.quill-editor')
@endpush
