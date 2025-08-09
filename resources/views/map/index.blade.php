<x-app-layout>
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Store Locations with Routes</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
        <style>
            #map {
                height: 500px;
                width: 100%;
            }

            .custom-popup {
                width: 300px;
                max-height: 400px;
                overflow-y: auto;
                padding: 10px;
            }

            .popup-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
                border-bottom: 1px solid #eee;
                padding-bottom: 5px;
            }

            .close-popup {
                cursor: pointer;
                font-weight: bold;
                font-size: 20px;
                color: #999;
            }

            .popup-image {
                width: 100%;
                height: 150px;
                object-fit: cover;
                margin-bottom: 10px;
            }

            .leaflet-routing-container {
                display: none;
            }

            .map-container {
                max-width: 1200px;
                margin: 20px auto;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .map-header {
                background: #2c3e50;
                color: white;
                padding: 15px 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .map-title {
                margin: 0;
                font-size: 1.4rem;
                font-weight: 600;
            }

            .map-controls {
                display: flex;
                gap: 8px;
            }

            .control-btn {
                background: #3498db;
                color: white;
                border: none;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s;
            }

            .control-btn:hover {
                background: #2980b9;
            }

            .map-info {
                background: #f8f9fa;
                padding: 10px 20px;
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
                border-bottom: 1px solid #e0e0e0;
            }

            .info-item {
                display: flex;
                align-items: center;
                gap: 5px;
                font-size: 0.9rem;
                color: #555;
            }

            .central-marker {
                color: #e74c3c;
            }

            .store-marker {
                color: #3498db;
                /* Changed to blue */
            }

            .map-footer {
                padding: 0px 20px;
                text-align: center;
                font-size: 0.8rem;
                color: #777;
                border-top: 1px solid #e0e0e0;
            }
        </style>
    </head>

    <body>
        <div class="map-container">
            <div class="map-header">
                <h2 class="map-title">Store Locations Map</h2>
                <div class="map-controls">
                    <button class="control-btn" title="Zoom In" id="zoom-in">
                        <i class="fas fa-plus"></i>
                    </button>
                    <button class="control-btn" title="Zoom Out" id="zoom-out">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button class="control-btn" title="Reset View" id="reset-view">
                        <i class="fas fa-crosshairs"></i>
                    </button>
                </div>
            </div>
            <div class="map-info">
                <span class="info-item">
                    <i class="fas fa-map-marker-alt central-marker"></i> Central Office
                </span>
                <span class="info-item">
                    <i class="fas fa-map-marker-alt store-marker"></i> Store Locations
                </span>
                <span class="info-item">
                    <i class="fas fa-route"></i> Delivery Routes
                </span>
            </div>
            <div id="map"></div>
            <div class="map-footer">
                <p>Double click to zoom | Scroll to zoom | Drag to pan</p>
            </div>
        </div>

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
        <script>
            // Central point from controller
            const centralPoint = @json($centralPoint);
            const stores = @json($stores);
            const routeColors = ["#FF5733", "#33FF57", "#3385FF", "#F033FF", "#FF33A8", "#33FFF5"];

            // Initialize map
            const map = L.map('map').setView(centralPoint, 13);

            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            // Function to create popup content
            function createPopupContent(store) {
                return `
                <div class="custom-popup">
                    <div class="popup-header">
                        <h3>${store.store_name}</h3>
                        <span class="close-popup">×</span>
                    </div>
                    ${store.location_photo ? `<img src="/storage/${store.location_photo}" alt="${store.store_name}" class="popup-image">` : ''}
                    <p><strong>Alamat:</strong> ${store.address}</p>
                    <p><strong>Deskripsi:</strong> ${store.location_description || 'Tidak ada deskripsi'}</p>
                    <p><strong>Status:</strong> ${store.status}</p>
                    <div style="margin-top:10px; padding:5px; background:${store.routeColor}20; border-left:3px solid ${store.routeColor}">
                        <small>Rute menuju toko ${store.store_name}</small>
                    </div>
                </div>
            `;
            }

            // Add central point marker
            const centralMarker = L.marker(centralPoint, {
                icon: L.divIcon({
                    html: '<div style="background:#FF0000;color:white;border-radius:50%;width:30px;height:30px;display:flex;align-items:center;justify-content:center;">P</div>',
                    className: 'custom-marker'
                })
            }).addTo(map);
            centralMarker.bindPopup("<b>Kantor Pusat</b><br>Lokasi PT ISTANA JAYA").openPopup();

            // Add store markers and routes
            stores.forEach((store, index) => {
                if (!store.latitude || !store.longitude) return;

                const storeCoords = [parseFloat(store.latitude), parseFloat(store.longitude)];
                const routeColor = routeColors[index % routeColors.length];

                // Add store marker with blue icon
                const marker = L.marker(storeCoords, {
                    icon: L.divIcon({
                        html: '<div style="background:#3498db;color:white;border-radius:50%;width:25px;height:25px;display:flex;align-items:center;justify-content:center;font-size:12px;"><i class="fas fa-store"></i></div>',
                        className: 'custom-marker',
                        iconSize: [25, 25]
                    })
                }).addTo(map);

                const popup = L.popup({
                    maxWidth: 320
                }).setContent(createPopupContent({
                    ...store,
                    routeColor: routeColor
                }));

                // Add route to central point
                L.Routing.control({
                    waypoints: [
                        L.latLng(storeCoords),
                        L.latLng(centralPoint)
                    ],
                    routeWhileDragging: false,
                    show: false,
                    addWaypoints: false,
                    draggableWaypoints: false,
                    fitSelectedRoutes: false,
                    lineOptions: {
                        styles: [{
                            color: routeColor,
                            opacity: 0.7,
                            weight: 5
                        }]
                    },
                    createMarker: () => null
                }).addTo(map);

                // Marker click event
                marker.on('click', function() {
                    if (marker.isPopupOpen()) {
                        marker.closePopup();
                    } else {
                        marker.bindPopup(popup).openPopup();
                    }
                });
            });

            // Control button functionality
            document.getElementById('zoom-in').addEventListener('click', () => {
                map.zoomIn();
            });

            document.getElementById('zoom-out').addEventListener('click', () => {
                map.zoomOut();
            });

            document.getElementById('reset-view').addEventListener('click', () => {
                map.setView(centralPoint, 13);
            });

            // Close popup event
            map.on('popupopen', function() {
                document.querySelectorAll('.close-popup').forEach(btn => {
                    btn.addEventListener('click', function() {
                        map.closePopup();
                    });
                });
            });
        </script>
    </body>

    </html>
</x-app-layout>