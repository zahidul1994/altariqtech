<div class="col-sm-12 col-md-4 col-lg-4">
        <div class="form-group">
            <label for="division_id" class="form-control-label">Select Division * </label>
            {!! Form::select('division_id',Helper::divisionPluckValue(),null, ['id' => 'division_id','class' => 'form-control
            select2','required','placeholder'=>'Select One'
            ]) !!}
            @if ($errors->has('division_id')) <span class="text-danger alert">{{ $errors->first('division_id') }}</span> @endif
        </div>
    </div> 
<div class="col-sm-12 col-md-4 col-lg-4">
        <div class="form-group">
            <label for="district_id" class="form-control-label">Select District * </label>
            {!! Form::select('district_id',[],null, ['id' => 'district_id','class' => 'form-control
            select2','required'
            ]) !!}
            @if ($errors->has('district_id')) <span class="text-danger alert">{{ $errors->first('district_id') }}</span> @endif
        </div>
    </div> 
<div class="col-sm-12 col-md-4 col-lg-4">
        <div class="form-group">
            <label for="thana_id" class="form-control-label">Select Thana * </label>
            {!! Form::select('thana_id',[],null, ['id' => 'thana_id','class' => 'form-control
            select2','required'
            ]) !!}
            @if ($errors->has('thana_id')) <span class="text-danger alert">{{ $errors->first('thana_id') }}</span> @endif
        </div>
    </div> 







    <script>


    </script>