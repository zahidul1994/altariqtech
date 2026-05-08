@extends('backend.layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

    {{-- ===================== KPI STAT CARDS ===================== --}}
    <div class="row g-3 mb-4">

        {{-- Today Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px; background: linear-gradient(135deg,#667eea 0%,#764ba2 100%);">
                <div class="card-body text-white d-flex align-items-center gap-3 p-4">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:56px;height:56px;background:rgba(255,255,255,.18);">
                        <i class="ni ni-cart text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 small text-uppercase fw-semibold opacity-75">Today's Orders</p>
                        <h2 class="mb-0 fw-bold">{{ count($toadyOrders) }}</h2>
                        <p class="mb-0 small opacity-75">orders placed today</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Today Sale --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px; background: linear-gradient(135deg,#f093fb 0%,#f5576c 100%);">
                <div class="card-body text-white d-flex align-items-center gap-3 p-4">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:56px;height:56px;background:rgba(255,255,255,.18);">
                        <i class="ni ni-money-coins text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 small text-uppercase fw-semibold opacity-75">Today's Revenue</p>
                        <h2 class="mb-0 fw-bold">{{ Helper::setting()->currency_name }} {{ number_format($toadyOrders->sum('grand_total'), 2) }}</h2>
                        <p class="mb-0 small opacity-75">gross today</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Customers --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px; background: linear-gradient(135deg,#4facfe 0%,#00f2fe 100%);">
                <div class="card-body text-white d-flex align-items-center gap-3 p-4">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:56px;height:56px;background:rgba(255,255,255,.18);">
                        <i class="ni ni-single-02 text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 small text-uppercase fw-semibold opacity-75">Total Customers</p>
                        <h2 class="mb-0 fw-bold">{{ $totalCustomers }}</h2>
                        <p class="mb-0 small opacity-75">registered users</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px; background: linear-gradient(135deg,#43e97b 0%,#38f9d7 100%);">
                <div class="card-body text-white d-flex align-items-center gap-3 p-4">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:56px;height:56px;background:rgba(255,255,255,.18);">
                        <i class="ni ni-time-alarm text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 small text-uppercase fw-semibold opacity-75">Pending Orders</p>
                        <h2 class="mb-0 fw-bold">{{ $pendingOrders }}</h2>
                        <p class="mb-0 small opacity-75">awaiting payment</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Second row stats --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm p-3" style="border-radius:16px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                         style="width:48px;height:48px;background:#f0f4ff;">
                        <i class="ni ni-trophy text-primary" style="font-size:1.3rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small text-uppercase fw-semibold">Total Revenue (All Time)</p>
                        <h4 class="mb-0 fw-bold">{{ Helper::setting()->currency_name }} {{ number_format($totalRevenue, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm p-3" style="border-radius:16px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                         style="width:48px;height:48px;background:#fff3f5;">
                        <i class="ni ni-basket text-danger" style="font-size:1.3rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small text-uppercase fw-semibold">Total Orders (All Time)</p>
                        <h4 class="mb-0 fw-bold">{{ $totalOrders }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm p-3" style="border-radius:16px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                         style="width:48px;height:48px;background:#f0fff9;">
                        <i class="ni ni-chart-bar-32 text-success" style="font-size:1.3rem;"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small text-uppercase fw-semibold">Avg Order Value</p>
                        <h4 class="mb-0 fw-bold">{{ Helper::setting()->currency_name }} {{ $totalOrders > 0 ? number_format($totalRevenue / $totalOrders, 2) : '0.00' }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== ROW 1 CHARTS: Sales Overview + Weekly Orders ===================== --}}
    <div class="row g-3 mb-4">

        {{-- Sales Overview Line Chart --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                <div class="card-header border-0 pb-0 pt-3 px-4 bg-transparent">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Sales Overview</h6>
                            <p class="text-muted small mb-0">Daily revenue &amp; quantity sold</p>
                        </div>
                        <span class="badge" style="background:#eef2ff;color:#5e72e4;border-radius:8px;padding:6px 12px;font-size:.75rem;">All Time</span>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div style="position:relative;height:280px;">
                        <canvas id="chart-sales-overview"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Weekly Orders Bar Chart --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                <div class="card-header border-0 pb-0 pt-3 px-4 bg-transparent">
                    <div>
                        <h6 class="fw-bold mb-0">Weekly Orders</h6>
                        <p class="text-muted small mb-0">Last 7 days</p>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div style="position:relative;height:280px;">
                        <canvas id="chart-weekly-orders"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ===================== ROW 2 CHARTS: Monthly Revenue + Doughnut + Users ===================== --}}
    <div class="row g-3 mb-4">

        {{-- Monthly Revenue Bar Chart --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                <div class="card-header border-0 pb-0 pt-3 px-4 bg-transparent">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Monthly Revenue</h6>
                            <p class="text-muted small mb-0">Last 12 months</p>
                        </div>
                        <span class="badge" style="background:#fff3f5;color:#f5576c;border-radius:8px;padding:6px 12px;font-size:.75rem;">Bar Chart</span>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div style="position:relative;height:280px;">
                        <canvas id="chart-monthly-revenue"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment Method Pie + Order Status Doughnut side by side --}}
        <div class="col-lg-6">
            <div class="row g-3 h-100">
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                        <div class="card-header border-0 pb-0 pt-3 px-3 bg-transparent">
                            <h6 class="fw-bold mb-0" style="font-size:.85rem;">Order Status</h6>
                            <p class="text-muted mb-0" style="font-size:.72rem;">Payment breakdown</p>
                        </div>
                        <div class="card-body px-3 pb-3">
                            <div style="position:relative;height:200px;">
                                <canvas id="chart-order-status"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                        <div class="card-header border-0 pb-0 pt-3 px-3 bg-transparent">
                            <h6 class="fw-bold mb-0" style="font-size:.85rem;">Payment Methods</h6>
                            <p class="text-muted mb-0" style="font-size:.72rem;">Method breakdown</p>
                        </div>
                        <div class="card-body px-3 pb-3">
                            <div style="position:relative;height:200px;">
                                <canvas id="chart-payment-methods"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card border-0 shadow-sm" style="border-radius:16px;">
                        <div class="card-header border-0 pb-0 pt-3 px-4 bg-transparent">
                            <h6 class="fw-bold mb-0">New User Registrations</h6>
                            <p class="text-muted small mb-0">Last 6 months</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div style="position:relative;height:110px;">
                                <canvas id="chart-monthly-users"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ===================== ROW 3: Top Customers Table ===================== --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-header border-0 pb-0 pt-3 px-4 bg-transparent d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0">Top 5 Customers by Revenue</h6>
                        <p class="text-muted small mb-0">Highest spending customers</p>
                    </div>
                    <i class="ni ni-trophy text-warning" style="font-size:1.4rem;"></i>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead>
                                <tr style="border-bottom:1px solid #f0f0f0;">
                                    <th class="text-muted small fw-semibold text-uppercase ps-0">#</th>
                                    <th class="text-muted small fw-semibold text-uppercase">Customer</th>
                                    <th class="text-muted small fw-semibold text-uppercase">Orders</th>
                                    <th class="text-muted small fw-semibold text-uppercase">Total Revenue</th>
                                    <th class="text-muted small fw-semibold text-uppercase">Revenue Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topCustomers as $i => $cust)
                                <tr>
                                    <td class="ps-0 fw-bold text-muted">{{ $i + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                                 style="width:38px;height:38px;font-size:.9rem;
                                                 background: {{ ['#667eea','#f5576c','#4facfe','#43e97b','#f093fb'][$i] }};">
                                                {{ strtoupper(substr($cust->customer?->name ?? 'N', 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold">{{ $cust->customer?->name ?? 'Unknown' }}</p>
                                                <p class="mb-0 text-muted small">{{ $cust->customer?->email ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge rounded-pill text-bg-light fw-semibold">{{ $cust->order_count }}</span></td>
                                    <td class="fw-bold">{{ Helper::setting()->currency_name }} {{ number_format($cust->total_revenue, 2) }}</td>
                                    <td>
                                        @php $share = $totalRevenue > 0 ? ($cust->total_revenue / $totalRevenue) * 100 : 0; @endphp
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:6px;border-radius:99px;">
                                                <div class="progress-bar" role="progressbar"
                                                     style="width:{{ $share }}%;background: {{ ['#667eea','#f5576c','#4facfe','#43e97b','#f093fb'][$i] }};"
                                                     aria-valuenow="{{ $share }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="text-muted small fw-semibold" style="min-width:38px;">{{ number_format($share, 1) }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @if($topCustomers->isEmpty())
                                <tr><td colspan="5" class="text-center text-muted py-4">No customer data available.</td></tr>
                                @endif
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
<script src="{{ asset('backend/assets/js/plugins/chartjs.min.js') }}"></script>

<script>
// ── Shared data from Laravel ──────────────────────────────────────────────────
const currencyName = '{!! Helper::setting()->currency_name !!}';

const dates      = {!! json_encode($allOrders->pluck('date')) !!};
const quantities = {!! json_encode($allOrders->pluck('quantity')) !!};
const amounts    = {!! json_encode($allOrders->pluck('amount')) !!};

const monthlyLabels  = {!! json_encode($monthlyRevenue->pluck('month')) !!};
const monthlyRevData = {!! json_encode($monthlyRevenue->pluck('revenue')) !!};

const orderStatusLabels = {!! json_encode($orderStatusData->keys()) !!};
const orderStatusValues = {!! json_encode($orderStatusData->values()) !!};

const weeklyDays   = {!! json_encode($weeklyOrders->pluck('day')) !!};
const weeklyCounts = {!! json_encode($weeklyOrders->pluck('count')) !!};

const userMonths = {!! json_encode($monthlyUsers->pluck('month')) !!};
const userCounts = {!! json_encode($monthlyUsers->pluck('count')) !!};

const paymentLabels = {!! json_encode($paymentMethods->keys()) !!};
const paymentValues = {!! json_encode($paymentMethods->values()) !!};

// ── Helper: gradient fill ─────────────────────────────────────────────────────
function makeGradient(ctx, colorStart, colorEnd) {
    const g = ctx.createLinearGradient(0, 0, 0, 300);
    g.addColorStop(0,   colorStart);
    g.addColorStop(1,   colorEnd);
    return g;
}

// ── 1. Sales Overview (Line) ──────────────────────────────────────────────────
(function() {
    const ctx = document.getElementById('chart-sales-overview').getContext('2d');
    const g1  = makeGradient(ctx, 'rgba(94,114,228,.35)', 'rgba(94,114,228,.02)');
    const g2  = makeGradient(ctx, 'rgba(245,87,108,.3)',  'rgba(245,87,108,.02)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [
                {
                    label: 'Revenue (' + currencyName + ')',
                    data: amounts,
                    borderColor: '#5e72e4',
                    backgroundColor: g1,
                    tension: .4, fill: true, pointRadius: 3,
                    pointBackgroundColor: '#5e72e4', pointBorderColor: '#fff',
                    pointHoverRadius: 6, borderWidth: 2
                },
                {
                    label: 'Qty Sold',
                    data: quantities,
                    borderColor: '#f5576c',
                    backgroundColor: g2,
                    tension: .4, fill: true, pointRadius: 3,
                    pointBackgroundColor: '#f5576c', pointBorderColor: '#fff',
                    pointHoverRadius: 6, borderWidth: 2
                }
            ]
        },
        options: salesChartOptions()
    });
    function salesChartOptions() {
        return {
            responsive: true, maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: true, position: 'top', labels: { usePointStyle: true, font: { size: 11 } } },
                tooltip: { backgroundColor: 'rgba(0,0,0,.8)', padding: 12, borderColor: 'rgba(255,255,255,.2)', borderWidth: 1 }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)', borderDash: [5,5] }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 }, maxRotation: 40 } }
            }
        };
    }
})();

// ── 2. Weekly Orders (Bar) ────────────────────────────────────────────────────
(function() {
    const ctx = document.getElementById('chart-weekly-orders').getContext('2d');
    const g   = makeGradient(ctx, '#43e97b', '#38f9d7');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: weeklyDays,
            datasets: [{
                label: 'Orders',
                data: weeklyCounts,
                backgroundColor: g,
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 30
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: 'rgba(0,0,0,.8)', padding: 12 }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' }, ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 }, maxRotation: 40 } }
            }
        }
    });
})();

// ── 3. Monthly Revenue (Bar) ──────────────────────────────────────────────────
(function() {
    const ctx = document.getElementById('chart-monthly-revenue').getContext('2d');
    const g   = makeGradient(ctx, 'rgba(240,147,251,.9)', 'rgba(245,87,108,.7)');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Revenue (' + currencyName + ')',
                data: monthlyRevData,
                backgroundColor: g,
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 36
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,.8)', padding: 12,
                    callbacks: { label: ctx => currencyName + ' ' + ctx.parsed.y.toLocaleString() }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 }, maxRotation: 40 } }
            }
        }
    });
})();

