@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">Incident Map</h1>
                <p class="text-muted">Interactive map showing all accident locations</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Accident Locations</h5>
                    </div>
                    <div class="card-body">
                        <div id="incidentMap" style="height: 600px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // This would integrate with a mapping library like Leaflet or Google Maps
        // For now, it's a placeholder
        document.getElementById('incidentMap').innerHTML = '<p class="text-center text-muted py-5">Interactive map will be implemented here. Data available via API: /api/reports/incident-heatmap</p>';
    </script>
@endpush
