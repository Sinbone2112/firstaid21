@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Incident Heatmap</h1>
                        <p class="text-muted">Geographic visualization of accident incidents</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('reports.incident-heatmap') }}" class="row g-3">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" 
                                       class="form-control" 
                                       value="{{ $period['start_date'] }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" 
                                       class="form-control" 
                                       value="{{ $period['end_date'] }}" required>
                            </div>
                            <div class="col-md-4">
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

        <!-- Map Container -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Incident Locations</h5>
                    </div>
                    <div class="card-body p-0">
                        <div id="map" style="height: 600px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Heatmap Data Table -->
        @if(count($heatmap_data) > 0)
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Incident Locations Data</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Latitude</th>
                                            <th>Longitude</th>
                                            <th>Accident Type</th>
                                            <th>Severity</th>
                                            <th class="text-end">Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($heatmap_data as $location)
                                            <tr>
                                                <td>{{ $location['latitude'] }}</td>
                                                <td>{{ $location['longitude'] }}</td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ str_replace('_', ' ', ucfirst($location['accident_type'])) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $severityColors = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger', 'critical' => 'dark'];
                                                    @endphp
                                                    <span class="badge bg-{{ $severityColors[$location['severity_level']] ?? 'secondary' }}">
                                                        {{ ucfirst($location['severity_level']) }}
                                                    </span>
                                                </td>
                                                <td class="text-end">{{ $location['count'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No incident locations found for the selected period.</p>
                            <p class="text-muted">Make sure accident reports have latitude and longitude coordinates.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Heatmap Plugin -->
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
    
    <script>
        const heatmapData = @json($heatmap_data);
        
        // Initialize map centered on Jimma, Ethiopia (default location)
        const map = L.map('map').setView([7.6667, 36.8333], 12);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Prepare heatmap data
        if (heatmapData.length > 0) {
            const heatPoints = heatmapData.map(item => {
                // Weight based on count and severity
                let weight = item.count;
                if (item.severity_level === 'critical') weight *= 3;
                else if (item.severity_level === 'high') weight *= 2;
                else if (item.severity_level === 'medium') weight *= 1.5;
                
                return [item.latitude, item.longitude, weight];
            });
            
            // Add heatmap layer
            L.heatLayer(heatPoints, {
                radius: 25,
                blur: 15,
                maxZoom: 17,
                gradient: {
                    0.0: 'blue',
                    0.5: 'yellow',
                    1.0: 'red'
                }
            }).addTo(map);
            
            // Add markers for each location
            heatmapData.forEach(item => {
                const marker = L.marker([item.latitude, item.longitude]).addTo(map);
                marker.bindPopup(`
                    <strong>${item.count} incident(s)</strong><br>
                    Type: ${item.accident_type.replace('_', ' ')}<br>
                    Severity: ${item.severity_level}<br>
                    Location: ${item.latitude}, ${item.longitude}
                `);
            });
            
            // Fit map to show all markers
            const group = new L.featureGroup(heatmapData.map(item => 
                L.marker([item.latitude, item.longitude])
            ));
            map.fitBounds(group.getBounds().pad(0.1));
        } else {
            // Show message if no data
            L.popup()
                .setLatLng([7.6667, 36.8333])
                .setContent('No incident data available for the selected period.')
                .openOn(map);
        }
    </script>
@endpush
