@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Report Accident</h1>
                <p class="text-muted">Submit a new accident report</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('accidents.store') }}" method="POST" enctype="multipart/form-data" id="accidentForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="accident_type" class="form-label">Accident Type <span class="text-danger">*</span></label>
                                    <select name="accident_type" id="accident_type" class="form-select @error('accident_type') is-invalid @enderror" required>
                                        <option value="">Select Accident Type</option>
                                        <option value="road_accident" {{ old('accident_type') == 'road_accident' ? 'selected' : '' }}>Road Accident</option>
                                        <option value="burns" {{ old('accident_type') == 'burns' ? 'selected' : '' }}>Burns</option>
                                        <option value="bleeding" {{ old('accident_type') == 'bleeding' ? 'selected' : '' }}>Bleeding</option>
                                        <option value="electric_shock" {{ old('accident_type') == 'electric_shock' ? 'selected' : '' }}>Electric Shock</option>
                                        <option value="fracture" {{ old('accident_type') == 'fracture' ? 'selected' : '' }}>Fracture</option>
                                        <option value="drowning" {{ old('accident_type') == 'drowning' ? 'selected' : '' }}>Drowning</option>
                                    </select>
                                    @error('accident_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="severity_level" class="form-label">Severity Level <span class="text-danger">*</span></label>
                                    <select name="severity_level" id="severity_level" class="form-select @error('severity_level') is-invalid @enderror" required>
                                        <option value="">Select Severity</option>
                                        <option value="low" {{ old('severity_level') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ old('severity_level') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ old('severity_level') == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="critical" {{ old('severity_level') == 'critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                    @error('severity_level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Provide detailed information about the accident.</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="accident_date_time" class="form-label">Accident Date & Time <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="accident_date_time" id="accident_date_time" 
                                           class="form-control @error('accident_date_time') is-invalid @enderror" 
                                           value="{{ old('accident_date_time', now()->format('Y-m-d\TH:i')) }}" required>
                                    @error('accident_date_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="location_text" class="form-label">Location (Text)</label>
                                    <input type="text" name="location_text" id="location_text" 
                                           class="form-control @error('location_text') is-invalid @enderror" 
                                           value="{{ old('location_text') }}" 
                                           placeholder="e.g., Highway 1, near Jimma City Center">
                                    @error('location_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="latitude" class="form-label">Latitude</label>
                                    <input type="number" step="any" name="latitude" id="latitude" 
                                           class="form-control @error('latitude') is-invalid @enderror" 
                                           value="{{ old('latitude') }}" 
                                           placeholder="e.g., 7.6667">
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="longitude" class="form-label">Longitude</label>
                                    <input type="number" step="any" name="longitude" id="longitude" 
                                           class="form-control @error('longitude') is-invalid @enderror" 
                                           value="{{ old('longitude') }}" 
                                           placeholder="e.g., 36.8333">
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="photo" class="form-label">Photo</label>
                                    <input type="file" name="photo" id="photo" 
                                           class="form-control @error('photo') is-invalid @enderror" 
                                           accept="image/jpeg,image/jpg,image/png,image/webp">
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Max size: 10MB. Formats: JPEG, PNG, WebP</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="video" class="form-label">Video</label>
                                    <input type="file" name="video" id="video" 
                                           class="form-control @error('video') is-invalid @enderror" 
                                           accept="video/mp4,video/avi,video/mov,video/webm">
                                    @error('video')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Max size: 50MB. Formats: MP4, AVI, MOV, WebM</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('accidents.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Submit Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Note: This form should be submitted via API endpoint
        // For now, we'll submit to the web route which will handle it
        document.getElementById('accidentForm').addEventListener('submit', function(e) {
            // Form will be submitted normally
        });
    </script>
@endpush
