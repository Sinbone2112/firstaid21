@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Add Clinical Review</h1>
                <p class="text-muted">Review accident report #{{ $accidentReport->id }}</p>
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
                        <form action="{{ route('clinical-reviews.store', $accidentReport->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="clinical_statement" class="form-label">Clinical Statement <span class="text-danger">*</span></label>
                                <textarea name="clinical_statement" id="clinical_statement" 
                                          class="form-control @error('clinical_statement') is-invalid @enderror" 
                                          rows="6" required>{{ old('clinical_statement') }}</textarea>
                                @error('clinical_statement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Provide your clinical assessment of the situation.</small>
                            </div>

                            <div class="mb-3">
                                <label for="medical_guidance" class="form-label">Medical Guidance <span class="text-danger">*</span></label>
                                <textarea name="medical_guidance" id="medical_guidance" 
                                          class="form-control @error('medical_guidance') is-invalid @enderror" 
                                          rows="6" required>{{ old('medical_guidance') }}</textarea>
                                @error('medical_guidance')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Provide step-by-step medical guidance and recommendations.</small>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('clinical-reviews.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Submit Review
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
