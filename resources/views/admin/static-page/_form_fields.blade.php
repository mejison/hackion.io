<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('title', $staticPage->title)}}" name="title" required
                   id="title">
            @error('title')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="slug">Slug</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('slug', $staticPage->slug)}}" name="slug" required
                   id="slug">
            @error('slug')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-12">
    <div class="form-group">
        <label class="form-label">Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="body">{!! $staticPage->body !!}</div>
        <textarea style="display: none" name="body"
                  id="body">{!! $staticPage->body !!}</textarea>
        @error('body')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
