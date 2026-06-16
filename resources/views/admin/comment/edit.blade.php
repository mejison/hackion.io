@extends('layouts.admin')

@section('title', 'Edit Comment')

@section('content')
    <div class="nk-block-head nk-block-head-lg wide-sm">
        <div class="nk-block-head-content">
            <div class="nk-block-head-sub">
                <a class="back-to" href="{{route('admin.comment.index')}}">
                    <em class="icon ni ni-arrow-left"></em><span>Comments</span>
                </a>
            </div>
            <h2 class="nk-block-title fw-normal">Edit comment</h2>
            <x-admin.breadcrumb
                :breadcrumbs="[['text' => 'Comments', 'link' => route('admin.comment.index')], ['text' => 'Edit comment']]"/>
        </div>
    </div><!-- .nk-block -->

    <div class="nk-block nk-block-lg">
        <div class="card">
            <div class="card-inner">
                <div class="card-head">
                    <h5 class="card-title">General Information</h5>
                </div>
                <form action="{{route('admin.comment.update', $comment)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        @include('admin.comment._form_fields')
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
