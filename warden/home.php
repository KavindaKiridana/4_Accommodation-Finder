<!--header-->
<?php include('../header.php');
$msg = [];
?>

<!-- Include Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

<style>
    /* Custom Tooltip Styling to create the "Banner" effect */
    .leaflet-tooltip.custom-tooltip {
        background-color: #1e3a8a;
        /* blue-900 */
        border: 2px solid #ffffff;
        border-radius: 8px;
        color: #ffffff;
        font-weight: 600;
        font-size: 1.1rem;
        /* Larger text */
        padding: 10px 16px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        /* Tailwind shadow-lg */
        font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    /* Arrow color adjustment */
    .leaflet-tooltip-top:before {
        border-top-color: #1e3a8a;
    }
</style>

<div class="w-full flex flex-col items-center">
    <div class="text-center mb-8 mt-4">
        <h1 class="text-4xl font-extrabold text-blue-900 tracking-tight sm:text-5xl">Accommodation Map</h1>
        <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
            Review accommodations pending approval. Hover to see details.
        </p>
    </div>

    <div class="w-full max-w-6xl px-4 sm:px-6 lg:px-8">
        <div id="mapWrap" class="w-full h-[600px] rounded-2xl shadow-2xl border-4 border-white z-0 relative"></div>
    </div>
</div>

<!-- Include Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<script>
    const map = L.map('mapWrap').setView([6.8213, 80.04176], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png?{foo}', {
        foo: 'bar',
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Fetch locations from PHP script
    fetch('fetch_locations.php')
        .then(response => response.json())
        .then(locations => {
            locations.forEach(location => {
                const marker = L.marker([location[1], location[2]]).addTo(map);

                // Add the "Banner" tooltip
                marker.bindTooltip(location[0], {
                    permanent: false,      // Only show on hover
                    direction: 'top',      // Show above the marker
                    className: 'custom-tooltip', // Custom class for styling
                    opacity: 1,
                    offset: [0, -20]       // Move it up slightly
                });

                // Add click event listener to marker
                marker.on('click', function () {
                    // Redirect user to makeOrder.php (Approval Page) with accommodation_id parameter
                    window.location.href = 'makeOrder.php?accommodation_id=' + location[3];
                });
            });
        })
        .catch(error => console.error('Error fetching locations:', error));
</script>

<!--footer-->
<?php
include('../footer.php');
?>