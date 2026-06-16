<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('title', $course->title)}}" name="title" required
                   id="title">
            @error('title')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
@isset($course->slug)
    <div class="col-lg-6">
        <div class="form-control-wrap">
            <input type="text" class="form-control" name="slug" value="{{old('slug', $course->slug)}}"/>
            @error('slug')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
@endisset
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Points</label>
        <div class="form-control-wrap">
            <input type="number" name="points" class="form-control" value="{{old('points', $course->points)}}" required
                   id="points">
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
                        {{old('category_id', $course->category_id) == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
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
        <label class="form-label" for="level_id">Difficulty</label>
        <div class="form-control-wrap">
            <select name="level_id" class="form-select" id="level_id">
                @foreach($levels as $level)
                    <option value="{{$level->id}}"
                        {{old('level_id', $course->level_id) == $level->id ? 'selected' : ''}}>{{$level->name}}</option>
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
            @isset($course->picture)
                <img src="{{$course->thumbPicture}}" alt="">
            @endisset
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="active">Status</label>
        <div class="form-control-wrap">
            <select name="active" class="form-select" id="active">
                <option value="1">Active</option>
                <option value="0" {{old('active', $course->active) != 1?'selected' :''}}>Inactive</option>
            </select>
            @error('active')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
@isset($course->id)
    <div class="col-lg-6">
        <div class="form-group">
        </div>
    </div>
@endisset
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Short Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="short_description">{!! $course->short_description !!}</div>
        <textarea style="display: none" name="short_description"
                  id="short_description">{!! $course->short_description !!}</textarea>
        @error('short_description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Full Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="full_description">{!! $course->full_description !!}</div>
        <textarea style="display: none" name="full_description"
                  id="full_description">{!! $course->full_description !!}</textarea>
        @error('full_description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
