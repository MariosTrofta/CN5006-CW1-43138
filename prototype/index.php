<?php
/**
 * Δημόσια αρχική σελίδα της Δημοτικής Βιβλιοθήκης με πληροφορίες και χάρτη Leaflet.js.
 */

require_once __DIR__ . '/includes/rbac.php';

$pageTitle  = 'Δημοτική Βιβλιοθήκη - Αρχική';
$activePage = 'index';
$extraHead  = '<!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin="">';
$extraScripts = '<!-- Leaflet.js -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
<script src="js/map.js"></script>';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="hero">
        <div>
            <h1>Δημοτική Βιβλιοθήκη 25ης Μαρτίου</h1>
            <p>
                Η Δημοτική Βιβλιοθήκη 25ης Μαρτίου είναι ανοιχτή για όλους τους κατοίκους, μαθητές
                και φοιτητές της Θεσσαλονίκης. Μέσα από τη σελίδα της βιβλιοθήκης, τα εγγεγραμμένα
                μέλη μπορούν να βλέπουν τα διαθέσιμα βιβλία και να παρακολουθούν τις κρατήσεις και
                τους δανεισμούς τους.
            </p>
            <p><strong>Διεύθυνση:</strong> 25ης Μαρτίου 15, Θεσσαλονίκη</p>
            <p><strong>Ωράριο:</strong> Δευτέρα - Παρασκευή: 09:00 - 20:00 | Σάββατο: 09:00 - 15:00 | Κυριακή: Κλειστά</p>
        </div>
        <div>
            <img src="pictures/library1.jpg" alt="Χώρος υποδοχής και συλλογή της Δημοτικής Βιβλιοθήκης">
            <p class="photo-credit">Φωτογραφία από cottonbro studio μέσω Pexels.</p>
        </div>
    </section>

    <section class="info-grid">
        <div class="card">
            <h3>Δανειστική Συλλογή</h3>
            <p>Η βιβλιοθήκη διαθέτει συλλογή ελληνικών και ξενόγλωσσων βιβλίων ανά κατηγορία, με δυνατότητα δανεισμού και κράτησης για τα εγγεγραμμένα μέλη.</p>
        </div>
        <div class="card">
            <h3>Χώρος Μελέτης &amp; Υπολογιστές</h3>
            <p>Διατίθεται ήσυχος χώρος μελέτης, δωρεάν Wi-Fi και υπολογιστές για όσους θέλουν να διαβάσουν ή να εργαστούν στον χώρο της βιβλιοθήκης.</p>
        </div>
        <div class="card">
            <h3>Εγγραφή &amp; Ψηφιακές Υπηρεσίες</h3>
            <p>Εγγραφείτε στην ηλεκτρονική πλατφόρμα με τον κωδικό εγγραφής που παρέχεται από τη βιβλιοθήκη για να αποκτήσετε πρόσβαση στον λογαριασμό σας.</p>
        </div>
    </section>

    <section class="photo-section">
        <img src="pictures/library2.jpg" alt="Αναγνωστήριο και θέσεις μελέτης της Δημοτικής Βιβλιοθήκης">
        <p class="photo-credit">Φωτογραφία από cottonbro studio μέσω Pexels.</p>
    </section>

    <section class="map-section">
        <h2>Πού θα μας βρείτε</h2>
        <div id="library-map"></div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
