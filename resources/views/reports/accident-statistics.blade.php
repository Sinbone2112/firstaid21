@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Accident Statistics</h1>
                        <p class="text-muted">Comprehensive accident report analytics</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('reports.accident-statistics') }}" class="row g-3">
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

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Reports</h6>
                                <h3 class="mb-0">{{ $total_reports }}</h3>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-file-alt fa-2x"></i>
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
                                <h6 class="text-muted mb-2">By Type</h6>
                                <h3 class="mb-0">{{ count($reports_by_type) }}</h3>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-list fa-2x"></i>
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
                                <h6 class="text-muted mb-2">By Severity</h6>
                                <h3 class="mb-0">{{ count($reports_by_severity) }}</h3>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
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
                                <h6 class="text-muted mb-2">By Status</h6>
                                <h3 class="mb-0">{{ count($reports_by_status) }}</h3>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-chart-pie fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reports by Accident Type</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="typeChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reports by Severity</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="severityChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reports by Status</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="statusChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daily Trend</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="trendChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Tables -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reports by Type</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th class="text-end">Count</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = array_sum($reports_by_type);
                                    @endphp
                                    @foreach($reports_by_type as $type => $count)
                                        <tr>
                                            <td>{{ str_replace('_', ' ', ucfirst($type)) }}</td>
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
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reports by Severity</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Severity</th>
                                        <th class="text-end">Count</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = array_sum($reports_by_severity);
                                    @endphp
                                    @foreach($reports_by_severity as $severity => $count)
                                        <tr>
                                            <td>
                                                @php
                                                    $severityColors = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger', 'critical' => 'dark'];
                                                @endphp
                                                <span class="badge bg-{{ $severityColors[$severity] ?? 'secondary' }}">
                                                    {{ ucfirst($severity) }}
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
        // Reports by Type Chart
        const typeCtx = document.getElementById('typeChart');
        if (typeCtx) {
            const typeData = @json(array_values($reports_by_type));
            const typeLabels = @json(array_keys($reports_by_type));
            
            new Chart(typeCtx, {
                type: 'bar',
                data: {
                    labels: typeLabels.map(label => label.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())),
                    datasets: [{
                        label: 'Reports',
                        data: typeData,
                        backgroundColor: '#0d6efd'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Reports by Severity Chart
        const severityCtx = document.getElementById('severityChart');
        if (severityCtx) {
            const severityData = @json(array_values($reports_by_severity));
            const severityLabels = @json(array_keys($reports_by_severity));
            
            new Chart(severityCtx, {
                type: 'doughnut',
                data: {
                    labels: severityLabels.map(label => ucfirst(label)),
                    datasets: [{
                        data: severityData,
                        backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#343a40']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // Reports by Status Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusData = @json(array_values($reports_by_status));
            const statusLabels = @json(array_keys($reports_by_status));
            
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: statusLabels.map(label => label.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())),
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#ffc107', '#0dcaf0', '#0d6efd', '#198754']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // Daily Trend Chart
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            const trendData = @json($daily_trend);
            const dates = Object.keys(trendData);
            const counts = Object.values(trendData);
            
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Reports',
                        data: counts,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        function ucfirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>
@endpush
