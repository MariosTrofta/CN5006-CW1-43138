/**
 * Αρχικοποίηση διαδραστικού χάρτη Leaflet.js για τη θέση της Δημοτικής Βιβλιοθήκης.
 */
document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('library-map');
    if (!mapElement || typeof L === 'undefined') return;

    const libraryCoords = [40.5991, 22.9528];
    const map = L.map('library-map').setView(libraryCoords, 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker(libraryCoords)
        .addTo(map)
        .bindPopup('<strong>Δημοτική Βιβλιοθήκη 25ης Μαρτίου</strong><br>25ης Μαρτίου 15, Θεσσαλονίκη')
        .openPopup();
});