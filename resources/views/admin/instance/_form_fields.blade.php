<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="stack_name">Stack Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{ old('stack_name', $instance->stack_name) }}"
                   name="stack_name" required id="stack_name">
            @error('stack_name')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="ip_address">Ip Address</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{ old('ip_address', $instance->ip_address) }}"
                   name="ip_address" required id="ip_address">
            @error('ip_address')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="user_id">User</label>
        <div class="form-control-wrap">
            <select name="user_id" required id="user_id" value="{{ old('user_id', $instance->user_id) }}"
                    class="form-control">
                @foreach($users as $user)
                    <option
                        value="{{ $user->id }}" {{ $user->id == $instance->user_id ? 'selected' : '' }}>{{ $user->username }}
                        ( {{ $user->first_name }} {{  $user->last_name }} )
                    </option>
                @endforeach
            </select>
            @error('user_id')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="laboratory_id">Laboratory</label>
        <div class="form-control-wrap">
            <select name="laboratory_id" required id="laboratory_id"
                    value="{{ old('laboratory_id', $instance->laboratory_id) }}" class="form-control">
                @foreach($laboratories as $laboratory)
                    <option
                        value="{{ $laboratory->id }}" {{ $laboratory->id == $instance->laboratory_id ? 'selected' : '' }}>{{ $laboratory->title }}</option>
                @endforeach
            </select>
            @error('laboratory_id')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
