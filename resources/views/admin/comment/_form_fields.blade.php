<div class="col-lg-6">
    <div class="form-group">
        <label class="form-label" for="comment">Comment</label>
        <div class="form-control-wrap">
            <textarea type="text" class="form-control" name="comment" required id="comment">{{old('comment', $comment->comment)}}
            </textarea>
            @error('comment')
            <span class="invalid">{{$message}}</span>
            @enderror
        </div>
    </div>
</div>
