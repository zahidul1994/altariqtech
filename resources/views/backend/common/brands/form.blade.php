<div class="col-sm-6 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="brand_name" class="form-control-label">Brand Name * </label>
        {!! Form::text('brand_name', null, ['id' => 'brand_name', 'class' => 'form-control', 'required']) !!}
        @if ($errors->has('brand_name'))
            <span class="text-danger alert">{{ $errors->first('brand_name') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-6 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="slug" class="form-control-label">Brand Slug * </label>
        {!! Form::text('slug', null, ['id' => 'slug', 'class' => 'form-control', 'required']) !!}
        @if ($errors->has('slug'))
            <span class="text-danger alert">{{ $errors->first('slug') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-6 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="company_name" class="form-control-label">Company Name * </label>
        {!! Form::text('company_name', null, ['id' => 'company_name', 'class' => 'form-control', 'required']) !!}
        @if ($errors->has('company_name'))
            <span class="text-danger alert">{{ $errors->first('company_name') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-3 col-md-3 col-lg-3">
    <div class="form-group">
        <label for="order_sequence" class="form-control-label">Order Sequence </label>
        {!! Form::number('order_sequence', null, ['id' => 'order_sequence', 'class' => 'form-control', 'step' => 'any']) !!}
        @if ($errors->has('order_sequence'))
            <span class="text-danger alert">{{ $errors->first('order_sequence') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-3 col-md-3 col-lg-3">
    <div class="form-group">
        <label for="ev_sequence" class="form-control-label">Ev Sequence </label>
        {!! Form::number('ev_sequence', null, ['id' => 'ev_sequence', 'class' => 'form-control', 'step' => 'any']) !!}
        @if ($errors->has('ev_sequence'))
            <span class="text-danger alert">{{ $errors->first('ev_sequence') }}</span>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-sm-1 col-md-8 col-lg-8">
    <div class="form-group"><label for="address">Address *</label>
        {!! Form::text('address', null, ['id' => 'address', 'class' => 'form-control', 'required']) !!}
        @if ($errors->has('address'))
            <span class="text-danger alert">{{ $errors->first('address') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-1 col-md-1 col-lg-2">
    <div class="form-group"><label for="brand_type ">Brand Type ? *</label>
         {!! Form::select('brand_type', ['All' => 'ALL', 'Ev' => 'Ev'], null, ['id' => 'brand_type', 'class' => 'form-control', 'required']) !!}
        </div>
    </div>
<div class="col-sm-1 col-md-2 col-lg-2">
    <div class="form-group"><label for="visible ">Available In BD ?</label>
        <div class="checkbox"><label class="radio-inline">
           {!! Form::radio('available', 1, ['id' => 'visible', 'class' => 'form-control', 'required']) !!}
          Yes</label> {!! Form::radio('available', 0, ['id' => 'no', 'class' => 'form-control', 'required']) !!} <label class="radio-inline" for="no">No</label>
        </div>
    </div>
</div>

</div>


@include('backend.common.partials.seo')
<div class="col-sm-12 col-md-2 col-lg-12">
    <label for="cover_image" class="form-control-label">Cover Image * </label>
    <div class="input-group">
        <span class="input-group-btn">
            <a id="lfm_cover" data-input="cover_thumbnail" data-preview="holder" class="btn btn-primary">
                <i class="fa fa-picture-o"></i> Image [1280 x 720 ] *
            </a>
        </span>
        {!! Form::text('cover_image', null, [
            'id' => 'cover_thumbnail',
            'class' => 'form-control',
            'required',
            'readonly',
            'style' => 'height:40px',
        ]) !!}
        @if ($errors->has('cover_image'))
            <span class="text-danger alert">{{ $errors->first('cover_image') }}</span>
        @endif
        <img id="holder" style="margin-top:15px;max-height:100px;">
    </div>

</div>

<div class="col-sm-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="status" class="form-control-label">Status * </label>
        {!! Form::select('status', [1 => 'Active', 0 => 'In-Active'], null, [
            'id' => 'status',
            'class' => 'form-control
                    select2',
            'required',
        ]) !!}
        @if ($errors->has('status'))
            <span class="text-danger alert">{{ $errors->first('status') }}</span>
        @endif
    </div>
</div>
<div class="col-sm-12 col-md-8 col-lg-9">
    <label for="image" class="form-control-label">Logo Image * </label>
    <div class="input-group">
        <span class="input-group-btn">
            <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                <i class="fa fa-picture-o"></i> Image [300*300] *
            </a>
        </span>
        {!! Form::text('image', null, [
            'id' => 'thumbnail',
            'class' => 'form-control',
            'required',
            'readonly',
            'style' => 'height:40px',
        ]) !!}
        @if ($errors->has('image'))
            <span class="text-danger alert">{{ $errors->first('image') }}</span>
        @endif
        <img id="holder" style="margin-top:15px;max-height:100px;">
    </div>

</div>
