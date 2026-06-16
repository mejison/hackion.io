@extends('layouts.admin')

@section('title', 'Create module')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <div class="nk-block-head-sub">
                <a class="back-to" href="{{route('admin.module.index')}}">
                    <em class="icon ni ni-arrow-left"></em><span>Modules</span>
                </a>
            </div>
            <h2 class="nk-block-title fw-normal">Create module</h2>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Modules', 'link' => route('admin.module.index')], ['text' => 'Create module']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">General Information</h5>
                </div>
                <form action="{{route('admin.module.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        @include('admin.module._form_fields')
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
@endsection
@push('scripts')
    @include('admin.partials.quill-editor')
@endpush
