
<div class="col-md-12">
    <div class="form-group">
        <label for="category_name" class="form-control-label">Select Category * </label>
        {!! Form::select('category_id',Helper::categoryPluckValue(), null, ['id' => 'category_id', 'class' =>
        'form-control select2', 'required']) !!}
        @if ($errors->has('category_id'))
        <span class="text-danger alert">{{ $errors->first('category_id') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-6 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="sub_category_name" class="form-control-label">Sub Category Name * </label>
        {!! Form::text('sub_category_name', null, ['id' => 'sub_category_name','class' => 'form-control','required',
        ]) !!}
        @if ($errors->has('sub_category_name')) <span class="text-danger alert">{{ $errors->first('sub_category_name') }}</span> @endif
    </div>
    </div>
    <div class="col-sm-6 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="slug" class="form-control-label"> Slug * </label>
        {!! Form::text('slug', null, ['id' => 'slug','class' => 'form-control','required',
        ]) !!}
        @if ($errors->has('slug')) <span class="text-danger alert">{{ $errors->first('slug') }}</span> @endif
    </div>
    </div>


     @include('backend.common.partials.seo')

    <div class="col-sm-12 col-md-4 col-lg-3">
        <div class="form-group">
            <label for="status" class="form-control-label">Status * </label>
            {!! Form::select('status',[1=>'Active',0=>'In-Active'],null, ['id' => 'status','class' => 'form-control
            select2','required'
            ]) !!}
            @if ($errors->has('status')) <span class="text-danger alert">{{ $errors->first('status') }}</span> @endif
        </div>
    </div>
 <div class="col-sm-12 col-md-8 col-lg-9">
    <label for="sub_category_photo" class="form-control-label">Category Photo * </label>
        <div class="input-group">
        <span class="input-group-btn">
          <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
            <i class="fa fa-picture-o"></i>  Image [1280 x 720] *
          </a>
        </span>
        {!! Form::text('sub_category_photo', null, ['id' => 'thumbnail', 'class' => 'form-control', 'required','readonly','style'=>'height:40px']) !!}
        @if ($errors->has('sub_category_photo'))
        <span class="text-danger alert">{{ $errors->first('sub_category_photo') }}</span>
      @endif
    <img id="holder" style="margin-top:15px;max-height:100px;">
    </div>

    </div>




