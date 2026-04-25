@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Accident Reports</h1>
                        <p class="text-muted">View and manage accident reports</p>
                    </div>
                    {{-- @can('create_accident_reports')
                        <a href="{{ route('accidents.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Report Accident
                        </a>
                    @endcan --}}
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('accidents.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="dispatched" {{ request('status') == 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Accident Type</label>
                                <select name="accident_type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="road_accident" {{ request('accident_type') == 'road_accident' ? 'selected' : '' }}>Road Accident</option>
                                    <option value="burns" {{ request('accident_type') == 'burns' ? 'selected' : '' }}>Burns</option>
                                    <option value="bleeding" {{ request('accident_type') == 'bleeding' ? 'selected' : '' }}>Bleeding</option>
                                    <option value="electric_shock" {{ request('accident_type') == 'electric_shock' ? 'selected' : '' }}>Electric Shock</option>
                                    <option value="fracture" {{ request('accident_type') == 'fracture' ? 'selected' : '' }}>Fracture</option>
                                    <option value="drowning" {{ request('accident_type') == 'drowning' ? 'selected' : '' }}>Drowning</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Severity</label>
                                <select name="severity_level" class="form-select">
                                    <option value="">All Severities</option>
                                    <option value="low" {{ request('severity_level') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ request('severity_level') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ request('severity_level') == 'high' ? 'selected' : '' }}>High</option>
                                    <option value="critical" {{ request('severity_level') == 'critical' ? 'selected' : '' }}>Critical</option>
                                </select>
                            </div>
                            <div class="col-md-3">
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

        <!-- Reports Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        @if($reports->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Type</th>
                                            <th>Severity</th>
                                            <th>Status</th>
                                            <th>Reporter</th>
                                            <th>Location</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reports as $report)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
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
                                                <td>
                                                    @if($report->location_text)
                                                        <small>{{ Str::limit($report->location_text, 30) }}</small>
                                                    @else
                                                        <small class="text-muted">N/A</small>
                                                    @endif
                                                </td>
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
                            <div class="card-footer">
                                {{ $reports->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No accident reports found.</p>
                                @can('create_accident_reports')
                                    <a href="{{ route('accidents.create') }}" class="btn btn-primary mt-3">
                                        <i class="fas fa-plus"></i> Report First Accident
                                    </a>
                                @endcan
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
