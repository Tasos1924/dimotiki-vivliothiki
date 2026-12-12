/* Οι τιμές του τοπικού συστήματος έρχονται από τις ρυθμίσεις της βιβλιοθήκης. */
(function initialiseMap() {
    'use strict';
    const container = document.getElementById('library-map');
    const status = document.getElementById('map-status');
    if (!window.L) {
        status.textContent = 'Εμφανίζεται το στατικό σχέδιο της γειτονιάς.';
        return;
    }

    const plan = container.dataset;
    const entrance = [Number(plan.north), Number(plan.east)];
    const entranceZoom = 1;
    const bounds = [[0, 0], [Number(plan.height), Number(plan.width)]];
    container.querySelector('.static-map').remove();
    container.classList.add('interactive-map');

    const map = L.map(container, {
        crs: L.CRS.Simple,
        minZoom: 0.5,
        maxZoom: 3,
        zoomSnap: 0.5,
        zoomDelta: 0.5,
        maxBounds: bounds,
        maxBoundsViscosity: 1,
        zoomControl: false,
        scrollWheelZoom: false
    }).setView(entrance, entranceZoom);
    L.control.zoom({position: 'bottomleft', zoomInTitle: 'Μεγέθυνση', zoomOutTitle: 'Σμίκρυνση'}).addTo(map);

    const overlay = L.imageOverlay(plan.plan, bounds, {
        alt: 'Δρόμοι και πλατεία γύρω από τη Δημοτική Βιβλιοθήκη'
    }).addTo(map);
    // Ανακοινώνει σφάλμα φόρτωσης του σχεδίου στους επισκέπτες.
    overlay.on('error', function reportMapError() {
        status.textContent = 'Το σχέδιο της γειτονιάς δεν φορτώθηκε.';
    });
    const pin = L.divIcon({
        className: 'library-pin',
        html: '<span></span>',
        iconSize: [32, 42],
        iconAnchor: [16, 40],
        popupAnchor: [0, -34]
    });
    const marker = L.marker(entrance, {icon: pin, title: plan.label}).addTo(map);
    marker.getElement().setAttribute('aria-label', plan.label);
    // Το Leaflet δημιουργεί το κουμπί κλεισίματος όταν ανοίγει το πλαίσιο.
    marker.on('popupopen', function labelCloseButton(event) {
        const close = event.popup.getElement().querySelector('.leaflet-popup-close-button');
        close.setAttribute('aria-label', 'Κλείσιμο πληροφοριών εισόδου');
        close.title = 'Κλείσιμο πληροφοριών εισόδου';
    });
    marker.bindPopup(plan.label, {className: 'library-popup'}).openPopup();
    // Η εστίαση επιστρέφει στον δείκτη και όταν το Escape πατηθεί μέσα στο πλαίσιο.
    container.addEventListener('keydown', function closeWithEscape(event) {
        if (event.key === 'Escape' && marker.isPopupOpen()) {
            event.preventDefault();
            event.stopPropagation();
            marker.closePopup();
            marker.getElement().focus({preventScroll: true});
        }
    });

    const reset = document.getElementById('map-reset');
    reset.hidden = false;
    // Επαναφέρει την είσοδο και την αρχική κλίμακα ύστερα από μετακίνηση του χάρτη.
    reset.addEventListener('click', function returnToEntrance() {
        map.setView(entrance, entranceZoom, {animate: false});
        marker.openPopup();
    });
}());
