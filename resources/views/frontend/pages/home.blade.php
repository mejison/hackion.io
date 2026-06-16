@extends('layouts.default')

@section('header-tags')
    <meta name="description" content="">
    <meta name="keywords" content="">
@endsection

@section('content')
    <div class="flex flex-grow-1">
        <div class="home-section-wrapper">

            {{-- Background hero section --}}
            <svg class="hero-decor" aria-hidden="true">
                <defs>
                    <pattern id="hero-decor-square" width="200" height="200" x="50%" y="-1"
                             patternUnits="userSpaceOnUse">
                        <path d="M.5 200V.5H200" fill="none"/>
                    </pattern>
                </defs>
                <svg x="50%" y="-1" class="hero-decor__square hero-decor__square--1">
                    <path d="M200 0H401V201H200V0Z"/>
                </svg>
                <svg x="50%" y="-1" class="hero-decor__square hero-decor__square--2">
                    <path d="M1000 0H1201V201H1000V0Z"/>
                </svg>
                <svg x="50%" y="-1" class="hero-decor__square hero-decor__square--3">
                    <path d="M0 600H201V801H0V600Z"/>
                </svg>
                <svg x="50%" y="-1" class="hero-decor__square hero-decor__square--4">
                    <path d="M600 800H801V1001H600V800Z"/>
                </svg>
                <rect width="100%" height="100%" stroke-width="0" fill="url(#hero-decor-square)"/>
            </svg>

            {{-- Hero section (intro text and typing animation) --}}
            <div class="hero">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12 col-xl-10 col-xxl-8">
                            <div class="hero__inner">
                                <h1 class="hero__title">
                                    <span>Mejora tus habilidades en</span>
                                    <span id="hero-typing-text" class="text-highlight"></span>
                                </h1>
                                <div class="hero__description">
                                    Domina el arte de la ciberseguridad desde cero y convierte en un experto con
                                    nuestros cursos, laboratorios y lecciones prácticas
                                </div>
                                <div class="hero__footer">
                                    <a href="{{route('pricing')}}" class="btn btn-lg btn-accent">¡Suscríbete!</a>
                                    <a href="#faqs" class="btn btn-lg btn-outline-secondary scroll">Más información</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Content counters --}}
            <section class="section pt-5">
                <div class="container">
                    <div class="statistics row gy-5 pb-2 pb-lg-4 pb-xl-6">
                        <div class="col-md-4">
                            <div class="statistics__item">
                                <h4 class="statistics__title">
                                    <strong>{{$count['modules']}}</strong> módulos
                                </h4>
                                <div class="statistics__desc">disponibles para aprender</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="statistics__item">
                                <h4 class="statistics__title">
                                    <strong>{{$count['courses']}}</strong> cursos
                                </h4>
                                <div class="statistics__desc">disponibles para aprender</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="statistics__item">
                                <h4 class="statistics__title">
                                    <strong>{{$count['labs']}}</strong> laboratorios
                                </h4>
                                <div class="statistics__desc">disponibles para practicar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Categories section --}}
            <section class="section pt-5">
                <div class="container">
                    <div
                        class="d-flex flex-column align-items-md-center flex-md-row justify-content-between row-gap-3 mb-5">
                        <h2 class="mb-0">Categorias</h2>
                        <div>
                            <a href="{{ route('modules.index') }}" class="btn btn-outline-secondary">Ver todo</a>
                        </div>
                    </div>
                    <div class="row gy-4">
                        @foreach($categories as $i => $category)
                            <div class="col-md-6 col-xl-4">
                                <div class="cat-box">
                                    <div class="cat-box__icon bg-primary-300">
                                        <svg role="img" stroke="currentColor">
                                            <use xlink:href="/images/icons.svg#square-3-stack-3d-outline"></use>
                                        </svg>
                                    </div>
                                    <div class="cat-box__content">
                                        <h5 class="cat-box__title">{{$category->name}}</h5>
                                        <p class="cat-box__subtitle">{{$category->modules_count}} módulos
                                            disponibles</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Latests courses --}}
            @isset($latestCourses)
                <section class="section pt-5">
                    <div class="container">
                        <div
                            class="d-flex flex-column align-items-md-center flex-md-row justify-content-between row-gap-3 mb-5">
                            <h2 class="mb-0">{{ __('pages.home.latest_courses') }}</h2>
                            <div>
                                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                                    Ver todo
                                </a>
                            </div>
                        </div>
                        <div class="row gy-4">
                            @foreach($latestCourses as $course)
                                <div class="col-xl-6">
                                    <article class="card card--base course course--block">
                                        <div class="card-body">
                                            <div class="course__inner">
                                                <figure class="course__figure">
                                                    <img src="{{ $course->thumbPicture }}"
                                                         alt="{{ $course->category?->name }}"/>
                                                </figure>
                                                <div class="course__content">
                                                    <div class="course__body">
                                                        <div class="course__heading">
                                                            <div class="d-flex gap-2">
                                                                <span
                                                                    class="badge border border-1 m-0">{{ $course->category?->name }}</span>
                                                                <span
                                                                    class="badge border border-1 m-0">{{ $course->level?->name }}</span>
                                                            </div>
                                                            <h4 class="course__title">
                                                                <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                                                            </h4>
                                                        </div>
                                                        <div class="rating-static rating-static--md">
                                                            <x-frontend.partials.rating :rating="$course->rating"/>
                                                        </div>
                                                        <ul class="course__info list-unstyled">
                                                            <li class="course__info-item">
                                                                <svg role="img">
                                                                    <use
                                                                        xlink:href="/images/icons.svg#collection-outline"></use>
                                                                </svg>
                                                                <span
                                                                    class="course__info-item-label">{{$course->activeModules()->withCount('activeLessons')->count()}} {{__('pages.course.modules')}}</span>
                                                            </li>
                                                            <li class="course__info-item">
                                                                <svg role="img">
                                                                    <use
                                                                        xlink:href="/images/icons.svg#sparkles-outline"></use>
                                                                </svg>
                                                                <span
                                                                    class="course__info-item-label"> +{{$course->points}} {{__('pages.px')}}</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endisset

            {{-- Pricing section --}}
            <section class="section pt-5">
                <div class="container">
                    <div
                        class="d-flex flex-column align-items-md-center flex-md-row justify-content-between row-gap-3 mb-5">
                        <h2 class="mb-0">Planes y precios</h2>
                        <div>
                            <a href="{{ route('pricing') }}" class="btn btn-outline-secondary">Más info</a>
                        </div>
                    </div>
                    <livewire:frontend.account.billing.choose-plan/>
                </div>
            </section>

            {{-- FAQs section --}}
            <section class="section pt-5" id="faqs">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="d-flex flex-column align-items-center gap-3 gap-lg-4 mb-6">
                                <h2 class="mb-0">Preguntas frecuentes</h2>
                                <a href="{{route('faq')}}" class="btn btn-outline-secondary">Ver todas</a>
                            </div>

                            <div class="accordion" id="accordion-faq">
                                @foreach($faqs as $faq)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse-{{$faq->id}}"
                                                    aria-expanded="false" aria-controls="collapse-1">
                                                {{$faq->title}}
                                            </button>
                                        </h2>
                                        <div id="collapse-{{$faq->id}}" class="accordion-collapse collapse"
                                             data-bs-parent="#accordion-faq">
                                            <div class="accordion-body">
                                                {{$faq->description}}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
