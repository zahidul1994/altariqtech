@extends('backend.layouts.master')
@section('title', 'Edit Brand')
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
                            <p class="mb-0">Brand Edit</p>
                            <a href="{{ route(Request::segment(1) . '.size.index') }}"
                                class="btn btn-primary btn-sm ms-auto"><i class="fa fa-backward"> </i> Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @include('partial.formerror')
                        {!! Form::model($brand, [
                            'route' => [Request::segment(1) . '.brand.update', $brand->id],
                            'method' => 'PATCH',
                            'files' => true,
                        ]) !!}
                        <div class="row">
                            @include('backend.common.brands.form')
                            <div class="text-center mt-3">
                                <a href="{{ route(Request::segment(1) . '.brand.index') }}"
                                    class="btn btn-danger btn-sm ms-auto"><i class="fa fa-backward"> </i> Back</a>

                                <button type="submit" class="btn btn-primary btn-sm ms-auto" id="submitBtn">
                                    Update
                                </button>



                            </div>
                            {!! Form::close() !!}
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
        <script src="{{ asset('backend/assets/js/custom/ckeditor.js') }}"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.11/adapters/jquery.js"></script>


        <script>
            $(document).ready(function() {

            });
            // Submit button loading & disable
            $('form').on('submit', function() {
                $('#submitBtn')
                    .attr('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Submitting...'
                        );
            });
        </script>
    @endpush
