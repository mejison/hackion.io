<div class="card card--base mt-5">
    <div class="card-header">
        <h6 class="card-header__heading">{{$commentsCount}} {{__('pages.comments.title')}}</h6>
    </div>
    <div class="card-body">
        <div class="comments">
            @forelse($comments as $comment)
                <livewire:frontend.comments.comment-record :key="uniqid('comment')" :comment="$comment"/>
            @empty
                <p class="my-4">{{__('pages.comments.no_comments')}}</p>
            @endforelse
        </div>
    </div>
    @if($commentsCount > $comments->count())
        <div class="card-footer py-4 text-center">
            <a href="#" wire:click.prevent="seeMore"
               class="btn btn-primary">{{__('pages.comments.see_more_comments')}}</a>
        </div>
    @endif
</div>

@script
<script>
    $wire.on('rendered', () => {
        setTimeout(initHexagon)
    });
</script>
@endscript
