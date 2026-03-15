@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Create Emergency Dispatch</h1>
                <p class="text-muted">Dispatch emergency team for accident report #{{ $accidentReport->id }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Accident Report Details</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Type:</strong> {{ str_replace('_', ' ', ucfirst($accidentReport->accident_type)) }}</p>
                        <p><strong>Severity:</strong> {{ ucfirst($accidentReport->severity_level) }}</p>
                        <p><strong>Description:</strong> {{ $accidentReport->description }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('emergency-dispatches.store', $accidentReport->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="assigned_team_member_id" class="form-label">Assign Team Member</label>
                                <select name="assigned_team_member_id" id="assigned_team_member_id" class="form-select">
                                    <option value="">Unassigned</option>
                                    @foreach($emergencyTeamMembers as $member)
                                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea name="notes" id="notes" class="form-control" rows="4" placeholder="Add any additional notes or instructions...">{{ old('notes') }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('accidents.show', $accidentReport->id) }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-ambulance"></i> Dispatch Emergency
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
