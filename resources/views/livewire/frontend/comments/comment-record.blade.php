<div class="comment">
    <div class="comment-inner">
        <figure class="comment__figure">
            <x-frontend.partials.user-avatar :user="$comment->commentator"/>
        </figure>
        <div class="comment__content">
            <div class="comment__header">
                <div>
                    <span class="comment__author">{{$comment->commentator->name}}</span>
                </div>
                <div class="comment__date">{{$comment->created_at->format('M j, Y')}}</div>
            </div>
            <div class="comment__body">
                {{$comment->comment}}
            </div>
            <div class="comment__footer">
                @auth
                    <a href="#" wire:click.prevent="showReplyForm" class="btn btn-sm btn-outline-secondary">
                        {{__('pages.comments.reply')}}
                    </a>
                @endauth
            </div>
        </div>
    </div>
    @if($showReply)
        <livewire:frontend.comments.create-comment-reply :parent="$comment"/>
    @endif

    @if($comment->comments->count())
        <div class="child-comments">
            @foreach($comment->comments as $childComment)
                <livewire:frontend.comments.comment-record :key="uniqid('child_comment')" :comment="$childComment">
            @endforeach
        </div>
    @endif
</div>
