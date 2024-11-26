<div class="h-100 w-100">
    <div id="map" class="position-relative" style="height: 500px;">
        <a href="{{ route('fullscreenMap', [$modelId, class_basename($modelType)]) }}" class="cursor-pointer position-absolute" data-toggle="tooltip" data-title="Fullscreen map" 
            style="bottom: 10px; left: 10px; z-index:999" title="View fullscreen" data-bs-toggle="tooltip">
            <i class="fas fa-expand text-primary fs-2x"></i>
        </a>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            var model = @this.get('model');
            var map = L.map('map').setView([model.latitude, model.longitude], 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const markerIcon = L.icon({
                iconUrl: @this.get('markerIcon'),
                iconSize: [30, 45],
                iconAnchor: [15.5, 42],
                popupAnchor: [0, -45]
            });

            var marker = L.marker([model.latitude, model.longitude], {
                icon: model.icon ? model.icon : markerIcon,
                title: model.name + ' ' + (model.report_type ? '(' + model.report_type + ')' : '(Evacuation Center)'),
                alt: 'Marker Alternative Text',
                popup: 'Marker Popup Content'
            });
            marker.addTo(map);
        });
    </script>  
@endpush
