<?php
/**
 * Κοινό Dashboard για συνδεδεμένους χρήστες (Μέλη και Βιβλιοθηκονόμους).
 */

require_once __DIR__ . '/includes/rbac.php';

requireLogin();

$username = $_SESSION['username'];
$roleId   = (int) $_SESSION['role_id'];
$roleName = '';

if ($roleId === ROLE_MEMBER) {
    $roleName = 'Μέλος';
} elseif ($roleId === ROLE_LIBRARIAN) {
    $roleName = 'Βιβλιοθηκονόμος';
} else {
    denyAccess();
}

$pageTitle  = 'Dashboard - Δημοτική Βιβλιοθήκη';
$activePage = 'dashboard';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card mb-2">
        <h1>Καλώς ήρθατε, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>!</h1>
        <p><strong>Ρόλος:</strong> <?php echo htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8'); ?></p>
    </section>

    <section class="info-grid">
        <?php if ($roleId === ROLE_MEMBER): ?>
            <div class="card">
                <h3>Κατάλογος &amp; Κρατήσεις</h3>
                <p>Αναζήτηση βιβλίων και διαχείριση των ενεργών κρατήσεών σας.</p>
                <p class="mt-1"><a href="member_area.php">Μετάβαση &rarr;</a></p>
            </div>
            <div class="card">
                <h3>Οι Δανεισμοί μου</h3>
                <p>Προβολή ενεργών δανεισμών και ημερομηνιών επιστροφής.</p>
                <p class="mt-1"><a href="member_loans.php">Μετάβαση &rarr;</a></p>
            </div>
            <div class="card">
                <h3>Προφίλ Μέλους</h3>
                <p>Λογαριασμός: <strong><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></strong>.</p>
                <p class="mt-1"><a href="member_profile.php">Μετάβαση &rarr;</a></p>
            </div>
        <?php elseif ($roleId === ROLE_LIBRARIAN): ?>
            <div class="card">
                <h3>Διαχείριση Βιβλίων</h3>
                <p>Προσθήκη, επεξεργασία και έλεγχος διαθεσιμότητας τίτλων.</p>
                <p class="mt-1"><a href="librarian_area.php">Μετάβαση &rarr;</a></p>
            </div>
            <div class="card">
                <h3>Έγκριση Δανεισμών</h3>
                <p>Καταχώριση νέων δανεισμών και επιστροφών μελών.</p>
                <p class="mt-1"><a href="librarian_loans.php">Μετάβαση &rarr;</a></p>
            </div>
            <div class="card">
                <h3>Διαχείριση Μελών</h3>
                <p>Προβολή εγγεγραμμένων χρηστών και κρατήσεων.</p>
                <p class="mt-1"><a href="librarian_members.php">Μετάβαση &rarr;</a></p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
