<?php
/**
 * Σελίδα διαχείρισης βιβλίων και αντιτύπων (Βιβλιοθηκονόμος).
 */

require_once __DIR__ . '/includes/rbac.php';

requireRole(ROLE_LIBRARIAN);

$pageTitle  = 'Διαχείριση Βιβλίων - Δημοτική Βιβλιοθήκη';
$activePage = 'librarian_area';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card">
        <h1>Διαχείριση Βιβλίων</h1>
        <p>Διαχείριση καταλόγου και αντιτύπων βιβλίων.</p>
        <p class="mt-1"><a href="dashboard.php">&larr; Επιστροφή στο Dashboard</a></p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
