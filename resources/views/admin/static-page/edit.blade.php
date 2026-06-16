@extends('layouts.admin')

@section('title', 'Static page edit')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <div class="nk-block-head-sub"><a class="back-to" href="{{route('admin.static-page.index')}}"><em
                        class="icon ni ni-arrow-left"></em><span>Static pages</span></a></div>
            <h2 class="nk-block-title fw-normal">Edit static page</h2>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Users', 'link' => route('admin.user.index')], ['text' => 'Edit user']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">General Information</h5>
                </div>
                <form action="{{route('admin.static-page.update', $staticPage)}}" method="post"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        @include('admin.static-page._form_fields')
                        <div class="col-12">
                            Last Update: {{ $staticPage->updated_at?->format('d F Y') }}
                        </div>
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
