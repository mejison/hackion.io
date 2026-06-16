<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="title">Name</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('title', $lesson->title)}}" name="title" required
                   id="title">
            @error('title')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
@if(!empty($lesson->slug))
    <div class="col-lg-6">
        <div class="form-group">
            <label class="form-label" for="title">Slug</label>
            <div class="form-control-wrap">
                <input type="text" class="form-control" name="slug" value="{{old('slug', $lesson->slug)}}"/>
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
                   value="{{old('duration_minutes', $lesson->duration_minutes)}}" required id="duration_minutes">
            @error('duration_minutes')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="section_id">Section</label>
        <div class="form-control-wrap">
            <select name="section_id" class="form-select" id="section_id">
                @foreach($sections as $section)
                    <option value="{{$section->id}}"
                        {{old('section_id', request('section_id', $lesson->section_id)) == $section->id ? 'selected' : ''}}>{{$section->title}}</option>
                @endforeach
            </select>
            @error('section_id')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="type">Type</label>
        <div class="form-control-wrap">
            <select name="type" class="form-select" id="type" onchange="changeType($(this).val())">
                @foreach(['text','video','quiz'] as $type)
                    <option value="{{$type}}" {{$type == $lesson->type ? 'selected' : ''}}>{{ucfirst($type)}}</option>
                @endforeach
            </select>
            @error('type')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6" id="imageContainer">
    {{--<div class="form-group">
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
            @if(!empty($lesson->picture))
                <img style="height: 100px" src="{{$lesson->thumbPicture}}" alt="">
            @endif
        </div>
    </div>--}}
</div>
<div class="col-lg-6" id="videoUrlContainer">
    <div class="form-group">
        <label class="form-label" for="video_url">Video URL</label>
        <div class="form-control-wrap">
            <input type="text" class="form-control" value="{{old('video_url', $lesson->video_url)}}" name="video_url"
                   id="video_url">
            @error('video_url')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="active">Status</label>
        <div class="form-control-wrap">
            <select name="active" class="form-select" id="active">
                <option value="1">Active</option>
                <option value="0" {{old('active', $lesson->active) != 1?'selected' :''}}>Inactive</option>
            </select>
            @error('active')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>

@isset($lesson->id)
    <div class="col-lg-6">
    </div>
@endisset
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label">Description</label>
        <div class="quill-minimal" style="height: 300px;"
             data-field="description">{!! $lesson->description !!}</div>
        <textarea style="display: none" name="description"
                  id="description">{!! $lesson->description !!}</textarea>
        @error('description')
        <span class="invalid">{{$message}}</span>
        @enderror
    </div>
</div>
<div class="col-lg-6">
    <div class="mb-4">
        <div class="form-group">
            <label class="form-label" for="is_preview">Preview Badge</label>
            <div class="form-control-wrap">

                <select class="form-control" value="{{old('is_preview', $lesson->is_preview)}}" name="is_preview"
                        id="is_preview">
                    <option value="1" {{ $lesson->is_preview == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $lesson->is_preview == 0 ? 'selected' : '' }}>Inactive</option>
                </select>

                @error('is_preview')
                <span class="invalid">{{$message}}</span>
                @enderror
            </div>
        </div>
    </div>
    <div id="pictureContainer">
        <div class="form-group">
            <div class="form-group">
                <label class="form-label">Picture</label>
                <div class="form-control-wrap mb-2">
                    <div class="form-file">
                        <input type="file" name="picture" class="form-file-input" id="customFile">
                        <label class="form-file-label" for="customFile">Choose file</label>
                    </div>
                    @error('picture')
                    <span style="color: #e85347;font-size: 11px;font-style: italic;" class="invalid">{{$message}}</span>
                    @enderror
                </div>
                @isset($lesson->thumbPicture)
                    <div class="w-50 h-50">
                        <img class="img-thumbnail" src="{{$lesson->thumbPicture}}" alt=""/>
                    </div>
                @endisset
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            if ($('#type').val() == 'text') {
                $('#pictureContainer').show();
            }
        });

        function changeType(type) {
            $('#imageContainer').hide();
            $('#videoUrlContainer').hide();
            $('#pictureContainer').hide();

            if (type == 'video') {
                $('#videoUrlContainer').show();
            } else {
                $('#imageContainer').show();
            }

            if (type == 'text') {
                $('#pictureContainer').show();
            } else {
                $('#pictureContainer').hide();
            }
        }

        changeType('{{$lesson->type}}');
    </script>
@endpush
