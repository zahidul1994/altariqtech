<div class="col-md-12">
    <div class="form-group">
        <label for="head_line_one" class="form-control-label">Headline One (Max Three Words)</label>
        {!! Form::text('head_line_one', null, ['id' => 'head_line_one', 'class' => 'form-control']) !!}
        @if ($errors->has('head_line_one'))
            <span class="text-danger alert">{{ $errors->first('head_line_one') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="head_line_two" class="form-control-label">Headline Two (Max Five Words)</label>
        {!! Form::text('head_line_two', null, ['id' => 'head_line_two', 'class' => 'form-control']) !!}
        @if ($errors->has('head_line_two'))
            <span class="text-danger alert">{{ $errors->first('head_line_two') }}</span>
        @endif
    </div>

    <div class="form-group">
        <label for="short_text" class="form-control-label">Short Text</label>
        {!! Form::textarea('short_text', null, ['id' => 'short_text', 'class' => 'form-control', 'rows' => 3]) !!}
        @if ($errors->has('short_text'))
            <span class="text-danger alert">{{ $errors->first('short_text') }}</span>
        @endif
    </div>
<div class="form-group">
        <label for="link_one" class="form-control-label">Link One</label>
        {!! Form::text('link_one', null, ['id' => 'link_one', 'class' => 'form-control']) !!}
        @if ($errors->has('link_one'))
            <span class="text-danger alert">{{ $errors->first('link_one') }}</span>
        @endif
    </div>
<div class="form-group">
        <label for="link_one_text" class="form-control-label">Link Text</label>
        {!! Form::text('link_one_text', null, ['id' => 'link_one_text', 'class' => 'form-control']) !!}
        @if ($errors->has('link_one_text'))
            <span class="text-danger alert">{{ $errors->first('link_one_text') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="link_one_icon" class="form-control-label">Link One Icon <a href="https://fontawesome.com/v6/icons/" target="_blank"><i class="fas fa-link"></i></a></label>
        {!! Form::text('link_one_icon', null, ['id' => 'link_one_icon', 'class' => 'form-control', 'placeholder' => 'e.g., fa fa-home']) !!}
        @if ($errors->has('link_one_icon'))
            <span class="text-danger alert">{{ $errors->first('link_one_icon') }}</span>
        @endif
    </div>

    <div class="form-group">
        <label for="link_two" class="form-control-label">Link Two <a href="https://fontawesome.com/v6/icons/" target="_blank"><i class="fas fa-link"></i></a></label>
        {!! Form::text('link_two', null, ['id' => 'link_two', 'class' => 'form-control']) !!}
        @if ($errors->has('link_two'))
            <span class="text-danger alert">{{ $errors->first('link_two') }}</span>
        @endif
    </div>
    <div class="form-group">
        <label for="link_two_text" class="form-control-label">Link Two Text</label>
        {!! Form::text('link_two_text', null, ['id' => 'link_two_text', 'class' => 'form-control']) !!}
        @if ($errors->has('link_two_text'))
            <span class="text-danger alert">{{ $errors->first('link_two_text') }}</span>
        @endif
    </div>

    <div class="form-group">
        <label for="link_two_icon" class="form-control-label">Link Two Icon</label>
        {!! Form::text('link_two_icon', null, ['id' => 'link_two_icon', 'class' => 'form-control', 'placeholder' => 'e.g., fa fa-envelope']) !!}
        @if ($errors->has('link_two_icon'))
            <span class="text-danger alert">{{ $errors->first('link_two_icon') }}</span>
        @endif
    </div>

    <div class="form-group">
        <label for="tags" class="form-control-label">Tags (comma-separated)</label>
        {!! Form::select('tags[]', [],null, ['id' => 'tags', 'class' => 'form-select tags', 'multiple']) !!}
        @if ($errors->has('tags'))
            <span class="text-danger alert">{{ $errors->first('tags') }}</span>
        @endif
    </div>

    <div class="form-group">
        <label for="photo_link" class="form-control-label">Photo Link *  </label>
        {!! Form::text('photo_link', null, ['id' => 'photo_link', 'class' => 'form-control', 'required']) !!}
        @if ($errors->has('photo_link'))
            <span class="text-danger alert">{{ $errors->first('photo_link') }}</span>
        @endif
    </div>
   
   
    <div class="input-group">
        <span class="input-group-btn">
          <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
            <i class="fa fa-picture-o"></i>  Image [1686X548] *
          </a>
        </span>
        {!! Form::text('image', null, ['id' => 'thumbnail', 'class' => 'form-control', 'required','readonly','style'=>'height:40px']) !!}
        @if ($errors->has('image'))
        <span class="text-danger alert">{{ $errors->first('image') }}</span>
      @endif
    <img id="holder" style="margin-top:15px;max-height:100px;">
    </div>
</div>
