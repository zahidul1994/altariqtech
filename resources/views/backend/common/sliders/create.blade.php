@extends('backend.layouts.master')
@section('title', 'Create Slider')
@push('css')
    <link href="{{ asset('backend/assets/select2/css/select2.min.css') }}" rel="stylesheet" />
    
@endpush
@section('content')

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header pb-4">
                        <div class="d-flex align-items-center">
                            <p class="mb-0">Sliders Create</p>
                            <a href="{{ route(Request::segment(1) . '.slider-management.index') }}"
                                class="btn btn-primary btn-sm ms-auto">Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @include('partial.formerror')
                            {!! Form::open(['route' => Request::segment(1) . '.slider-management.store', 'method' => 'POST', 'files' => true]) !!}
                            @include('backend.common.sliders.form')
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Submit</button>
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
<!-- CKEditor init -->
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
   <script src="{{ asset('backend/assets/select2/js/select2.min.js') }}"></script>
<script>
    $('#lfm').filemanager('filemanager');

    $(document).ready(function() {
        $('.tags').select2({
            tags: true,
            tokenSeparators: [','],
            placeholder: "tag1, tag2, tag3",
            width: '100%'
        });
    });
    </script>

@endpush

