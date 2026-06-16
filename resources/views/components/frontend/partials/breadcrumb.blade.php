<div class="page-title effect-duotone effect-duotone--accent page-title--{{$orientation}}">
    <div class="page-title__container container">
        <div class="page-title__inner">
            <h1 class="page-title__heading">{{$title}}</h1>
            <div class="page-title__breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">{{__('header.navbar.home')}}</a></li>
                        @foreach($breadcrumbs ?? [] as $breadcrumb)
                            @isset($breadcrumb['link'])
                                <li class="breadcrumb-item">
                                    <a href="{{$breadcrumb['link']}}">{{$breadcrumb['text']}}</a>
                                </li>
                            @else
                                <li class="breadcrumb-item active" aria-current="page">{{$breadcrumb['text']}}</li>
                            @endisset
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="effect-duotone__layer">
        <div class="effect-duotone__layer-inner"></div>
    </div>
    <div class="effect-duotone__overlay"></div>
    <div class="effect-duotone__dots"></div>
</div>
