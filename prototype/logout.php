<?php
/**
 * Αποσυνδέει τον χρήστη, καταστρέφει το session και επιστρέφει στη δημόσια σελίδα.
 */
require_once __DIR__ . '/includes/rbac.php';
require_once __DIR__ . '/classes/Auth.php';

Auth::logout();

header('Location: index.php');
exit;