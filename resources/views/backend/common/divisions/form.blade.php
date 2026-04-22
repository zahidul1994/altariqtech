<div class="row">


    <div class="col-md-6">
        <div class="form-group">
            <label for="division" class="form-control-label">Divison Name(English) [Ex: Dhaka, Chattagram] * </label>
            {!! Form::text('division', null, ['id' => 'division', 'class' => 'form-control', 'required', 'placeholder'=> 'English']) !!}
            @if ($errors->has('division'))
            <span class="text-danger alert">{{ $errors->first('division') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="bndivision" class="form-control-label">Divison Name (বাংলা) [Ex: ঢাকা, চট্টগ্রাম] * </label>
            {!! Form::text('bndivision', null, ['id' => 'bndivision', 'class' => 'form-control', 'required', 'placeholder'=> 'বাংলা']) !!}
            @if ($errors->has('bndivision'))
            <span class="text-danger alert">{{ $errors->first('bndivision') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="status" class="form-control-label">Status * </label>
            {!! Form::select('status',[1=>'Active',0=>'In-Active'],null, ['id' => 'status','class' => 'form-control
            select2','required'
            ]) !!}
            @if ($errors->has('status')) <span class="text-danger alert">{{ $errors->first('status') }}</span> @endif
        </div>
    </div>
</div>
