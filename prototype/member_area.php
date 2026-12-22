<?php
/**
 * Σελίδα καταλόγου βιβλίων και κρατήσεων (Μέλος).
 */

require_once __DIR__ . '/includes/rbac.php';

requireRole(ROLE_MEMBER);

$pageTitle  = 'Κατάλογος & Κρατήσεις - Δημοτική Βιβλιοθήκη';
$activePage = 'member_area';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card">
        <h1>Κατάλογος &amp; Κρατήσεις</h1>
        <p>Αναζήτηση στον κατάλογο βιβλίων και διαχείριση κρατήσεων.</p>
        <p class="mt-1"><a href="dashboard.php">&larr; Επιστροφή στο Dashboard</a></p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
