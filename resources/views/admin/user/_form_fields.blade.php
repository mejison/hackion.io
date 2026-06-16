<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="first_name">First Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('first_name', $user->first_name)}}" name="first_name"
                   required id="first_name">
            @error('first_name')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="last_name">Last Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('last_name', $user->last_name)}}" name="last_name"
                   required id="last_name">
            @error('last_name')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('username', $user->username)}}" name="username"
                   required id="username">
            @error('username')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('email', $user->email)}}" name="email" required
                   id="email">
            @error('email')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="points">Points</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('points', $user->points)}}" name="points" required
                   id="points">
            @error('points')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="points">Subscription</label>
        <div class="form-control-wrap mb-2">
            <livewire:admin.users.subscription :user="$user"/>
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <div class="form-group">
            <label class="form-label">Photo</label>
            <div class="form-control-wrap mb-2">
                <div class="form-file">
                    <input type="file" name="photo" class="form-file-input" id="customFile">
                    <label class="form-file-label" for="customFile">Choose file</label>
                </div>
                @error('photo')
                <span style="color: #e85347;font-size: 11px;font-style: italic;" class="invalid">{{$message}}</span>
                @enderror
            </div>
            @if(!empty($user->smallAvatar))
                <div class="w-50 h-50">
                    <img class="img-thumbnail" src="{{$user->smallAvatar}}" alt=""/>
                </div>
            @endif
        </div>
    </div>
</div>
