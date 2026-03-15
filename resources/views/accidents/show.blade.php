@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Accident Report #{{ $report->id }}</h1>
                        <p class="text-muted">View accident report details</p>
                    </div>
                    <a href="{{ route('accidents.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- Report Details -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Report Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Accident Type:</strong>
                                <span class="badge bg-info ms-2">{{ str_replace('_', ' ', ucfirst($report->accident_type)) }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Severity:</strong>
                                @php
                                    $severityColors = [
                                        'low' => 'success',
                                        'medium' => 'warning',
                                        'high' => 'danger',
                                        'critical' => 'dark'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $severityColors[$report->severity_level] ?? 'secondary' }} ms-2">
                                    {{ ucfirst($report->severity_level) }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'under_review' => 'info',
                                        'dispatched' => 'primary',
                                        'resolved' => 'success'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$report->status] ?? 'secondary' }} ms-2">
                                    {{ str_replace('_', ' ', ucfirst($report->status)) }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Reported By:</strong>
                                <span class="ms-2">{{ $report->reporter->name }}</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $report->description }}</p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Accident Date & Time:</strong>
                                <p class="mb-0">{{ $report->accident_date_time->format('F d, Y h:i A') }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Reported At:</strong>
                                <p class="mb-0">{{ $report->created_at->format('F d, Y h:i A') }}</p>
                            </div>
                        </div>

                        @if($report->location_text || ($report->latitude && $report->longitude))
                            <div class="mb-3">
                                <strong>Location:</strong>
                                @if($report->location_text)
                                    <p class="mb-1">{{ $report->location_text }}</p>
                                @endif
                                @if($report->latitude && $report->longitude)
                                    <p class="mb-0">
                                        <small class="text-muted">
                                            Coordinates: {{ $report->latitude }}, {{ $report->longitude }}
                                        </small>
                                    </p>
                                @endif
                            </div>
                        @endif

                        @if($report->photo_path)
                            <div class="mb-3">
                                <strong>Photo:</strong>
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $report->photo_path) }}" alt="Accident Photo" class="img-fluid rounded" style="max-height: 400px;">
                                </div>
                            </div>
                        @endif

                        @if($report->video_path)
                            <div class="mb-3">
                                <strong>Video:</strong>
                                <div class="mt-2">
                                    <video controls class="w-100 rounded" style="max-height: 400px;">
                                        <source src="{{ asset('storage/' . $report->video_path) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Clinical Review -->
                @if($report->clinicalReview)
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-user-md"></i> Clinical Review
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Reviewed By:</strong>
                                <span class="ms-2">{{ $report->clinicalReview->healthcareProfessional->name }}</span>
                                <small class="text-muted ms-2">
                                    ({{ $report->clinicalReview->created_at->format('M d, Y h:i A') }})
                                </small>
                            </div>
                            <div class="mb-3">
                                <strong>Clinical Statement:</strong>
                                <p class="mt-2">{{ $report->clinicalReview->clinical_statement }}</p>
                            </div>
                            <div>
                                <strong>Medical Guidance:</strong>
                                <p class="mt-2">{{ $report->clinicalReview->medical_guidance }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Emergency Dispatch -->
                @if($report->emergencyDispatch)
                    <div class="card mb-4">
                        <div class="card-header bg-danger text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-ambulance"></i> Emergency Dispatch
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Status:</strong>
                                    @php
                                        $dispatchStatusColors = [
                                            'pending' => 'warning',
                                            'dispatched' => 'primary',
                                            'on_the_way' => 'info',
                                            'arrived' => 'success',
                                            'resolved' => 'success'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $dispatchStatusColors[$report->emergencyDispatch->status] ?? 'secondary' }} ms-2">
                                        {{ str_replace('_', ' ', ucfirst($report->emergencyDispatch->status)) }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Dispatched By:</strong>
                                    <span class="ms-2">{{ $report->emergencyDispatch->dispatcher->name }}</span>
                                </div>
                            </div>
                            @if($report->emergencyDispatch->assignedTeamMember)
                                <div class="mb-3">
                                    <strong>Assigned Team Member:</strong>
                                    <span class="ms-2">{{ $report->emergencyDispatch->assignedTeamMember->name }}</span>
                                </div>
                            @endif
                            @if($report->emergencyDispatch->dispatched_at)
                                <div class="mb-3">
                                    <strong>Dispatched At:</strong>
                                    <span class="ms-2">{{ $report->emergencyDispatch->dispatched_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @endif
                            @if($report->emergencyDispatch->arrived_at)
                                <div class="mb-3">
                                    <strong>Arrived At:</strong>
                                    <span class="ms-2">{{ $report->emergencyDispatch->arrived_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @endif
                            @if($report->emergencyDispatch->resolved_at)
                                <div class="mb-3">
                                    <strong>Resolved At:</strong>
                                    <span class="ms-2">{{ $report->emergencyDispatch->resolved_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @endif
                            @if($report->emergencyDispatch->notes)
                                <div>
                                    <strong>Notes:</strong>
                                    <p class="mt-2">{{ $report->emergencyDispatch->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        @role(['admin', 'healthcare_professional'])
                            @if(!$report->clinicalReview)
                                <a href="{{ route('clinical-reviews.create', $report->id) }}" class="btn btn-info w-100 mb-2">
                                    <i class="fas fa-user-md"></i> Add Clinical Review
                                </a>
                            @endif
                        @endrole

                        @role(['admin', 'emergency_team'])
                            @if(!$report->emergencyDispatch)
                                <a href="{{ route('emergency-dispatches.create', $report->id) }}" class="btn btn-danger w-100 mb-2">
                                    <i class="fas fa-ambulance"></i> Dispatch Emergency
                                </a>
                            @endif
                        @endrole
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
