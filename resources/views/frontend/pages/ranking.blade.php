@extends('layouts.default')

@section('content')
    <x-frontend.partials.breadcrumb :title="__('pages.ranking.title')"
                                    :breadcrumbs="[['text' => __('pages.ranking.title')]]"
                                    :orientation="'horizontal'"/>


    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">

                <div class="row mb-4 gy-4">
                    @foreach($records->slice(0, 3) as $index => $user)
                        <div class="col-lg-4">
                            <!-- User Card -->
                            <div class="user-card card card--base">
                                <div class="user-card__top card-body">
                                    <!-- User Info -->
                                    <div class="user-card__info user-info user-info--lg">
                                        <div class="user-info__avatar-wrapper">
                                            <div>
                                                @php( $height = 70 )
                                                @php( $width = 60 )
                                                @php( $border = 4 )
                                                @php( $margin = 10 )

                                                <div class="user-avatar big no-outline"
                                                     style="width: {{$width}}px; height: {{$height}}px">
                                                    <div class="user-avatar-content"
                                                         style="left: {{ $margin / 1.4 }}px; top: {{ $margin / 1.4 }}px;">
                                                        <div class="user-hexagon-image-big"
                                                             data-width="{{ $width - $border - $margin }}"
                                                             data-height="{{ $height - $border - $margin }}"
                                                             data-src="{{$user->smallAvatar}}"></div>
                                                    </div>

                                                    <div class="user-avatar-progress">
                                                        @php($hexagonId = uniqid($user->id))
                                                        <div data-height="{{ $height }}" data-width="{{ $width }}"
                                                             data-radius="3" data-border="{{ $border }}"
                                                             class="user-hexagon-progress-big user-hexagon-{{$hexagonId}}"
                                                             data-progress="{{$user->pointsToNextLevelProgress / 100}}"
                                                             data-hexagon=".user-hexagon-{{$hexagonId}}">
                                                        </div>
                                                    </div>

                                                    <div class="user-avatar-progress-border">
                                                        <div class="user-hexagon-border-big"
                                                             style="width: {{$width}}px; height: {{$height}}px"></div>
                                                    </div>

                                                    <div class="user-avatar-badge big"
                                                         data-height-bedge="28"
                                                         data-width-bedge="24"
                                                         style="top: {{ $height / 1.7 }}px; left: {{ $width / 1.7}}px">
                                                        <div class="user-avatar-badge-content">
                                                            <div class="user-hexagon-badge-dark big"></div>
                                                        </div>

                                                        <p class="user-avatar-badge-text">{{$user->level}}</p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="user-info__content">
                                            <div class="user-info__username">{{$user->username}}</div>
                                        </div>
                                        <div class="user-info__pos">
                                            #{{ $index + 1}}
                                        </div>
                                    </div>
                                    <!-- User Info / End -->

                                </div>
                                <div class="user-card__body card-body">
                                    <ul class="user-card__meta row g-3">
                                        <li class="user-card__meta-item col-6 col-sm-3 col-lg-6 col-xl-3">
                                            <div
                                                class="user-card__meta-item-label">{{__('pages.ranking.courses')}}</div>
                                            <div
                                                class="user-card__meta-item-value">{{$user->solved_courses_count}}</div>
                                        </li>
                                        <li class="user-card__meta-item col-6 col-sm-3 col-lg-6 col-xl-3">
                                            <div
                                                class="user-card__meta-item-label">{{__('pages.ranking.modules')}}</div>
                                            <div
                                                class="user-card__meta-item-value">{{$user->solved_modules_count}}</div>
                                        </li>
                                        <li class="user-card__meta-item col-6 col-sm-3 col-lg-6 col-xl-3">
                                            <div class="user-card__meta-item-label">{{__('pages.ranking.labs')}}</div>
                                            <div
                                                class="user-card__meta-item-value">{{$user->solved_laboratories_count}}</div>
                                        </li>
                                        <li class="user-card__meta-item col-6 col-sm-3 col-lg-6 col-xl-3">
                                            <div class="user-card__meta-item-label">{{__('pages.ranking.points')}}</div>
                                            <div class="user-card__meta-item-value">{{$user->points}}</div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- User Card / End -->
                        </div>
                    @endforeach
                </div>

                <div class="card card--base mb-5">
                    <div class="card-body">
                        <div class="card-body__inner">
                            <div class="table-responsive">
                                <table class="table table-striped mb-0 align-middle table-ranking">
                                    <thead>
                                    <tr>
                                        <th scope="col">{{__('pages.ranking.position')}}</th>
                                        <th scope="col">{{__('pages.ranking.user')}}</th>
                                        <th scope="col" class="text-center">{{__('pages.ranking.courses')}}</th>
                                        <th scope="col" class="text-center">{{__('pages.ranking.modules')}}</th>
                                        <th scope="col" class="text-center">{{__('pages.ranking.laboratories')}}</th>
                                        <th scope="col"
                                            class="text-center text-nowrap">{{__('pages.ranking.points')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($records->slice(3) as $user)
                                        <tr>
                                            <th class="table-ranking__pos">
                                                <strong>{{ $loop->index + 4 }}.</strong>
                                            </th>
                                            <td class="table-ranking__user">
                                                <div class="user-info">
                                                    <div class="user-info__avatar-wrapper">
                                                        <x-frontend.partials.user-avatar :user="$user"/>
                                                    </div>
                                                    <div class="user-info__content">
                                                        <div class="user-info__username">{{$user->username}}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <strong class="text-highlight">
                                                    {{$user->solved_courses_count}}
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <strong class="text-highlight">
                                                    {{$user->solved_modules_count}}
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <strong
                                                    class="text-highlight">{{ $user->solved_laboratories_count }}</strong>
                                            </td>
                                            <td class="text-center table-ranking__total">
                                                <strong class="text-highlight">
                                                    {{$user->points}}
                                                </strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                @if($authUserRanking)
                    <div class="card card--base">
                        <div class="card-body">
                            <div class="card-body__inner">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0 align-middle table-ranking">
                                        <thead>
                                        <tr>
                                            <th scope="col">{{__('pages.ranking.position')}}</th>
                                            <th scope="col">{{__('pages.ranking.user')}}</th>
                                            <th scope="col" class="text-center">{{__('pages.ranking.courses')}}</th>
                                            <th scope="col" class="text-center">{{__('pages.ranking.modules')}}</th>
                                            <th scope="col"
                                                class="text-center">{{__('pages.ranking.laboratories')}}</th>
                                            <th scope="col"
                                                class="text-center text-nowrap">{{__('pages.ranking.points')}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <th class="table-ranking__pos">
                                                <strong>{{$authUserRanking->position}}.</strong>
                                            </th>
                                            <td class="table-ranking__user">
                                                <div class="user-info">
                                                    <x-frontend.partials.user-avatar :user="auth()->user()"/>
                                                    <div class="user-info__content">
                                                        <div class="user-info__username">
                                                            {{auth()->user()->username}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <strong class="text-highlight">
                                                    {{$authUserRanking->solved_courses_count}}
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <strong class="text-highlight">
                                                    {{$authUserRanking->solved_courses_count}}
                                                </strong>
                                            </td>
                                            <td class="text-center">
                                                <strong class="text-highlight">
                                                    {{0}}
                                                </strong>
                                            </td>
                                            <td class="text-center table-ranking__total">
                                                <strong class="text-highlight">
                                                    {{$authUserRanking->points}}
                                                </strong>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
