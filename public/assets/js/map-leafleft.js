
$(function() {
    'use strict';

    // OpenStreetMap tiles - no API token required
    var tileLayer = function(map) {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
    };

    // Basic Map
    var mymap = L.map('leaflet1').setView([51.505, -0.09], 13);
    tileLayer(mymap);

    // Map with Popup
    var mymap2 = L.map('leaflet2').setView([51.505, -0.09], 13);
    tileLayer(mymap2);

    L.marker([51.5, -0.09])
        .addTo(mymap2)
        .bindPopup('<b>Hello world!</b><br>I am a popup.')
        .openPopup();

    // Map with Circle
    var mymap3 = L.map('leaflet3').setView([51.505, -0.09], 13);
    tileLayer(mymap3);

    L.circle([51.508, -0.11], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.5,
        radius: 500
    }).addTo(mymap3);
});
