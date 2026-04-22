<div class="row">
    <div class="col-sm-12 col-md-4 col-lg-4">
        <div class="form-group">
            <label for="warehouse_id" class="form-control-label">Select Warehouse * </label>
            {!! Form::select('warehouse_id',Helper::warehousePluckValue(),null, ['id' => 'warehouse_id','class' => 'form-control
            select2','required'
            ]) !!}
            @if ($errors->has('warehouse_id')) <span class="text-danger alert">{{ $errors->first('warehouse_id') }}</span> @endif
        </div>
    </div>
     <div class="col-sm-12 col-md-4 col-lg-4">
        <div class="form-group">
            <label for="branch_name" class="form-control-label">Branch Name * </label>
            {!! Form::text('branch_name', null, ['id' => 'branch_name', 'class' => 'form-control', 'required']) !!}
            @if ($errors->has('branch_name'))
            <span class="text-danger alert">{{ $errors->first('branch_name') }}</span>
            @endif
        </div>
    </div>
    <div class="col-sm-12 col-md-4 col-lg-4">
        <div class="form-group">
            <label for="slug" class="form-control-label">Slug * </label>
            {!! Form::text('slug', null, ['id' => 'slug', 'class' => 'form-control', 'required']) !!}
            @if ($errors->has('slug'))
            <span class="text-danger alert">{{ $errors->first('slug') }}</span>
            @endif
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-6">
        <div class="form-group">
            <label for="branch_phone" class="form-control-label">Branch Phone Number * </label>
            {!! Form::tel('branch_phone', null, ['id' => 'branch_phone', 'class' => 'form-control', 'required']) !!}
            @if ($errors->has('branch_phone'))
            <span class="text-danger alert">{{ $errors->first('branch_phone') }}</span>
            @endif
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-6">
        <div class="form-group">
            <label for="branch_email" class="form-control-label">Branch  Email Address  </label>
            {!! Form::email('branch_email', null, ['id' => 'branch_email', 'class' => 'form-control']) !!}
            @if ($errors->has('branch_email'))
            <span class="text-danger alert">{{ $errors->first('branch_email') }}</span>
            @endif
        </div>
    </div>
      @include('backend.common.partials.location')
    <div class="col-sm-12 col-md-12 col-lg-12">
    <div class="form-group">
        <label for="branch_address" class="form-control-label">Branch Address * </label>
        {!! Form::text('branch_address', null, ['id' => 'branch_address','class' => 'form-control','required',
        ]) !!}
        @if ($errors->has('branch_address')) <span class="text-danger alert">{{ $errors->first('branch_address') }}</span> @endif
    </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="latitude" class="form-control-label">Google Latitude  </label>
        {!! Form::number('latitude', null, ['id' => 'latitude','class' => 'form-control','step'=>'any',
        ]) !!}
        @if ($errors->has('latitude')) <span class="text-danger alert">{{ $errors->first('latitude') }}</span> @endif
    </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="longitude" class="form-control-label">Google Latitude  </label>
        {!! Form::number('longitude', null, ['id' => 'longitude','class' => 'form-control','step'=>'any',
        ]) !!}
        @if ($errors->has('longitude')) <span class="text-danger alert">{{ $errors->first('longitude') }}</span> @endif
    </div>
    </div>
   
     @include('backend.common.partials.seo')
    <div class="col-md-12">
        <div class="form-group">
            <label for="status" class="form-control-label">Status * </label>
            {!! Form::select('status',[1=>'Active',0=>'In-Active'],null, ['id' => 'status','class' => 'form-control
            select2','required'
            ]) !!}
            @if ($errors->has('status')) <span class="text-danger alert">{{ $errors->first('status') }}</span> @endif
        </div>
    </div>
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
    <label for="photo" class="form-control-label">Branch Photo * </label>
        <div class="input-group">
        <span class="input-group-btn">
          <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
            <i class="fa fa-picture-o"></i>  Image [1686X548] *
          </a>
        </span>
        {!! Form::text('branch_photo', null, ['id' => 'thumbnail', 'class' => 'form-control', 'required','readonly','style'=>'height:40px']) !!}
        @if ($errors->has('branch_photo'))
        <span class="text-danger alert">{{ $errors->first('branch_photo') }}</span>
      @endif
    <img id="holder" style="margin-top:15px;max-height:100px;">
    </div>
   
    </div>
    
</div>