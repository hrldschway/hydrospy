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
            var incidentReports = @this.get('incidentReports');
            var map = L.map('fullscreen-map').setView([sensor.latitude, sensor.longitude], 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const irIcon = L.icon({
                iconUrl: @this.get('irIcon'),
                iconSize: [31, 46],
                iconAnchor: [15.5, 42],
                popupAnchor: [0, -45]
            });

            const wrIcon = L.icon({
                iconUrl: @this.get('wrIcon'),
                iconSize: [31, 46],
                iconAnchor: [15.5, 42],
                popupAnchor: [0, -45]
            });

            const awsIcon = L.icon({
                iconUrl: @this.get('awsIcon'),
                iconSize: [31, 46],
                iconAnchor: [15.5, 42],
                popupAnchor: [0, -45]
            });

            const fewsIcon = L.icon({
                iconUrl: @this.get('fewsIcon'),
                iconSize: [31, 46],
                iconAnchor: [15.5, 42],
                popupAnchor: [0, -45]
            });

            const ssewsIcon = L.icon({
                iconUrl: @this.get('ssewsIcon'),
                iconSize: [31, 46],
                iconAnchor: [15.5, 42],
                popupAnchor: [0, -45]
            });

            $.each(sensors, function(index, sensor) { 
                console.log('sensor type: ', sensor.type)
                switch (sensor.type) {
                    case 'Flood Early Warning System':
                        markerIcon = fewsIcon;
                        break;
                    case 'Automated Weather Station':
                        markerIcon = awsIcon;
                        break;
                    case 'Storm Surge Early Warning System':
                        markerIcon = ssewsIcon;
                        break;
                }
                
                var marker = L.marker([sensor.latitude, sensor.longitude], {
                    icon: markerIcon,
                    title: sensor.code,
                    alt: 'Marker Alternative Text',
                    popup: 'Marker Popup Content'
                });
                marker.addTo(map);
            });
            
            $.each(incidentReports, function(index, incidentReport) { 
                switch (incidentReport.type) {
                    case 'Incident Report':
                        markerIcon = irIcon;
                        break;
                    case 'Weather Report':
                        markerIcon = wrIcon;
                        break;
                }

                var marker = L.marker([incidentReport.latitude, incidentReport.longitude], {
                    icon: markerIcon,
                    title: incidentReport.user_name + ' ' + (incidentReport.report_type ? '(' + incidentReport.report_type + ')' : '(Unknown Incident)'),
                    alt: 'Marker Alternative Text',
                    popup: 'Marker Popup Content'
                });
                marker.addTo(map);
            });
        });
    </script>  
@endpush
