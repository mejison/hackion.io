<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('title', $laboratory->title)}}" name="title" required
                   id="title">
            @error('title')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
@if(!empty($laboratory->slug))
    <div class="col-lg-6">
        <div class="form-group">
            <label class="form-label" for="title">Slug</label>
            <div class="form-control-wrap">
                <input type="text" class="form-control" name="slug" value="{{old('slug', $laboratory->slug)}}"/>
                @error('slug')
                <span class="invalid">{{$message}}</span>
                @enderror
            </div>
        </div>
    </div>
@endif
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="active">Status</label>
        <div class="form-control-wrap">
            <select name="active" class="form-select" id="active">
                <option value="1">Active</option>
                <option value="0" {{old('active', $laboratory->active) != 1?'selected' :''}}>Inactive</option>
            </select>
            @error('active')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="os">OS</label>
        <div class="form-control-wrap">
            <input type="text" name="os" class="form-control" value="{{old('os', $laboratory->os)}}" required id="os">
            @error('os')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="challenge_id">Challenge ID</label>
        <div class="form-control-wrap">
            <input type="text" name="challenge_id" class="form-control"
                   value="{{old('challenge_id', $laboratory->challenge_id)}}" required id="challenge_id">
            @error('challenge_id')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Points</label>
        <div class="form-control-wrap">
            <input type="number" name="points" class="form-control" value="{{old('points', $laboratory->points)}}"
                   required id="points">
            @error('points')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="category_id">Category</label>
        <div class="form-control-wrap">
            <select name="category_id" class="form-select" id="category_id">
                @foreach($categories as $category)
                    <option value="{{$category->id}}"
                        {{old('category_id', $laboratory->category_id) == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
                @endforeach
            </select>
            @error('category_id')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="difficulty">Difficulty</label>
        <div class="form-control-wrap">
            <select name="difficulty" class="form-select" id="difficulty">
                @foreach($levels as $level)
                    <option value="{{$level}}"
                        {{old('difficulty', $laboratory->difficulty) == $level ? 'selected' : ''}}>{{$level}}</option>
                @endforeach
            </select>
            @error('level_id')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <div class="form-group">
            <label class="form-label">Image</label>
            <div class="form-control-wrap">
                <div class="form-file">
                    <input type="file" name="image" class="form-file-input" id="customFile">
                    <label class="form-file-label" for="customFile">Choose file</label>
                </div>
                @error('image')
                <span style="color: #e85347;font-size: 11px;font-style: italic;" class="invalid">{{$message}}</span>
                @enderror
            </div>
            @isset($laboratory->picture)
                <img src="{{$laboratory->thumbPicture}}" alt="">
            @endisset
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Short Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="short_description">{!! $laboratory->short_description !!}</div>
        <textarea style="display: none" name="short_description"
                  id="short_description">{!! $laboratory->short_description !!}</textarea>
        @error('short_description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Full Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="full_description">{!! $laboratory->full_description !!}</div>
        <textarea style="display: none" name="full_description"
                  id="full_description">{!! $laboratory->full_description !!}</textarea>
        @error('full_description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
