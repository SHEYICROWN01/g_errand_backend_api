<div>
    <!-- The main div is now much simpler. It just holds the map and the info panel. -->
    <div x-data="mapComponent('{{ config('services.google_maps.key') }}', '{{ $pickupAddress }}', '{{ $deliveryAddress }}')" x-init="init()">
        <div x-ref="map" class="w-full h-96 rounded-lg flex items-center justify-center text-gray-500">
            Loading Map...
        </div>

        <div x-show="distance && duration" class="mt-4 p-4 bg-gray-100 dark:bg-gray-800 rounded-lg flex justify-center gap-16 text-center" style="display: none;">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">Estimated Distance</span>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-200" x-text="distance"></p>
            </div>
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">Estimated Duration</span>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-200" x-text="duration"></p>
            </div>
        </div>
    </div>
</div>

<!-- All the complex JavaScript is now safely inside a script tag -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('mapComponent', (apiKey, pickupAddress, deliveryAddress) => ({
            distance: '',
            duration: '',
            init() {
                if (!apiKey) {
                    console.error('Google Maps API key is not set in your config/services.php file.');
                    this.$refs.map.innerHTML = 'Error: Google Maps API key is not configured.';
                    return;
                }

                if (!window.google) {
                    const script = document.createElement('script');
                    script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&callback=initMap`;
                    script.async = true;
                    script.defer = true;
                    window.initMap = () => {};
                    document.head.appendChild(script);
                    script.onload = () => this.renderRoute(pickupAddress, deliveryAddress);
                } else {
                    this.renderRoute(pickupAddress, deliveryAddress);
                }
            },
            renderRoute(origin, destination) {
                const mapElement = this.$refs.map;
                const directionsService = new google.maps.DirectionsService();
                const directionsRenderer = new google.maps.DirectionsRenderer({
                    suppressMarkers: true,
                });
                
                const map = new google.maps.Map(mapElement, {
                    zoom: 12,
                    center: { lat: 6.5244, lng: 3.3792 },
                    disableDefaultUI: true,
                });

                directionsRenderer.setMap(map);

                const request = {
                    origin: origin,
                    destination: destination,
                    travelMode: 'DRIVING'
                };

                directionsService.route(request, (result, status) => {
                    if (status == 'OK') {
                        directionsRenderer.setDirections(result);
                        
                        const leg = result.routes[0].legs[0];
                        
                        this.distance = leg.distance.text;
                        this.duration = leg.duration.text;
                        
                        const pickupSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4ade80" width="48" height="48"><path d="M21.99 8c0-.55-.45-1-1-1h-2V5c0-1.1-.9-2-2-2H7c-1.1 0-2 .9-2 2v2H3c-.55 0-1 .45-1 1v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8zm-10 1H9V7h3v2zm4 0h-3V7h3v2zM7 5h10v2H7V5z"/></svg>`;
                        const deliverySvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#f87171" width="48" height="48"><path d="M14.4 6 14 4H5v17h2v-7h5.6l.4 2h7V6h-5.6z"/></svg>`;

                        const pickupIcon = {
                            url: `data:image/svg+xml;utf8,${encodeURIComponent(pickupSvg)}`,
                            scaledSize: new google.maps.Size(40, 40),
                        };

                        const deliveryIcon = {
                            url: `data:image/svg+xml;utf8,${encodeURIComponent(deliverySvg)}`,
                            scaledSize: new google.maps.Size(40, 40),
                        };

                        // --- This is the new part: Create Info Windows ---
                        const pickupInfoWindow = new google.maps.InfoWindow({
                            content: `<strong>Pickup:</strong><br>${origin}`
                        });
                        const deliveryInfoWindow = new google.maps.InfoWindow({
                            content: `<strong>Delivery:</strong><br>${destination}`
                        });

                        const pickupMarker = new google.maps.Marker({
                            position: leg.start_location,
                            map: map,
                            title: 'Pickup',
                            icon: pickupIcon
                        });

                        const deliveryMarker = new google.maps.Marker({
                            position: leg.end_location,
                            map: map,
                            title: 'Delivery',
                            icon: deliveryIcon
                        });

                        // Add click listeners to open the info windows
                        pickupMarker.addListener('click', () => {
                            pickupInfoWindow.open(map, pickupMarker);
                        });
                        deliveryMarker.addListener('click', () => {
                            deliveryInfoWindow.open(map, deliveryMarker);
                        });

                    } else {
                        mapElement.innerHTML = 'Could not display the route. Directions request failed due to ' + status;
                    }
                });
            }
        }));
    });
</script>
