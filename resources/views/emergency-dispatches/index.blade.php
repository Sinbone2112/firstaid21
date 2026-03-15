@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Emergency Dispatches</h1>
                <p class="text-muted">Manage emergency response dispatches</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        @if($dispatches->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Dispatch ID</th>
                                            <th>Report ID</th>
                                            <th>Status</th>
                                            <th>Assigned To</th>
                                            <th>Dispatched At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dispatches as $dispatch)
                                            <tr>
                                                <td>#{{ $dispatch->id }}</td>
                                                <td>
                                                    <a href="{{ route('accidents.show', $dispatch->accident_report_id) }}">
                                                        #{{ $dispatch->accident_report_id }}
                                                    </a>
                                                </td>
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
                                                    <span class="badge bg-{{ $statusColors[$dispatch->status] ?? 'secondary' }}">
                                                        {{ str_replace('_', ' ', ucfirst($dispatch->status)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $dispatch->assignedTeamMember ? $dispatch->assignedTeamMember->name : 'Unassigned' }}
                                                </td>
                                                <td>
                                                    {{ $dispatch->dispatched_at ? $dispatch->dispatched_at->format('M d, Y H:i') : 'N/A' }}
                                                </td>
                                                <td>
                                                    <a href="{{ route('emergency-dispatches.show', $dispatch->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                {{ $dispatches->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-ambulance fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No emergency dispatches found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
