@extends('backend.layouts.master')
@section('title', 'Accessory Order Report')

@push('css')
<link rel="stylesheet" href="{{ asset('backend/assets/js/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/js/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/js/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #0ba360 0%, #3cba92 100%);
        --info-gradient: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
        --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    /* Modern Card Styling */
    .report-card {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        border: none;
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header Section */
    .report-header {
        background: var(--primary-gradient);
        padding: 30px;
        position: relative;
        overflow: hidden;
    }

    .report-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .report-header h3 {
        color: white;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        position: relative;
        z-index: 1;
    }

    .report-header h3 i {
        margin-right: 12px;
        font-size: 30px;
    }

    /* Filter Section */
    .filter-section {
        padding: 30px;
        background: linear-gradient(to bottom, #f8f9fa 0%, white 100%);
        border-bottom: 1px solid #e9ecef;
    }

    .form-group label {
        font-weight: 600;
        color: #495057;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 10px 15px;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
    }

    /* Button Styling */
    .btn-modern {
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .btn-modern::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-modern:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-modern i,
    .btn-modern svg {
        margin-right: 8px;
    }

    .btn-primary.btn-modern {
        background: var(--primary-gradient);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-primary.btn-modern:hover {
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        transform: translateY(-2px);
    }

    .btn-warning.btn-modern {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
    }

    .btn-warning.btn-modern:hover {
        box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        transform: translateY(-2px);
    }

    /* Table Container */
    .table-container {
        padding: 30px;
    }

    /* Modern Table Styling */
    #datatable {
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    #datatable thead th {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 15px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    #datatable thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    #datatable thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    #datatable tbody tr {
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    #datatable tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.15);
    }

    #datatable tbody td {
        padding: 15px;
        vertical-align: middle;
        border: none;
        font-size: 14px;
    }

    #datatable tbody tr td:first-child {
        border-radius: 10px 0 0 10px;
        font-weight: 700;
        color: #667eea;
    }

    #datatable tbody tr td:last-child {
        border-radius: 0 10px 10px 0;
    }

    /* Badge Styling */
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }

    .badge-status.pending {
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        color: #2d3436;
    }

    .badge-status.processing {
        background: var(--info-gradient);
        color: white;
    }

    .badge-status.completed {
        background: var(--success-gradient);
        color: white;
    }

    .badge-status.cancelled {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
    }

    .badge-status.delay {
        background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
        color: white;
    }

    /* Product List Styling */
    .product-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        padding: 6px 10px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 3px solid #667eea;
    }

    .product-item i {
        color: #667eea;
        margin-right: 8px;
    }

    /* Currency Styling */
    .currency {
        font-weight: 700;
        font-family: 'Courier New', monospace;
    }

    .currency.total {
        color: #667eea;
        font-size: 15px;
    }

    .currency.paid {
        color: #0ba360;
    }

    .currency.due {
        color: #ee5a6f;
    }

    /* DataTable Buttons */
    .dt-buttons {
        margin-bottom: 20px;
    }

    .dt-button {
        background: white !important;
        border: 2px solid #e9ecef !important;
        border-radius: 10px !important;
        padding: 8px 20px !important;
        margin-right: 10px !important;
        color: #495057 !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }

    .dt-button:hover {
        border-color: #667eea !important;
        color: #667eea !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2) !important;
    }

    /* No Data Styling */
    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #95a5a6;
    }

    .no-data i {
        font-size: 80px;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .no-data h2 {
        color: #636e72;
        font-size: 24px;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .report-header h3 {
            font-size: 20px;
        }

        .filter-section {
            padding: 20px;
        }

        .table-container {
            padding: 15px;
        }

        #datatable {
            font-size: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card report-card">
                <!-- Header -->
                <div class="report-header">
                    <h3 class="text-center">
                        <i class="fas fa-chart-line"></i>
                        Accessory Order Report
                    </h3>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    {!! Form::open(['route' => Request::segment(1) . '.accessoryOrderReportShow', 'method' => 'POST', 'class' => 'form']) !!}
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label for="start_date">
                                <i class="fas fa-calendar-alt"></i> Start Date *
                            </label>
                            {!! Form::date('start_date', $from ?: null, ['class' => 'form-control', 'id' => 'start_date', 'required']) !!}
                        </div>

                        <div class="form-group col-md-3">
                            <label for="end_date">
                                <i class="fas fa-calendar-check"></i> End Date *
                            </label>
                            {!! Form::date('end_date', $to ?: null, ['class' => 'form-control', 'id' => 'end_date', 'required']) !!}
                        </div>

                        <div class="form-group col-md-3">
                            <label for="delivery_status">
                                <i class="fas fa-shipping-fast"></i> Delivery Status
                            </label>
                            {!! Form::select('delivery_status', 
                                [
                                    'Pending' => 'Pending',
                                    'Delay' => 'Delay',
                                    'Processing' => 'Processing',
                                    'Completed' => 'Completed',
                                    'Cancelled' => 'Cancelled'
                                ], 
                                null, 
                                [
                                    'id' => 'delivery_status',
                                    'class' => 'form-control',
                                    'placeholder' => 'All Status'
                                ]) 
                            !!}
                        </div>

                        <div class="form-group col-md-1">
                            <label>&nbsp;</label>
                            <button type="submit" class="form-control btn btn-primary btn-modern">
                                <i class='fas fa-search'></i> Search
                            </button>
                        </div>

                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <a href="{{ url(Request::segment(1) . '/accessory-order-report') }}" 
                               class="form-control btn btn-warning btn-modern">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                    <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9z"/>
                                    <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5.002 5.002 0 0 0 8 3zM3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9H3.1z"/>
                                </svg>
                                Reset
                            </a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>

                <!-- Table Section -->
                <div class="table-container">
                    @if ($orders->isNotEmpty())
                        <div class="table-responsive">
                            <table id="datatable" class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Date</th>
                                        <th>Invoice</th>
                                        <th>Products</th>
                                        <th>Customer</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Paid</th>
                                        <th class="text-end">Due</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>
                                                <i class="far fa-calendar text-muted me-2"></i>
                                                {{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark" style="font-family: monospace;">
                                                    #{{ $order->invoice_no }}
                                                </span>
                                            </td>
                                            <td>
                                                @foreach ($order->orderDetail as $item)
                                                    <div class="product-item">
                                                        <i class="fas fa-cube"></i>
                                                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <div>
                                                    <i class="fas fa-user text-muted me-2"></i>
                                                    <strong>{{ $order->customer_name }}</strong>
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="fas fa-phone me-2"></i>
                                                    {{ $order->customer_phone }}
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark">{{ $order->total_quantity }}</span>
                                            </td>
                                            <td class="text-end currency total">৳{{ number_format($order->grand_total, 2) }}</td>
                                            <td class="text-end currency paid">৳{{ number_format($order->paid_amount, 2) }}</td>
                                            <td class="text-end currency due">৳{{ number_format($order->due_amount, 2) }}</td>
                                            <td class="text-center">
                                                <span class="badge-status {{ strtolower($order->delivery_status) }}">
                                                    {{ $order->delivery_status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Totals:</strong></td>
                                        <td class="text-end currency total">
                                            <strong>৳{{ number_format($orders->sum('grand_total'), 2) }}</strong>
                                        </td>
                                        <td class="text-end currency paid">
                                            <strong>৳{{ number_format($orders->sum('paid_amount'), 2) }}</strong>
                                        </td>
                                        <td class="text-end currency due">
                                            <strong>৳{{ number_format($orders->sum('due_amount'), 2) }}</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="no-data">
                            <i class="fas fa-inbox"></i>
                            <h2>No Data Found</h2>
                            <p>Try adjusting your filters to find what you're looking for.</p>
                        </div>
                    @endif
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
<script src="{{ asset('backend/assets/js/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('#datatable').DataTable({
        dom: 'Bfrtip',
        pageLength: 25,
        responsive: true,
        buttons: [
            {
                extend: 'csv',
                text: '<i class="fas fa-file-excel"></i> Excel',
                title: 'Accessory Order Report',
                className: 'btn-export',
                exportOptions: {
                    stripHtml: true,
                    columns: ':visible'
                }
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                title: 'Accessory Order Report',
                className: 'btn-export',
                exportOptions: {
                    columns: ':visible'
                },
                customize: function(doc) {
                    doc.styles.tableHeader = {
                        bold: true,
                        fontSize: 11,
                        color: 'white',
                        fillColor: '#667eea'
                    };
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> Print',
                className: 'btn-export',
                exportOptions: {
                    stripHtml: true,
                    columns: ':visible'
                },
                title: function() {
                    return "<div style='display:flex; align-items:center; justify-content:center;'>" +
                           "<div><img src='{{ url(Helper::setting()->logo) }}' style='width:100px;' /></div>" +
                           "<div style='margin-left: 20px;'>" +
                           "<h2>{{ Helper::setting()->company_name }}</h2>" +
                           "<p>{{ Helper::setting()->address }}</p>" +
                           "<h3 style='margin-top: 20px;'>Accessory Order Report</h3>" +
                           "</div></div>";
                }
            },
            {
                extend: 'colvis',
                text: '<i class="fas fa-columns"></i> Columns',
                className: 'btn-export'
            }
        ],
        language: {
            search: "Search:",
            searchPlaceholder: "Search orders...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ orders",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        }
    });
});
</script>
@endpush
