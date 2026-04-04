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
    <link href="https://api.mapbox.com/mapbox-gl-js/v3.2.0/mapbox-gl.css" rel="stylesheet" />
    <script src="https://api.mapbox.com/mapbox-gl-js/v3.2.0/mapbox-gl.js"></script>

    <script>
        (async function initIncidentMap() {
            const container = document.getElementById('incidentMap');
            const defaultCenter = [36.8333, 7.6667]; // [lng, lat] Jimma, Ethiopia

            // Initialize Mapbox
            mapboxgl.accessToken = "{{ config('services.mapbox.token') }}";
            const map = new mapboxgl.Map({
                container: container,
                style: 'mapbox://styles/mapbox/standard',
                center: defaultCenter,
                zoom: 12,
                attributionControl: true
            });
            map.addControl(new mapboxgl.NavigationControl({
                visualizePitch: true
            }), 'top-right');

            try {
                // Use web route (session-auth) instead of API route (token-auth)
                const res = await fetch('/reports/incident-heatmap', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) throw new Error('Failed to load incidents');
                const payload = await res.json();
                const data = payload && payload.data && Array.isArray(payload.data.heatmap_data) ?
                    payload.data.heatmap_data :
                    [];
                console.log(data);

                if (!Array.isArray(data) || data.length === 0) {
                    // Fallback: fetch latest N incidents with coordinates
                    const fallbackRes = await fetch('/reports/incident-latest?limit=200', {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (fallbackRes.ok) {
                        const fallbackPayload = await fallbackRes.json();
                        const fallbackData = fallbackPayload && fallbackPayload.data && Array.isArray(
                                fallbackPayload.data.heatmap_data) ?
                            fallbackPayload.data.heatmap_data :
                            [];
                        if (fallbackData.length > 0) {
                            renderMarkers(fallbackData, map);
                            return;
                        }
                    }
                    container.innerHTML = '<p class="text-center text-muted py-5">No incident data available.</p>';
                    return;
                }

                renderMarkers(data, map);
            } catch (e) {
                container.innerHTML =
                    '<p class="text-center text-muted py-5">Failed to load incidents. Please try again.</p>';
                // Optionally, log error
                // console.error(e);
            }

            function renderMarkers(data, map) {
                const bounds = new mapboxgl.LngLatBounds();
                data.forEach(item => {
                    if (item.latitude == null || item.longitude == null) return;
                    const lngLat = [Number(item.longitude), Number(item.latitude)];
                    const marker = new mapboxgl.Marker({ color: '#dc3545' })
                        .setLngLat(lngLat);
                    const type = String(item.accident_type || '').replace(/_/g, ' ');
                    const severity = String(item.severity_level || '');
                    const count = item.count ?? 1;
                    const popup = new mapboxgl.Popup({
                        offset: 16
                    }).setHTML(`
                        <div>
                            <strong>${count} incident(s)</strong><br>
                            Type: ${type}<br>
                            Severity: ${severity}<br>
                            Location: ${lngLat[1]}, ${lngLat[0]}
                        </div>
                    `);
                    marker.setPopup(popup).addTo(map);
                    bounds.extend(lngLat);
                });
                if (!bounds.isEmpty()) {
                    map.fitBounds(bounds, {
                        padding: 40,
                        animate: true
                    });
                }
            }
        })();
    </script>
@endpush
