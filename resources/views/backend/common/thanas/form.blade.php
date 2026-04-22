<div class="row">

<div class="col-md-12">
        <div class="form-group">
            <label for="district_id" class="form-control-label">Select Thana * </label>
            {!! Form::select('district_id',Helper::districtPluckValue(),null, ['id' => 'district_id','class' => 'form-control
            select2','required','placeholder'=>'Select One'
            ]) !!}
            @if ($errors->has('district_id')) <span class="text-danger alert">{{ $errors->first('district_id') }}</span> @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="thana" class="form-control-label">Thana Name(English)* </label>
            {!! Form::text('thana', null, ['id' => 'thana', 'class' => 'form-control', 'required', 'placeholder'=> 'English']) !!}
            @if ($errors->has('thana'))
            <span class="text-danger alert">{{ $errors->first('thana') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="bnthana" class="form-control-label">Thana Name (বাংলা) * </label>
            {!! Form::text('bnthana', null, ['id' => 'bnthana', 'class' => 'form-control', 'required', 'placeholder'=> 'বাংলা']) !!}
            @if ($errors->has('bnthana'))
            <span class="text-danger alert">{{ $errors->first('bnthana') }}</span>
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
