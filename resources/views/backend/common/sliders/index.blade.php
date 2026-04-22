
@extends('backend.layouts.master')
@section('title', 'Sliders')
@push('css')
  <link rel="stylesheet" href="{{asset('backend/assets/js/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('backend/assets/js/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">

    <link href="{{ asset('lightbox/css/lightbox.css') }}" rel="stylesheet" />
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-4">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">All Slider</h5>
                                <p class="text-sm mb-0">
                                    A Home page layout data.
                                </p>
                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route(Request::segment(1) . '.slider-management.create') }}"
                                        class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; New Slider</a>

                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table table-responsive">
                            <table class="table table-bordered align-items-center mb-0" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center"><i class="fas fa-hashtag"></i> Sl</th>
                                        <th class="text-center"><i class="fas fa-calendar-alt"></i> Date</th>
                                        <th class="text-center"><i class="fas fa-user"></i> Creator</th>
                                        <th class="text-center"><i class="fas fa-image"></i> Photo</th>
                                        <th class="text-center"><i class="fas fa-toggle-on"></i> Status</th>
                                        <th class="text-center"><i class="fas fa-cogs"></i> Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-center"><i class="fas fa-hashtag"></i> Sl</th>
                                        <th class="text-center"><i class="fas fa-calendar-alt"></i> Date</th>
                                        <th class="text-center"><i class="fas fa-user"></i> Creator</th>
                                        <th class="text-center"><i class="fas fa-image"></i> Photo</th>
                                        <th class="text-center"><i class="fas fa-toggle-on"></i> Status</th>
                                        <th class="text-center"><i class="fas fa-cogs"></i> Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    @push('js')
    <script src="{{ asset('lightbox/js/lightbox.js') }}"></script>
        <script src="{{asset('backend/assets/js/plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('backend/assets/js/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('backend/assets/js/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('backend/assets/js/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>

        <script>
            $(document).ready(function() {
                lightbox.option({
                    'resizeDuration': 200,
                    'wrapAround': true
                });

                $('#datatable-basic').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    dom: 'Bflrtip',
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    language: {
                        'paginate': {
                            'previous': '<strong><<strong>',
                            'next': '<strong>><strong>'
                        }
                    },

                    ajax: "{{ route(Request::segment(1) . '.slider-management.index') }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        },
                        {
                            data: 'user.name',
                            name: 'user.name'
                        },
                        {
                            data: 'image',
                            name: 'image'
                        },
                        {
                            data: 'status'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: true
                        },
                    ]
                });
            });

            function updateStatus(el) {
                if (el.checked) {
                    var status = 1;
                } else {
                    var status = 0;
                }
                $.post("{{ route(Request::segment(1) . '.sliderStatus') }}", {
                        _token: '{{ csrf_token() }}',
                        id: el.value,
                        status: status
                    },
                    function(data) {
                        if (data == 1) {
                            toastr.success('success', 'Slider Status updated successfully');
                        } else {
                            toastr.danger('danger', 'Something went wrong');
                        }
                    });
            }
</script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).on('click', '.delete-btn', function () {

    let url = $(this).data('url');

    Swal.fire({
        title: 'Delete Slider?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63031',
        cancelButtonColor: '#636e72',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: url,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },

                success: function (response) {

                    if (response.success) {

                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        );

                        $('#datatable-basic').DataTable().ajax.reload();

                    } else {

                        Swal.fire(
                            'Error!',
                            response.message,
                            'error'
                        );

                    }

                },

                error: function () {

                    Swal.fire(
                        'Error!',
                        'Something went wrong!',
                        'error'
                    );

                }

            });

        }

    });

});
</script>


    @endpush
