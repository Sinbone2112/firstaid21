@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Clinical Reviews</h1>
                <p class="text-muted">Review accident reports and provide clinical guidance</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        @if($reports->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Report ID</th>
                                            <th>Type</th>
                                            <th>Severity</th>
                                            <th>Reporter</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reports as $report)
                                            <tr>
                                                <td>#{{ $report->id }}</td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ str_replace('_', ' ', ucfirst($report->accident_type)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $severityColors = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger', 'critical' => 'dark'];
                                                    @endphp
                                                    <span class="badge bg-{{ $severityColors[$report->severity_level] ?? 'secondary' }}">
                                                        {{ ucfirst($report->severity_level) }}
                                                    </span>
                                                </td>
                                                <td>{{ $report->reporter->name }}</td>
                                                <td>{{ $report->created_at->format('M d, Y H:i') }}</td>
                                                <td>
                                                    <a href="{{ route('accidents.show', $report->id) }}" class="btn btn-sm btn-primary me-1">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <a href="{{ route('clinical-reviews.create', $report->id) }}" class="btn btn-sm btn-success">
                                                        <i class="fas fa-plus"></i> Review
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
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <p class="text-muted">All accident reports have been reviewed.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
