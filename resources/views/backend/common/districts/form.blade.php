<div class="row">

<div class="col-md-12">
        <div class="form-group">
            <label for="division_id" class="form-control-label">Select Division * </label>
            {!! Form::select('division_id',Helper::divisionPluckValue(),null, ['id' => 'division_id','class' => 'form-control
            select2','required','placeholder'=>'Select One'
            ]) !!}
            @if ($errors->has('division_id')) <span class="text-danger alert">{{ $errors->first('division_id') }}</span> @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="district" class="form-control-label">District Name(English)* </label>
            {!! Form::text('district', null, ['id' => 'district', 'class' => 'form-control', 'required', 'placeholder'=> 'English']) !!}
            @if ($errors->has('district'))
            <span class="text-danger alert">{{ $errors->first('district') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="bndistrict" class="form-control-label">District Name (বাংলা) * </label>
            {!! Form::text('bndistrict', null, ['id' => 'bndistrict', 'class' => 'form-control', 'required', 'placeholder'=> 'বাংলা']) !!}
            @if ($errors->has('bndistrict'))
            <span class="text-danger alert">{{ $errors->first('bndistrict') }}</span>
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
