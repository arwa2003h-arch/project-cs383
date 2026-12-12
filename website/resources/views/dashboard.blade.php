@extends('layouts.app')

@section('title')
    {{ __('dashboard.title') }}
@endsection

@section('content')
    <h1 class="h3 mb-4">{{ __('dashboard.title') }}</h1>

    
    <div class="row">
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-0 border-start border-4 border-primary shadow-sm h-100">
                <div class="card-body">
                    <div class="small fw-bold text-primary mb-1">{{ __('dashboard.total_orders') }}</div>
                    <div class="h4 mb-0 fw-bold">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-0 border-start border-4 border-success shadow-sm h-100">
                <div class="card-body">
                    <div class="small fw-bold text-success mb-1">{{ __('dashboard.total_customers') }}</div>
                    <div class="h4 mb-0 fw-bold">{{ $totalCustomers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-0 border-start border-4 border-warning shadow-sm h-100">
                <div class="card-body">
                    <div class="small fw-bold text-warning mb-1">{{ __('dashboard.pending_orders') }}</div>
                    <div class="h4 mb-0 fw-bold">{{ $byStatus['Pending'] ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-0 border-start border-4 border-info shadow-sm h-100">
                <div class="card-body">
                    <div class="small fw-bold text-info mb-1">{{ __('dashboard.ready_orders') }}</div>
                    <div class="h4 mb-0 fw-bold">{{ $byStatus['Ready for Pickup'] ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    @if (count($byStatus) > 0)
        <div class="row">
            {{-- graph --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-primary">{{ __('dashboard.orders_by_status') }}</div>
                    <div class="card-body">
                        <canvas id="statusChart" role="img" aria-label="{{ __('dashboard.orders_by_status') }}"></canvas>
                    </div>
                </div>
            </div>

            {{-- statistical report --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-primary">{{ __('dashboard.report') }}</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('dashboard.status') }}</th>
                                    <th>{{ __('dashboard.count') }}</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($byStatus as $status => $count)
                                    <tr>
                                        <td>{{ __('dashboard.' . $status) }}</td>
                                        <td>{{ $count }}</td>
                                        <td>{{ $totalOrders > 0 ? round($count / $totalOrders * 100) : 0 }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart.js (the chart library used in the Lab 09 template) --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            new Chart(document.getElementById('statusChart'), {
                type: 'bar',
                data: {
                    labels: [
                        @foreach ($byStatus as $status => $count)
                            '{{ __('dashboard.' . $status) }}',
                        @endforeach
                    ],
                    datasets: [{
                        label: '{{ __('dashboard.orders') }}',
                        data: [
                            @foreach ($byStatus as $status => $count)
                                {{ $count }},
                            @endforeach
                        ],
                        backgroundColor: '#0dcaf0'
                    }]
                },
                options: {
                    plugins: { legend: { display: false } }
                }
            });
        </script>
    @else
        <div class="alert alert-info">{{ __('dashboard.no_data') }}</div>
    @endif
@endsection