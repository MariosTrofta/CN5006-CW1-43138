<?php

require_once __DIR__ . '/Database.php';

/**
 * Κλάση διαχείρισης εγγραφής, σύνδεσης και αποσύνδεσης χρηστών.
 */
class Auth
{
    /**
     * Εγγράφει νέο χρήστη (Μέλος ή Βιβλιοθηκονόμο) μετά από έλεγχο εγκυρότητας.
     *
     * @param string $username
     * @param string $email
     * @param string $password
     * @param int    $roleId
     * @param string $regCode
     * @return array ['success' => bool, 'errors' => array]
     * @throws PDOException
     */
    public function register(string $username, string $email, string $password, int $roleId, string $regCode): array
    {
        $errors = [];

        $username = trim($username);
        $email    = trim($email);
        $regCode  = trim($regCode);

        // Έλεγχος εγκυρότητας πεδίων
        $usernameLength = mb_strlen($username, 'UTF-8');
        if ($usernameLength < 3 || $usernameLength > 50) {
            $errors[] = 'Το username πρέπει να έχει από 3 έως 50 χαρακτήρες.';
        }

        if (mb_strlen($email, 'UTF-8') > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Παρακαλώ εισάγετε έγκυρη διεύθυνση email.';
        }

        if (mb_strlen($password, 'UTF-8') < 8) {
            $errors[] = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
        } elseif (strlen($password) > 72) {
            $errors[] = 'Ο κωδικός πρόσβασης είναι υπερβολικά μεγάλος.';
        }

        // Έλεγχος ρόλου και ειδικού κωδικού εγγραφής
        if (!array_key_exists($roleId, REGISTRATION_CODES)) {
            $errors[] = 'Μη έγκυρη επιλογή ρόλου.';
        } elseif (!hash_equals(REGISTRATION_CODES[$roleId], $regCode)) {
            $errors[] = 'Ο ειδικός κωδικός εγγραφής είναι λανθασμένος για τον επιλεγμένο ρόλο.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Έλεγχος αν υπάρχει ήδη το email ή το username
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT user_id FROM users WHERE email = :email OR username = :username LIMIT 1');
        $stmt->execute([
            ':email'    => $email,
            ':username' => $username
        ]);

        if ($stmt->fetch()) {
            return ['success' => false, 'errors' => ['Το email ή το username χρησιμοποιείται ήδη.']];
        }

        // Κατακερματισμός κωδικού (hashing) και αποθήκευση στη βάση
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insert = $db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );

        try {
            $insert->execute([
                ':username'      => $username,
                ':email'         => $email,
                ':password_hash' => $passwordHash,
                ':role_id'       => $roleId
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['success' => false, 'errors' => ['Το email ή το username χρησιμοποιείται ήδη.']];
            }
            throw $e;
        }

        return ['success' => true, 'errors' => []];
    }

    /**
     * Ελέγχει τα διαπιστευτήρια σύνδεσης και δημιουργεί το PHP session.
     *
     * @param string $email
     * @param string $password
     * @return array ['success' => bool, 'error' => string]
     * @throws PDOException
     */
    public function login(string $email, string $password): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $email = trim($email);

        if (mb_strlen($email, 'UTF-8') > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return ['success' => false, 'error' => 'Παρακαλώ συμπληρώστε έγκυρο email και κωδικό.'];
        }

        $stmt = Database::getConnection()->prepare(
            'SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'error' => 'Λανθασμένο email ή κωδικός πρόσβασης.'];
        }

        // Ανανέωση session ID και αποθήκευση στοιχείων χρήστη στο session
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = (int) $user['role_id'];

        return ['success' => true, 'error' => ''];
    }

    /**
     * Καταστρέφει το ενεργό session και αποσυνδέει τον χρήστη.
     *
     * @return void
     */
    public static function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 42000,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] !== '' ? $params['samesite'] : 'Lax',
                ]
            );
        }

        session_destroy();
    }
}