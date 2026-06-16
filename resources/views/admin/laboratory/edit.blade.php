@extends('layouts.admin')

@section('title', 'Edit Laboratory')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <div class="nk-block-head-sub">
                <a class="back-to" href="{{route('admin.laboratory.index')}}">
                    <em class="icon ni ni-arrow-left"></em><span>Laboratories</span>
                </a>
            </div>
            <h2 class="nk-block-title fw-normal">Edit laboratory</h2>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Laboratories', 'link' => route('admin.laboratory.index')], ['text' => 'Edit laboratory']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">General Information</h5>
                </div>
                <form action="{{route('admin.laboratory.update', $laboratory)}}" method="post"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        @include('admin.laboratory._form_fields')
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
                    <h5 class="card-title">Tasks</h5>
                </div>
                @include('admin.laboratory._tasks')
            </div>
        </div>
    </div><!-- .nk-block -->
@endsection
@push('scripts')
    @include('admin.partials.quill-editor')
@endpush
