<?php
/**
 * Σελίδα εγγραφής νέου χρήστη (Μέλους ή Βιβλιοθηκονόμου).
 */

require_once __DIR__ . '/includes/rbac.php';
require_once __DIR__ . '/classes/Auth.php';

redirectIfLoggedIn();

$errors = [];
$success = false;
$username = '';
$email = '';
$roleId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId   = $_POST['role_id'] ?? '';
    $regCode  = trim($_POST['reg_code'] ?? '');

    $roleIdInt = filter_var($roleId, FILTER_VALIDATE_INT);
    $roleIdInt = ($roleIdInt !== false) ? $roleIdInt : 0;

    $auth = new Auth();
    try {
        $result = $auth->register($username, $email, $password, $roleIdInt, $regCode);

        if ($result['success']) {
            $success = true;
            $username = '';
            $email = '';
            $roleId = '';
        } else {
            $errors = $result['errors'];
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors = ['Παρουσιάστηκε σφάλμα κατά την εγγραφή. Παρακαλώ δοκιμάστε ξανά.'];
    }
}

$pageTitle    = 'Εγγραφή Χρήστη - Δημοτική Βιβλιοθήκη';
$activePage   = 'register';
$extraScripts = '<script src="js/validation.js"></script>';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <div class="form-card">
        <h2>Εγγραφή Νέου Χρήστη</h2>

        <div id="js-error-box" class="alert alert-error hidden" aria-live="polite" tabindex="-1"></div>

        <?php if ($success): ?>
            <div class="alert alert-success" aria-live="polite">
                Η εγγραφή ολοκληρώθηκε επιτυχώς! Μπορείτε τώρα να <a href="login.php">συνδεθείτε</a>.
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div id="php-error-box" class="alert alert-error" aria-live="polite">
                    <?php foreach ($errors as $err): ?>
                        <div><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" minlength="3" maxlength="50" autocomplete="username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" autocomplete="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Κωδικός Πρόσβασης (τουλάχιστον 8 χαρακτήρες)</label>
                    <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>

                <div class="form-group">
                    <label for="role_id">Επιλογή Ρόλου</label>
                    <select id="role_id" name="role_id" required>
                        <option value="">-- Επιλέξτε ρόλο --</option>
                        <option value="<?php echo ROLE_MEMBER; ?>" <?php echo ((string) $roleId === (string) ROLE_MEMBER) ? 'selected' : ''; ?>>Μέλος</option>
                        <option value="<?php echo ROLE_LIBRARIAN; ?>" <?php echo ((string) $roleId === (string) ROLE_LIBRARIAN) ? 'selected' : ''; ?>>Βιβλιοθηκονόμος</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="reg_code">Ειδικός Κωδικός Εγγραφής</label>
                    <input type="text" id="reg_code" name="reg_code" autocomplete="off" placeholder="Κωδικός από τη Διεύθυνση της βιβλιοθήκης" required>
                </div>

                <button type="submit" class="btn-submit">Ολοκλήρωση Εγγραφής</button>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
