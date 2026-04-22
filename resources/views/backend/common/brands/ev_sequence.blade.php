@extends('backend.layouts.master')
@section('title', 'Ev Brand Sequence')
@push('css')
    <link rel="stylesheet" href="{{ asset('backend/assets/js/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('backend/assets/js/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                    <div class="card-header pb-4">
                        <div class="d-flex align-items-center">
                            <p class="mb-0">Ev Brand Sequence</p>
                            <a href="{{ route(Request::segment(1) . '.brand.index') }}"
                                class="btn btn-primary btn-sm ms-auto"><i class="fa fa-backward"> </i> Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-10">
                                <table id="datatable-basic" class="table-bordered table-striped table-hover table">
                                    <thead>
                                        <tr>
                                            <th width="30px">#</th>
                                            <th>Brand</th>
                                            <th>Company</th>
                                            <th>Photo</th>
                                            <th>Position</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBodyContents">
                                        @foreach ($brands as $brand)
                                            <tr class="tableRow" data-id="{{ $brand->id }}">
                                                <td class="pl-3">
                                                    <i class="fas fa-bars"></i>
                                                </td>
                                                <td>{{ $brand->brand_name }}</td>
                                                <td>{{ $brand->company_name }}</td>
                                                <td><img src="{{ $brand->image }}" alt="{{ $brand->brand_name }}"
                                                        width="30"></td>
                                                <td>{{ $brand->ev_sequence }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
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
    <script src="{{ asset('backend/assets/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script>
        $(document).ready(function() {

            $('#datatable-basic').DataTable({
                searching: false,
                paging: false,
                info: false,
            });
        });

        $("#tableBodyContents").sortable({
            items: "tr",
            cursor: 'move',
            opacity: 0.6,
            update: function() {
                sendOrderToServer();
            }
        });


        function sendOrderToServer(el) {
            var order = [];
            $('tr.tableRow').each(function(index, element) {
                order.push({
                    id: $(this).attr('data-id'),
                    ev_sequence: index + 1
                });
            });
            console.log(order);
            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{ route(Request::segment(1) . '.evBrandOrderSequence') }}",
                data: {
                    order: order,
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    toastr.success(response.message);

                }
            });


        }
    </script>
@endpush
