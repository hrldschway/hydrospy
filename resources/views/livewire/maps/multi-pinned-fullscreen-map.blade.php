<div class="h-100 w-100" style="height: 100vh; width: 100vw">
    <div id="fullscreen-map" class="w-100 h-100 position-relative">
        <a href="{{ route('sensorGroups.show', $sensorGroupId) }}" class="position-absolute" style="top: 10px; right: 10px; z-index:999">
            <i class="ki-duotone ki-abstract-11 text-danger fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </a>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            var sensors = @this.get('sensors');
            var sensor = @this.get('sensor');
            var map = L.map('fullscreen-map').setView([sensor.latitude, sensor.longitude], 13);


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
