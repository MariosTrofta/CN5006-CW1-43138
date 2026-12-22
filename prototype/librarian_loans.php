<?php
/**
 * Σελίδα έγκρισης δανεισμών και επιστροφών (Βιβλιοθηκονόμος).
 */

require_once __DIR__ . '/includes/rbac.php';

requireRole(ROLE_LIBRARIAN);

$pageTitle  = 'Έγκριση Δανεισμών - Δημοτική Βιβλιοθήκη';
$activePage = 'librarian_loans';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card">
        <h1>Έγκριση Δανεισμών</h1>
        <p>Καταχώριση και παρακολούθηση δανεισμών και επιστροφών.</p>
        <p class="mt-1"><a href="dashboard.php">&larr; Επιστροφή στο Dashboard</a></p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
