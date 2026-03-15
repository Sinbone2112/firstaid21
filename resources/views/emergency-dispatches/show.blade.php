@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Emergency Dispatch #{{ $dispatch->id }}</h1>
                        <p class="text-muted">View dispatch details</p>
                    </div>
                    <a href="{{ route('emergency-dispatches.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Dispatch Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'dispatched' => 'primary',
                                        'on_the_way' => 'info',
                                        'arrived' => 'success',
                                        'resolved' => 'success'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$dispatch->status] ?? 'secondary' }} ms-2">
                                    {{ str_replace('_', ' ', ucfirst($dispatch->status)) }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Dispatched By:</strong>
                                <span class="ms-2">{{ $dispatch->dispatcher->name }}</span>
                            </div>
                        </div>

                        @if($dispatch->assignedTeamMember)
                            <div class="mb-3">
                                <strong>Assigned Team Member:</strong>
                                <span class="ms-2">{{ $dispatch->assignedTeamMember->name }}</span>
                            </div>
                        @endif

                        @if($dispatch->dispatched_at)
                            <div class="mb-3">
                                <strong>Dispatched At:</strong>
                                <span class="ms-2">{{ $dispatch->dispatched_at->format('F d, Y h:i A') }}</span>
                            </div>
                        @endif

                        @if($dispatch->arrived_at)
                            <div class="mb-3">
                                <strong>Arrived At:</strong>
                                <span class="ms-2">{{ $dispatch->arrived_at->format('F d, Y h:i A') }}</span>
                            </div>
                        @endif

                        @if($dispatch->resolved_at)
                            <div class="mb-3">
                                <strong>Resolved At:</strong>
                                <span class="ms-2">{{ $dispatch->resolved_at->format('F d, Y h:i A') }}</span>
                            </div>
                        @endif

                        @if($dispatch->notes)
                            <div>
                                <strong>Notes:</strong>
                                <p class="mt-2">{{ $dispatch->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                @role(['admin', 'emergency_team'])
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Update Status</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('emergency-dispatches.update-status', $dispatch->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="pending" {{ $dispatch->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="dispatched" {{ $dispatch->status === 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                        <option value="on_the_way" {{ $dispatch->status === 'on_the_way' ? 'selected' : '' }}>On The Way</option>
                                        <option value="arrived" {{ $dispatch->status === 'arrived' ? 'selected' : '' }}>Arrived</option>
                                        <option value="resolved" {{ $dispatch->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Add any notes about this status update...">{{ old('notes', $dispatch->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Optional: Add notes about this status update.</small>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Status
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endrole

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Related Accident Report</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('accidents.show', $dispatch->accidentReport->id) }}" class="btn btn-primary">
                            <i class="fas fa-eye"></i> View Accident Report #{{ $dispatch->accidentReport->id }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
