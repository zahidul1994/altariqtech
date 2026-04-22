 <fieldset class="border border-success rounded-3 p-3"> 
 <legend class="float-none w-auto px-3" >SEO Analysis:  <div id="seo_analysis" class="alert alert-info">
            <!-- SEO analysis results will be displayed here -->
        </div></legend>
  
 <div class="col-sm-12 col-md-12 col-lg-12">
 <div class="form-group">
        <label for="meta_title" class="form-control-label">Meta Title  </label>
        {!! Form::text('meta_title', null, ['id' => 'meta_title', 'class' => 'form-control']) !!}
        @if ($errors->has('meta_title'))
            <span class="text-danger alert">{{ $errors->first('meta_title') }}</span>
        @endif
    </div>
    </div>
   <div class="col-sm-12 col-md-12 col-lg-12">
    <div class="form-group">
        <label for="meta_description" class="form-control-label">Meta Description  </label>
        {!! Form::text('meta_description', null, ['id' => 'meta_description', 'class' => 'form-control']) !!}
        @if ($errors->has('meta_description'))
            <span class="text-danger alert">{{ $errors->first('meta_description') }}</span>
        @endif
    </div>
    </div>
     <div class="col-sm-12 col-md-12 col-lg-12">
    <div class="form-group">
        <label for="keyword" class="form-control-label">Keyword </label>
        {!! Form::text('keyword', null, ['id' => 'keyword', 'class' => 'form-control']) !!}
        @if ($errors->has('keyword'))
            <span class="text-danger alert">{{ $errors->first('keyword') }}</span>
        @endif
    </div>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-12">
     <div class="form-group">
        <label for="json_schema" class="form-control-label">Schema Data </label>
        {!! Form::textarea('json_schema', null, ['id' => 'json_schema', 'class' => 'form-control','rows'=>3]) !!}
        @if ($errors->has('json_schema'))
            <span class="text-danger alert">{{ $errors->first('json_schema') }}</span>
        @endif
    </div>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-12">
     <div class="form-group">
        <label for="introduction" class="form-control-label">Introduction </label>
        {!! Form::textarea('introduction', null, ['id' => 'introduction', 'class' => 'form-control']) !!}
        @if ($errors->has('introduction'))
            <span class="text-danger alert">{{ $errors->first('introduction') }}</span>
        @endif
    </div>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-12">
     <div class="form-group">
        <label for="description" class="form-control-label">Description </label>
        {!! Form::textarea('description', null, ['id' => 'description', 'class' => 'form-control']) !!}
        @if ($errors->has('description'))
            <span class="text-danger alert">{{ $errors->first('description') }}</span>
        @endif
    </div>
    </div>
 </fieldset>
