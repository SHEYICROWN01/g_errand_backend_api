<x-filament-widgets::widget>
    <x-filament::section>
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            Live Active Orders
        </h2>

        <div
            x-data="liveOrdersMap({
                apiKey: '{{ config('services.google_maps.key') }}',
                orders: @js($activeOrders)
            })"
            x-init="init()"
            wire:ignore
            class="w-full h-[60vh] rounded-lg"
        >
            <div x-ref="map" class="w-full h-full flex items-center justify-center text-gray-500">
                Loading Map...
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

<script>
    // This is the fix: We attach the component logic directly to the window object.
    // This is the most robust way to solve the "not defined" race condition.
    window.liveOrdersMap = function(config) {
        return {
            apiKey: config.apiKey,
            orders: config.orders,
            map: null,
            geocoder: null,
            init() {
                if (!this.apiKey) {
                    console.error('Google Maps API key is not configured.');
                    this.$refs.map.innerHTML = 'Error: Google Maps API key is not configured.';
                    return;
                }

                if (!window.google) {
                    const script = document.createElement('script');
                    script.src = `https://maps.googleapis.com/maps/api/js?key=${this.apiKey}&callback=initLiveOrdersMap`;
                    script.async = true;
                    script.defer = true;
                    window.initLiveOrdersMap = () => { this.renderMap(); };
                    document.head.appendChild(script);
                } else {
                    this.renderMap();
                }
            },
            renderMap() {
                this.map = new google.maps.Map(this.$refs.map, {
                    zoom: 12,
                    center: { lat: 6.5244, lng: 3.3792 }, // Default to Lagos
                    disableDefaultUI: true,
                });
                this.geocoder = new google.maps.Geocoder();
                this.plotOrders();
            },
            plotOrders() {
                this.orders.forEach(order => {
                    this.geocoder.geocode({ 'address': order.address }, (results, status) => {
                        if (status === 'OK') {
                            const marker = new google.maps.Marker({
                                map: this.map,
                                position: results[0].geometry.location,
                                title: `Order #${order.id}`
                            });
                            
                            const infoWindow = new google.maps.InfoWindow({
                                content: `<strong>Order #${order.id}</strong><br>Customer: ${order.customer}<br><a href='/admin/orders/${order.id}' style='color: blue;'>View Order</a>`
                            });

                            marker.addListener('click', () => {
                                infoWindow.open(this.map, marker);
                            });
                        } else {
                            console.warn(`Geocode failed for order #${order.id} (${order.address}): ${status}`);
                        }
                    });
                });
            }
        }
    }
</script>
