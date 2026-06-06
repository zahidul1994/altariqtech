@extends('backend.layouts.master')
@section('title', 'Roles')
@push('css')
<link rel="stylesheet" href="{{asset('backend/assets/js/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('backend/assets/js/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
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
                                <h5 class="mb-0">All Roles</h5>
                                <p class="text-sm mb-0">A Role data.</p>
                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route(Request::segment(1).'.role.create') }}"
                                        class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; New Role</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pb-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0" id="datatable-basic">
                                    <thead style="background: linear-gradient(195deg, #42424a, #191919); color: #fff;">
                                        <tr>
                                            <th class="text-center text-uppercase text-xs font-weight-bolder ps-3">#Sl</th>
                                            <th class="text-uppercase text-xs font-weight-bolder">Role Name</th>
                                            <th class="text-uppercase text-xs font-weight-bolder">Permission</th>
                                            <th class="text-center text-uppercase text-xs font-weight-bolder pe-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot style="background: linear-gradient(195deg, #42424a, #191919); color: #fff;">
                                        <tr>
                                            <th class="text-center text-xs ps-3">#Sl</th>
                                            <th class="text-xs">Role Name</th>
                                            <th class="text-xs">Permission</th>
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
    <script src="{{asset('backend/assets/js/plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('backend/assets/js/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('backend/assets/js/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('backend/assets/js/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>

     <script>
        $(document).ready(function () {

            $('#datatable-basic').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                dom: 'Bflrtip',
                lengthMenu :
                [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                language: {
                    'paginate': {
                        'previous': '<strong><<strong>',
                        'next': '<strong>><strong>'
                    }
                },

                ajax: "{{ route(Request::segment(1).'.role.index') }}",
                columns: [
                    {data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                   },
                    {data: 'name', name: 'name'},
                    {data: 'permission',render: function(data, type) {
                    return $("<p/>").html(data).text();}},
                    {data: 'action', name: 'action', orderable: false, searchable: true},
                ]
            });



        });


    </script>
    @endpush
