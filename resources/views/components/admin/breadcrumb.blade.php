<nav>
    <ul class="breadcrumb breadcrumb-arrow">
        @foreach($breadcrumbs ?? [] as $breadcrumb)
            @if(!empty($breadcrumb['link']))
                <li class="breadcrumb-item">
                    <a href="{{$breadcrumb['link']}}">{{$breadcrumb['text']}}</a>
                </li>
            @else
                <li class="breadcrumb-item active">{{$breadcrumb['text']}}</li>
            @endif
        @endforeach

    </ul>
</nav>
