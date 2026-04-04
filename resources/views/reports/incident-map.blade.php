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
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        (async function initIncidentMap() {
            const container = document.getElementById('incidentMap');
            const defaultCenter = [7.6667, 36.8333]; // Jimma, Ethiopia

            // Initialize map
            const map = L.map(container).setView(defaultCenter, 12);

            // Base layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            try {
                // Use web route (session-auth) instead of API route (token-auth)
                const res = await fetch('/reports/incident-heatmap', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Failed to load incidents');
                const payload = await res.json();
                const data = payload && payload.data && Array.isArray(payload.data.heatmap_data)
                    ? payload.data.heatmap_data
                    : [];
                    console.log(data);

                if (!Array.isArray(data) || data.length === 0) {
                    // Fallback: fetch latest N incidents with coordinates
                    const fallbackRes = await fetch('/reports/incident-latest?limit=200', { headers: { 'Accept': 'application/json' } });
                    if (fallbackRes.ok) {
                        const fallbackPayload = await fallbackRes.json();
                        const fallbackData = fallbackPayload && fallbackPayload.data && Array.isArray(fallbackPayload.data.heatmap_data)
                            ? fallbackPayload.data.heatmap_data
                            : [];
                        if (fallbackData.length > 0) {
                            renderMarkers(fallbackData, map);
                            return;
                        }
                    }
                    L.popup()
                        .setLatLng(defaultCenter)
                        .setContent('No incident data available.')
                        .openOn(map);
                    return;
                }

                renderMarkers(data, map);
            } catch (e) {
                container.innerHTML = '<p class="text-center text-muted py-5">Failed to load incidents. Please try again.</p>';
                // Optionally, log error
                // console.error(e);
            }

            function renderMarkers(data, map) {
                const bounds = L.latLngBounds();
                data.forEach(item => {
                    if (item.latitude == null || item.longitude == null) return;
                    const latLng = [Number(item.latitude), Number(item.longitude)];
                    const marker = L.marker(latLng).addTo(map);
                    const type = String(item.accident_type || '').replace(/_/g, ' ');
                    const severity = String(item.severity_level || '');
                    const count = item.count ?? 1;
                    marker.bindPopup(`
                        <div>
                            <strong>${count} incident(s)</strong><br>
                            Type: ${type}<br>
                            Severity: ${severity}<br>
                            Location: ${latLng[0]}, ${latLng[1]}
                        </div>
                    `);
                    bounds.extend(latLng);
                });
                if (bounds.isValid()) {
                    map.fitBounds(bounds.pad(0.1));
                }
            }
        })();
    </script>
@endpush
