<?php
/**
 * Διαχείριση sessions και Role-Based Access Control (RBAC).
 */

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος.
 *
 * @return bool
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
}

/**
 * Ελέγχει αν το role_id του session αντιστοιχεί σε έγκυρο ρόλο.
 *
 * @return bool
 */
function hasValidRole(): bool
{
    return isset($_SESSION['role_id'])
        && in_array((int) $_SESSION['role_id'], [ROLE_MEMBER, ROLE_LIBRARIAN], true);
}

/**
 * Εμφανίζει σελίδα HTTP 403 "Forbidden Action" και τερματίζει την εκτέλεση.
 *
 * @return void
 */
function denyAccess(): void
{
    http_response_code(403);

    $pageTitle  = 'Forbidden Action - Δημοτική Βιβλιοθήκη';
    $activePage = '';
    $extraHead  = '';
    $extraScripts = '';

    require_once __DIR__ . '/header.php';

    echo '
<main class="container">
    <div class="form-card text-center">
        <h1>Forbidden Action</h1>
        <p class="mt-1">Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>
        <p class="mt-1"><a href="dashboard.php" class="btn-submit btn-inline">Επιστροφή στο Dashboard</a></p>
        <p class="mt-1"><a href="logout.php">Αποσύνδεση</a></p>
    </div>
</main>';

    require_once __DIR__ . '/footer.php';
    exit;
}

/**
 * Επιβάλλει τη σύνδεση χρήστη και αποτρέπει την αποθήκευση σελίδων στην cache.
 *
 * @return void
 */
function requireLogin(): void
{
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');

    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    if (!hasValidRole()) {
        denyAccess();
    }
}

/**
 * Ανακατευθύνει ήδη συνδεδεμένους χρήστες στο dashboard.
 *
 * @return void
 */
function redirectIfLoggedIn(): void
{
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit;
    }
}

/**
 * Ελέγχει αν ο συνδεδεμένος χρήστης έχει τον απαιτούμενο ρόλο (RBAC).
 *
 * @param int $requiredRoleId
 * @return void
 */
function requireRole(int $requiredRoleId): void
{
    requireLogin();

    if ((int) $_SESSION['role_id'] !== $requiredRoleId) {
        denyAccess();
    }
}