@extends('layouts.admin')

@section('title', 'Lesson edit')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <h2 class="nk-block-title fw-normal">Edit lesson</h2>
            <x-admin.breadcrumb :breadcrumbs="[
					['text' => 'Modules', 'link' => route('admin.module.index')],
					['text' => 'Module', 'link' => route('admin.module.show', $lesson->module)],
					['text' => 'Edit lesson']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">General Information</h5>
                </div>
                <form action="{{route('admin.lesson.update', $lesson)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        @include('admin.lesson._form_fields')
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

    @if($lesson->type == 'quiz')
        <div class="nk-block nk-block-lg">
            <div class="card">
                <div class="card-inner">
                    <livewire:admin.lessons.questions-list :lesson="$lesson"/>
                </div>
            </div>
        </div><!-- .nk-block -->
    @endif
@endsection

@push('scripts')
    <script src="{{asset('admin/assets/js/libs/dragula.js')}}"></script>
@endpush
@push('scripts')
    @include('admin.partials.quill-editor')
@endpush
