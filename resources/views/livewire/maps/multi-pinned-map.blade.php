<div class="h-100 w-100">
    <div id="map" class="position-relative" style="height: 500px;">
        <a href="{{ route('sensorGroups.fullscreenMap', $sensorGroupId) }}" class="cursor-pointer position-absolute" data-toggle="tooltip" data-title="Fullscreen map" 
            style="bottom: -1px; left: 2px; z-index:999">
            <i class="ki-duotone ki-arrow-two-diagonals text-primary fs-3x">
                <span class="path1"></span>
                <span class="path2"></span>
                <span class="path3"></span>
                <span class="path4"></span>
                <span class="path5"></span>
            </i>
        </a>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            var sensors = @this.get('sensors');
            var sensor = @this.get('sensor');
            var map = L.map('map').setView([sensor.latitude, sensor.longitude], 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            $.each(sensors, function(index, sensor) { 
                var marker = L.marker([sensor.latitude, sensor.longitude], {
                    title: sensor.code,
                    alt: 'Marker Alternative Text',
                    popup: 'Marker Popup Content'
                });
                marker.addTo(map);
            });
        });
    </script>  
@endpush
