@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Response Performance</h1>
                        <p class="text-muted">Emergency response time and performance metrics</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('reports.response-performance') }}" class="row g-3">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" 
                                       class="form-control" 
                                       value="{{ $period['start_date'] }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" 
                                       class="form-control" 
                                       value="{{ $period['end_date'] }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Metrics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Avg Response Time</h6>
                                <h3 class="mb-0">{{ number_format($average_response_time_minutes, 1) }}</h3>
                                <small class="text-muted">minutes</small>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Avg Resolution Time</h6>
                                <h3 class="mb-0">{{ number_format($average_resolution_time_minutes, 1) }}</h3>
                                <small class="text-muted">minutes</small>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Fastest Response</h6>
                                <h3 class="mb-0">{{ $fastest_response_minutes }}</h3>
                                <small class="text-muted">minutes</small>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-bolt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Slowest Response</h6>
                                <h3 class="mb-0">{{ $slowest_response_minutes }}</h3>
                                <small class="text-muted">minutes</small>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-hourglass-half fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Dispatches -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Total Dispatches</h5>
                                <p class="text-muted mb-0">Total emergency dispatches in the selected period</p>
                            </div>
                            <div>
                                <h2 class="mb-0 text-primary">{{ $total_dispatches }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance by Status -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Performance by Status</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="statusChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Status Breakdown</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th class="text-end">Count</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = array_sum($performance_by_status);
                                    @endphp
                                    @foreach($performance_by_status as $status => $count)
                                        <tr>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'dispatched' => 'primary',
                                                        'on_the_way' => 'info',
                                                        'arrived' => 'success',
                                                        'resolved' => 'success'
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statusColors[$status] ?? 'secondary' }}">
                                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                                </span>
                                            </td>
                                            <td class="text-end">{{ $count }}</td>
                                            <td class="text-end">{{ $total > 0 ? number_format(($count / $total) * 100, 1) : 0 }}%</td>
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

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Performance by Status Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusData = @json(array_values($performance_by_status));
            const statusLabels = @json(array_keys($performance_by_status));
            
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels.map(label => label.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())),
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#ffc107', '#0d6efd', '#0dcaf0', '#198754']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    </script>
@endpush
