@extends('backend.layouts.master')
@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card  mb-4">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Today' Order
                                            </p>
                                            <h5 class="font-weight-bolder">
                                                {{ count($toadyOrders) }}
                                            </h5>
                                            <p class="mb-0">
                                                <span class="text-success text-sm font-weight-bolder"></span>
                                               
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                                            <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card  mb-4">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Today's Sale
                                            </p>
                                            <h5 class="font-weight-bolder">
                                               {{ 'BDT' . number_format($toadyOrders->sum('grand_total'), 2) }}
                                            </h5>
                                            <p class="mb-0">
                                                <span class="text-success text-sm font-weight-bolder"></span>
                                            
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                                            <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card  mb-4">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Today Quantity</p>
                                            <h5 class="font-weight-bolder">
                                                {{ $toadyOrders->sum('total_quantity') }}
                                            </h5>
                                            <p class="mb-0">
                                                <span class="text-danger text-sm font-weight-bolder"></span>
                                                
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                                            <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card  mb-4">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Sales</p>
                                            <h5 class="font-weight-bolder">
                                                {{ 'BDT' . number_format($toadyOrders->sum('grand_total'), 2) }}
                                            </h5>
                                            <p class="mb-0">
                                                <span class="text-success text-sm font-weight-bolder"></span>
                                               
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                            <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 mb-4 mb-lg-0">
                <div class="card z-index-2 h-100">
                    <div class="card-header pb-0 pt-3 bg-transparent">
                        <h6 class="text-capitalize">Sales overview</h6>
                        <p class="text-sm mb-0">
                            <i class="fa fa-arrow-up text-success"></i>
                            <span class="font-weight-bold">4% more</span> in 2021
                        </p>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart">
                            <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="row mt-4">
            <div class="col-12 col-md-12 mb-4 mb-md-0">
          <div class="card">
            <div class="card-header pb-0">
              <h6>Today Delay Order List  table</h6>
              <p class="text-sm">
                <i class="fa fa-arrow-up text-success"></i>
                <span class="font-weight-bold">{{ count($toadyDelayOrders) }}</span> Today Delay Orders.
              </p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive">
              <table class="table align-items-center mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Invoice No</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                    <th class="text-secondary opacity-7">Action</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($toadyDelayOrders as $order)
                  <tr>
                     <td class="align-middle">
                     {{ $order->date }}
                    </td>
                    <td>
                      <div class="d-flex px-2 py-1">
                        <div>
                         {{$order->invoice_no}}
                        </div>
                        
                      </div>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">{{$order->customer_name}}</p>
                      <p class="text-xs text-secondary mb-0">{{$order->customer_phone}}</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                      <span class="badge badge-sm badge-success">{{$order->total_quantity}}</span>
                    </td>
                    <td class="align-middle text-center">
                      <span class="text-secondary text-xs font-weight-bold">{{$order->grand_total}}</span>
                    </td>
                   <td>
                    <a href="{{ url(request()->segment(1) . '/delay-order') }}" class="btn btn-info btn-sm" title="View Details"><i class="fa fa-eye"></i> View</a>
                   </td>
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


@endsection
@push('js')
   
    <!-- Kanban scripts -->
    <script src="{{ asset('backend/assets/js/plugins/dragula/dragula.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/jkanban/jkanban.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/chartjs.min.js') }}"></script>
 
    <script>
        var ctx1 = document.getElementById("chart-line").getContext("2d");

        var gradientStroke1 = ctx1.createLinearGradient(0, 230, 0, 50);
        gradientStroke1.addColorStop(1, 'rgba(94, 114, 228, 0.2)');
        gradientStroke1.addColorStop(0.2, 'rgba(94, 114, 228, 0.0)');
        gradientStroke1.addColorStop(0, 'rgba(94, 114, 228, 0)');

        var gradientStroke2 = ctx1.createLinearGradient(0, 230, 0, 50);
        gradientStroke2.addColorStop(1, 'rgba(72, 219, 251, 0.2)');
        gradientStroke2.addColorStop(0.2, 'rgba(72, 219, 251, 0.0)');
        gradientStroke2.addColorStop(0, 'rgba(72, 219, 251, 0)');

        // Get data from Laravel controller
        var dates = {!! json_encode($allOrders->pluck('date')) !!};
        var quantities = {!! json_encode($allOrders->pluck('quantity')) !!};
        var amounts = {!! json_encode($allOrders->pluck('amount')) !!};

        new Chart(ctx1, {
            type: "line",
            data: {
                labels: dates,
                datasets: [{
                    label: "Sales Amount (BDT)",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 2,
                    pointBackgroundColor: "#5e72e4",
                    pointBorderColor: "#fff",
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#5e72e4",
                    pointHoverBorderColor: "#fff",
                    pointHoverBorderWidth: 2,
                    borderColor: "#5e72e4",
                    backgroundColor: gradientStroke1,
                    borderWidth: 3,
                    fill: true,
                    data: amounts,
                    maxBarThickness: 6
                }, {
                    label: "Quantity Sold",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 2,
                    pointBackgroundColor: "#48dbfb",
                    pointBorderColor: "#fff",
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#48dbfb",
                    pointHoverBorderColor: "#fff",
                    pointHoverBorderWidth: 2,
                    borderColor: "#48dbfb",
                    backgroundColor: gradientStroke2,
                    borderWidth: 3,
                    fill: true,
                    data: quantities,
                    maxBarThickness: 6
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#6c757d',
                            font: {
                                size: 12,
                                family: "Open Sans",
                                weight: '600'
                            },
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 12,
                        displayColors: true,
                        borderColor: 'rgba(255, 255, 255, 0.2)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    if (context.datasetIndex === 0) {
                                        label += 'BDT ' + context.parsed.y.toLocaleString();
                                    } else {
                                        label += context.parsed.y.toLocaleString() + ' units';
                                    }
                                }
                                return label;
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: true,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5],
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#6c757d',
                            font: {
                                size: 11,
                                family: "Open Sans",
                                style: 'normal',
                                lineHeight: 2
                            },
                            callback: function(value, index, values) {
                                return 'BDT ' + value.toLocaleString();
                            }
                        },
                        beginAtZero: true
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            color: '#6c757d',
                            padding: 10,
                            font: {
                                size: 11,
                                family: "Open Sans",
                                style: 'normal',
                                lineHeight: 2
                            },
                            maxRotation: 45,
                            minRotation: 0
                        }
                    },
                },
            },
        });
    </script>
@endpush
