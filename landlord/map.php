<?php include('../header.php'); ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight sm:text-4xl">
                Set Location
            </h2>
            <p class="mt-4 text-lg text-gray-500">
                Double-click on the map to pinpoint the exact location of your property.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <div id="map" class="w-full h-96 z-0"></div>

            <div class="p-6 bg-gray-50 border-t border-gray-200">
                <form id="myForm" method="post" action="process.php">
                    <input type="hidden" id="latitude" name="lat">
                    <input type="hidden" id="longitude" name="lon">
                </form>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button id="confirmBtn"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Confirm Location
                    </button>
                    <button onclick="window.history.back()"
                        class="flex-1 bg-white hover:bg-gray-100 text-gray-700 font-bold py-3 px-6 rounded-lg border border-gray-300 shadow-sm transition duration-200">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([6.822619, 80.041627], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var marker;

    map.on('dblclick', function (event) {
        var clickedLocation = event.latlng;
        if (marker) {
            marker.setLatLng(clickedLocation);
        } else {
            marker = new L.marker(clickedLocation).addTo(map);
        }
        document.getElementById("latitude").value = clickedLocation.lat;
        document.getElementById("longitude").value = clickedLocation.lng;
    });

    document.getElementById("confirmBtn").addEventListener("click", function () {
        const lat = document.getElementById("latitude").value;
        const lon = document.getElementById("longitude").value;

        if (!lat || !lon) {
            Swal.fire({
                icon: 'warning',
                title: 'No Location Selected',
                text: 'Please double-click on the map to select a location first.',
                confirmButtonColor: '#2563eb'
            });
            return;
        }

        Swal.fire({
            title: 'Confirm Location',
            text: "Do you want to set this as the property location?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Confirm it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("myForm").submit();
            }
        });
    });
</script>

<?php include('../footer.php'); ?>