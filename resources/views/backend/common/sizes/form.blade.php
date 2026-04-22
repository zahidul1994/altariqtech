
<div class="col-sm-6 col-md-6 col-lg-6">
    <div class="form-group">
        <label for="size" class="form-control-label">Size Name * </label>
        {!! Form::text('size', null, ['id' => 'size','class' => 'form-control','required',
        ]) !!}
        @if ($errors->has('size')) <span class="text-danger alert">{{ $errors->first('size') }}</span> @endif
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