// ── 4. Order Status Doughnut ──────────────────────────────────────────────────
(function() {
    const ctx = document.getElementById('chart-order-status').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: orderStatusLabels.length ? orderStatusLabels : ['No Data'],
            datasets: [{
                data: orderStatusValues.length ? orderStatusValues : [1],
                backgroundColor: ['#43e97b','#f5576c','#4facfe','#f093fb','#667eea'],
                borderWidth: 3, borderColor: '#fff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: {
                legend: { display: true, position: 'bottom', labels: { font: { size: 10 }, boxWidth: 12, padding: 10 } }
            }
        }
    });
})();

// ── 5. Payment Method Pie ─────────────────────────────────────────────────────
(function() {
    const ctx = document.getElementById('chart-payment-methods').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: paymentLabels.length ? paymentLabels : ['No Data'],
            datasets: [{
                data: paymentValues.length ? paymentValues : [1],
                backgroundColor: ['#667eea','#4facfe','#f5576c','#43e97b','#f093fb'],
                borderWidth: 3, borderColor: '#fff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: true, position: 'bottom', labels: { font: { size: 10 }, boxWidth: 12, padding: 10 } }
            }
        }
    });
})();

// ── 6. Monthly Users (Line) ───────────────────────────────────────────────────
(function() {
    const ctx = document.getElementById('chart-monthly-users').getContext('2d');
    const g   = makeGradient(ctx, 'rgba(79,172,254,.4)', 'rgba(0,242,254,.05)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: userMonths,
            datasets: [{
                label: 'New Users',
                data: userCounts,
                borderColor: '#4facfe',
                backgroundColor: g,
                tension: .4, fill: true, pointRadius: 4,
                pointBackgroundColor: '#4facfe', pointBorderColor: '#fff',
                pointHoverRadius: 6, borderWidth: 2
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: 'rgba(0,0,0,.8)', padding: 10 }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' }, ticks: { color: '#94a3b8', font: { size: 10 }, precision: 0 } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 } } }
            }
        }
    });
})();
</script>
@endpush
