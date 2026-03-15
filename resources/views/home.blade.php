@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Dashboard</h1>
                <p class="text-muted">Overview of accident reports and emergency responses</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Reports</h6>
                                <h3 class="mb-0">{{ $totalReports }}</h3>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-file-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Active Emergencies</h6>
                                <h3 class="mb-0 text-warning">{{ $activeEmergencies }}</h3>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Resolved Incidents</h6>
                                <h3 class="mb-0 text-success">{{ $resolvedIncidents }}</h3>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Recent Reports (7 days)</h6>
                                <h3 class="mb-0">{{ $recentReports }}</h3>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-clock fa-2x"></i>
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
                        <h5 class="card-title mb-0">Reports by Severity</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="severityChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Reports by Accident Type</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="typeChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Reports Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Accident Reports</h5>
                    </div>
                    <div class="card-body">
                        @if($recentReportsList->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Type</th>
                                            <th>Severity</th>
                                            <th>Status</th>
                                            <th>Reporter</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentReportsList as $report)
                                            <tr>
                                                <td>#{{ $report->id }}</td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ str_replace('_', ' ', ucfirst($report->accident_type)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $severityColors = [
                                                            'low' => 'success',
                                                            'medium' => 'warning',
                                                            'high' => 'danger',
                                                            'critical' => 'dark'
                                                        ];
                                                    @endphp
                                                    <span class="badge bg-{{ $severityColors[$report->severity_level] ?? 'secondary' }}">
                                                        {{ ucfirst($report->severity_level) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $statusColors = [
                                                            'pending' => 'warning',
                                                            'under_review' => 'info',
                                                            'dispatched' => 'primary',
                                                            'resolved' => 'success'
                                                        ];
                                                    @endphp
                                                    <span class="badge bg-{{ $statusColors[$report->status] ?? 'secondary' }}">
                                                        {{ str_replace('_', ' ', ucfirst($report->status)) }}
                                                    </span>
                                                </td>
                                                <td>{{ $report->reporter->name }}</td>
                                                <td>{{ $report->created_at->format('M d, Y H:i') }}</td>
                                                <td>
                                                    <a href="{{ route('accidents.show', $report->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center py-4">No recent reports found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Severity Chart
        const severityCtx = document.getElementById('severityChart');
        if (severityCtx) {
            new Chart(severityCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Low', 'Medium', 'High', 'Critical'],
                    datasets: [{
                        data: [
                            {{ $reportsBySeverity['low'] ?? 0 }},
                            {{ $reportsBySeverity['medium'] ?? 0 }},
                            {{ $reportsBySeverity['high'] ?? 0 }},
                            {{ $reportsBySeverity['critical'] ?? 0 }}
                        ],
                        backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#343a40']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // Type Chart
        const typeCtx = document.getElementById('typeChart');
        if (typeCtx) {
            const typeLabels = @json(array_keys($reportsByType));
            const typeData = @json(array_values($reportsByType));
            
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
    </script>
@endpush
