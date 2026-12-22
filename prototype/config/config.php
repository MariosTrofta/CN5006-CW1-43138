<?php
/**
 * Κεντρικό αρχείο ρυθμίσεων της εφαρμογής.
 */

// Ρυθμίσεις Βάσης Δεδομένων (προεπιλογές XAMPP)
define('DB_HOST', 'localhost');
define('DB_NAME', 'cn5006_database');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// IDs Ρόλων (αντιστοιχούν στον πίνακα roles της βάσης)
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

// Ειδικοί κωδικοί εγγραφής ανά ρόλο
define('REGISTRATION_CODES', [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026'
]);