<div class="rating-static__stars">
    @for($i = 1; $i <= 5; $i++)
        <svg role="img" class="star">
            @if($i <= floor($rating))
                <use xlink:href="/images/icons.svg#star"></use>
            @elseif($i == floor($rating) + 1)
                @php($decimal_part = round($rating - floor($rating), 1))
                @if ($decimal_part <= 0.3)
                    <use xlink:href="/images/icons.svg#star-empty"></use>
                @elseif($decimal_part >= 0.4 && $decimal_part <= 0.7)
                    <use xlink:href="/images/icons.svg#star-half"></use>
                @else
                    <use xlink:href="/images/icons.svg#star"></use>
                @endif
            @else
                <use xlink:href="/images/icons.svg#star-empty"></use>
            @endif
        </svg>
    @endfor
</div>
<div class="rating-static__info">
	<span class="rating-static__value">
		@if(!isset($hideRatingValue))
            {{number_format($rating, 1)}}
        @endif
	</span>
    @if(!empty($votes))
        <span class="rating-static__desc">({{__('pages.reviews.reviews_count', compact('votes'))}})</span>
    @endif
</div>
