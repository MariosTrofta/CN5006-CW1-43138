<?php
/**
 * Σελίδα διαχείρισης μελών και κρατήσεων (Βιβλιοθηκονόμος).
 */

require_once __DIR__ . '/includes/rbac.php';

requireRole(ROLE_LIBRARIAN);

$pageTitle  = 'Διαχείριση Μελών - Δημοτική Βιβλιοθήκη';
$activePage = 'librarian_members';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card">
        <h1>Διαχείριση Μελών</h1>
        <p>Προβολή εγγεγραμμένων μελών και ενεργών κρατήσεων.</p>
        <p class="mt-1"><a href="dashboard.php">&larr; Επιστροφή στο Dashboard</a></p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
