@extends('backend.layouts.master')
@section('title', 'Users')
@push('css')
<link rel="stylesheet" href="{{asset('backend/assets/js/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('backend/assets/js/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
    <link href="{{ asset('lightbox/css/lightbox.css') }}" rel="stylesheet" />
<style>
    #datatable-basic thead th,
    #datatable-basic tfoot th {
        color: #fff !important;
        border-color: rgba(255,255,255,0.2) !important;
        padding: 12px 10px;
    }
    #datatable-basic tbody tr:hover {
        background-color: #f0f4ff !important;
        transition: background 0.2s;
    }
    #datatable-basic tbody td {
        padding: 10px;
        vertical-align: middle;
        font-size: 0.875rem;
    }
    #datatable-basic tbody tr {
        border-bottom: 1px solid #e9ecef;
    }
</style>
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
                                <h5 class="mb-0">All User</h5>
                                <p class="text-sm mb-0">
                                    A User data.
                                </p>
                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                   @can('user-create')
                                    <a href="{{ route(Request::segment(1) . '.user.create') }}"
                                       class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; New User</a>
                                    @endcan
                                   
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pb-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0" id="datatable-basic">
                                    <thead style="background: linear-gradient(195deg, #42424a, #191919); color: #fff;">
                                        <tr>
                                            <th class="text-center text-uppercase text-xs font-weight-bolder ps-3">#Sl</th>
                                            <th class="text-uppercase text-xs font-weight-bolder">Name</th>
                                            <th class="text-uppercase text-xs font-weight-bolder">Type</th>
                                            <th class="text-uppercase text-xs font-weight-bolder">Email</th>
                                            <th class="text-uppercase text-xs font-weight-bolder">Phone</th>
                                            <th class="text-center text-uppercase text-xs font-weight-bolder">Photo</th>
                                            <th class="text-center text-uppercase text-xs font-weight-bolder">Status</th>
                                            <th class="text-center text-uppercase text-xs font-weight-bolder pe-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot style="background: linear-gradient(195deg, #42424a, #191919); color: #fff;">
                                        <tr>
                                            <th class="text-center text-xs ps-3">#Sl</th>
                                            <th class="text-xs">Name</th>
                                            <th class="text-xs">Type</th>
                                            <th class="text-xs">Email</th>
                                            <th class="text-xs">Phone</th>
                                            <th class="text-center text-xs">Photo</th>
                                            <th class="text-center text-xs">Status</th>
                                            <th class="text-center text-xs pe-3">Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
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
                buttons: [{
                        extend: 'csv',
                        text: 'Excel',
                        exportOptions: {
                            stripHtml: true,
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        exportOptions: {
                            stripHtml: true,
                            columns: ':visible'
                        }
                    },

                    {
                        extend: 'print',
                        text: 'Print',
                        exportOptions: {
                            stripHtml: true,
                            columns: ':visible'
                        }
                    },
                    'colvis'

                ],
                ajax: "{{ route(Request::segment(1) . '.user.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                   
                    {
                        data: 'user_type',
                        name: 'user_type'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'image'
                    },
                    {
                        data: 'status'
                    },
                  {data: 'action', name: 'action', orderable: false, searchable: true},
                ]
            });



        });

        function updateStatus(el) {

            if (el.checked) {
                var status = 1;
            } else {
                var status = 0;
            }
            $.post("{{ route(Request::segment(1) . '.userStatus') }}", {
                    _token: '{{ csrf_token() }}',
                    id: el.value,
                    status: status
                },
                function(data) {
                    if (data == 1) {
                        toastr.success('success', 'User Status updated successfully');
                    } else {
                        toastr.danger('danger', 'Something went wrong');
                    }
                });
        }
    </script>
@endpush
