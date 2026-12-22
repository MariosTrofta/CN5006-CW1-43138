<?php
/**
 * Σελίδα σύνδεσης εγγεγραμμένων χρηστών.
 */

require_once __DIR__ . '/includes/rbac.php';
require_once __DIR__ . '/classes/Auth.php';

redirectIfLoggedIn();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $auth = new Auth();
    try {
        $result = $auth->login($email, $password);

        if ($result['success']) {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = $result['error'];
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Παρουσιάστηκε σφάλμα κατά τη σύνδεση. Παρακαλώ δοκιμάστε ξανά.';
    }
}

$pageTitle    = 'Σύνδεση - Δημοτική Βιβλιοθήκη';
$activePage   = 'login';
$extraScripts = '<script src="js/validation.js"></script>';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <div class="form-card">
        <h2>Σύνδεση Χρήστη</h2>

        <div id="js-error-box" class="alert alert-error hidden" aria-live="polite" tabindex="-1"></div>

        <?php if ($error !== ''): ?>
            <div id="php-error-box" class="alert alert-error" aria-live="polite">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="login.php" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="150" autocomplete="email" autofocus value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Κωδικός Πρόσβασης</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn-submit">Σύνδεση</button>
        </form>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
