@extends('backend.layouts.master')
@section('title', 'Update Branch')
@push('css')
    <link href="{{ asset('backend/assets/select2/css/select2.min.css') }}" rel="stylesheet" />
    <style>
        .select2-selection__choice {
            background-color: var(--bs-gray-200);
            border: none !important;
            font-size: 12px;
            font-size: 0.85rem !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-4">
                        <div class="d-flex align-items-center">
                            <p class="mb-0">Branch Update</p>
                            <a href="{{ route(Request::segment(1) . '.branch.index') }}"
                                class="btn btn-primary btn-sm ms-auto"><i class="fa fa-backward"> </i>  Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @include('partial.formerror')
                            {!! Form::model($branch, [
                                'route' => [Request::segment(1) . '.branch.update', $branch->id],
                                'method' => 'PATCH',
                                'files' => true,
                            ]) !!}
                            @include('backend.common.branches.form')
                           
                            <div class="text-center mt-3">
                                <a href="{{route(Request::segment(1).'.branch.index')}}"
                            class="btn btn-danger btn-sm ms-auto"><i class="fa fa-backward"> </i> Back</a>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Update</button>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('js')
<script src="{{ asset('backend/assets/select2/js/select2.min.js') }}"></script>
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.11/ckeditor.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.11/adapters/jquery.js"></script>
<script src="{{ asset('backend/assets/js/custom/location.js') }}"></script>
<script src="{{ asset('backend/assets/js/custom/ckeditor.js') }}"></script>
<script>
 
    $(document).ready(function () {
    var divisionId = '{{$branch->division_id}}';
    var districtId = '{{$branch->district_id}}';
    var thanaId = '{{$branch->thana_id}}';
   $.ajax({
        type: "GET",
        url: url + '/get-district/'+divisionId,
        dataType: "JSON",
        success:function(data) {
         if(data){
                  $.each(data, function(key, value){
                    if(value.id==districtId){
                        $('#district_id').append('<option value="'+value.id+'" selected>' + value.district + '</option>');
                       }else{
                        $('#district_id').append('<option value="'+value.id+'">' + value.district + '</option>');

                       }

                    });
                }

            },
    });
   $.ajax({
        type: "GET",
        url: url + '/get-thana/'+districtId,
        dataType: "JSON",
        success:function(data) {
         if(data){
                  $.each(data, function(key, value){
                    if(value.id==thanaId){
                        $('#thana_id').append('<option value="'+value.id+'" selected>' + value.thana + '</option>');
                       }else{
                        $('#thana_id').append('<option value="'+value.id+'">' + value.thana + '</option>');

                       }

                    });
                }

            },
    });
       
    });
 

</script>
@endpush