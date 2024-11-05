<div class="h-100 w-100" style="height: 100vh; width: 100vw">
    <div id="fullscreen-map" class="w-100 h-100 position-relative">
        <a id="goBack" class="position-absolute cursor-pointer" style="top: 10px; right: 10px; z-index:999">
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
            var model = @this.get('model');
            var map = L.map('fullscreen-map').setView([model.latitude, model.longitude], 13);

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
                icon: markerIcon,
                title: model.name + ' ' + '(' + model.report_type + ')',
                alt: 'Marker Alternative Text',
                popup: 'Marker Popup Content'
            });
            marker.addTo(map);

            document.getElementById("goBack").addEventListener("click", function() {
                window.history.back();
            });
        });
    </script>  
@endpush
