<?php
/**
 * Σελίδα προφίλ μέλους.
 */

require_once __DIR__ . '/includes/rbac.php';

requireRole(ROLE_MEMBER);

$username   = $_SESSION['username'];
$pageTitle  = 'Προφίλ Μέλους - Δημοτική Βιβλιοθήκη';
$activePage = 'member_profile';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="card">
        <h1>Προφίλ Μέλους</h1>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Ρόλος:</strong> Μέλος</p>
        <p class="mt-1"><a href="dashboard.php">&larr; Επιστροφή στο Dashboard</a></p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
