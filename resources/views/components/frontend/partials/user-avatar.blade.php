<div class="user-avatar small no-outline">
    <div class="user-avatar-content">
        <div class="user-hexagon-image" data-src="{{$user->smallAvatar}}"></div>
    </div>

    <div class="user-avatar-progress">
        @php($hexagonId = uniqid($user->id))
        <div class="user-hexagon-progress user-hexagon-{{$hexagonId}}"
             data-progress="{{$user->pointsToNextLevelProgress/100}}"
             data-hexagon=".user-hexagon-{{$hexagonId}}">
        </div>
    </div>

    <div class="user-avatar-progress-border">
        <div class="user-hexagon-border"></div>
    </div>

    <div class="user-avatar-badge">
        <div class="user-avatar-badge-content">
            <div class="user-hexagon-badge-dark"></div>
        </div>

        <p class="user-avatar-badge-text">{{$user->level}}</p>
    </div>
</div>
