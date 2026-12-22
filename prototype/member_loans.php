<?php
/**
 * Σελίδα ενεργών δανεισμών και ιστορικού (Μέλος).
 */

require_once __DIR__ . '/includes/rbac.php';

requireRole(ROLE_MEMBER);

$pageTitle  = 'Οι Δανεισμοί μου - Δημοτική Βιβλιοθήκη';
$activePage = 'member_loans';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card">
        <h1>Οι Δανεισμοί μου</h1>
        <p>Προβολή ενεργών δανεισμών και ιστορικού επιστροφών.</p>
        <p class="mt-1"><a href="dashboard.php">&larr; Επιστροφή στο Dashboard</a></p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
