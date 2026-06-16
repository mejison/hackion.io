<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('title', $module->title)}}" name="title" required
                   id="title">
            @error('title')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
@if(!empty($module->slug))
    <div class="col-lg-6">
        <div class="form-group">
            <label class="form-label" for="title">Slug</label>
            <div class="form-control-wrap">
                <input type="text" class="form-control" name="slug" value="{{old('slug', $module->slug)}}"/>
                @error('slug')
                <span class="invalid">{{$message}}</span>
                @enderror
            </div>
        </div>
    </div>
@endif
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="duration_minutes">Duration in minutes</label>
        <div class="form-control-wrap">
            <input type="number" name="duration_minutes" class="form-control"
                   value="{{old('duration_minutes', $module->duration_minutes)}}" required id="duration_minutes">
            @error('points')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="course_id">Course</label>
        <div class="form-control-wrap">
            <select name="course_id" class="form-select" id="course_id">
                @foreach($courses as $course)
                    <option value="{{$course->id}}"
                        {{old('category_id', $module->course_id) == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
                @endforeach
            </select>
            @error('course_id')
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
                        {{old('category_id', $module->category_id) == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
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
                        {{old('level_id', $module->level_id) == $level->id ? 'selected' : ''}}>{{$level->name}}</option>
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
            @isset($module->picture)
                <img style="height: 100px" src="{{$module->thumbPicture}}" alt="">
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
                <option value="0" {{old('active', $module->active) != 1?'selected' :''}}>Inactive</option>
            </select>
            @error('active')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
@if(empty($module->id))
    <div class="col-lg-6">
        <div class="form-group">
        </div>
    </div>
@endif
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Short Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="short_description">{!! $module->short_description !!}</div>
        <textarea style="display: none" name="short_description"
                  id="short_description">{!! $module->short_description !!}</textarea>
        @error('short_description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Full Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="full_description">{!! $module->full_description !!}</div>
        <textarea style="display: none" name="full_description"
                  id="full_description">{!! $module->full_description !!}</textarea>
        @error('full_description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
