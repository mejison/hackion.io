@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="$post->title"
                                    :breadcrumbs="[['text' => __('pages.blog.title'), 'link' => route('blog.index')],
                                          ['text' => $post->title]]"
                                    :orientation="'vertical'"/>

    <div class="flex flex-grow-1">

        <div class="content-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-6">
                        <div class="prose">
                            <div class="img-center-2/3 mb-6">
                                <img src="{{$post->bigPicture}}" alt="">
                            </div>
                            {!! $post->full_description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
