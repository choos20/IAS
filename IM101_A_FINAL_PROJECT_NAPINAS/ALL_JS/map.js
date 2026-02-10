function initMap() {
    // Barangay Union, Ubay, Bohol
    const skHall = [10.0474, 124.5156];

    // Create map centered on your barangay
    const map = L.map('map').setView(skHall, 16);

    // Load free OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    // SK Hall Marker (or Barangay Hall)
    L.marker(skHall)
        .addTo(map)
        .bindPopup("<b>Barangay Union, Ubay, Bohol</b><br>SK/Barangay Hall")
        .openPopup();

    // EVENT LOCATIONS (you can add more here)
    const eventLocations = [
        { name: "Boxing Tournament", lat: 10.0482, lng: 124.5160 },
        { name: "Chess Tournament", lat: 10.0505, lng: 124.5142 },
       { name: "Dance Boxing", lat: 10.04889, lng: 124.51824 }
    ];

    eventLocations.forEach(event => {
        L.marker([event.lat, event.lng])
            .addTo(map)
            .bindPopup(`<b>${event.name}</b>`);
    });
}
