<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="review">Rating</label>
        <div class="form-control-wrap">

            <select class="form-control" name="rating" value="{{old('rating', $review->rating)}}">
                @foreach([1, 2, 3, 4, 5] as $rating)
                    <option
                        {{ $rating ==  $review->rating ? 'selected=selected' : ''}} value="{{ $rating }}">{{ $rating }}</option>
                @endforeach
            </select>
            @error('rating')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="review">Body</label>
        <div class="form-control-wrap">
            <textarea type="text" class="form-control" name="body" required id="review">{{old('body', $review->body)}}
            </textarea>
            @error('body')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>

