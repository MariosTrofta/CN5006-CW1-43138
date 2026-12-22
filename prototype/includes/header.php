<?php
/**
 * Κοινό πρότυπο κεφαλίδας (<head> και <header>/<nav>).
 * Χρησιμοποιεί προαιρετικά τα $pageTitle, $activePage και $extraHead.
 */

require_once __DIR__ . '/rbac.php';

$pageTitle  = $pageTitle ?? 'Δημοτική Βιβλιοθήκη 25ης Μαρτίου';
$activePage = $activePage ?? '';
$extraHead  = $extraHead ?? '';

/**
 * Δημιουργεί ένα στοιχείο συνδέσμου πλοήγησης με σήμανση ενεργής σελίδας.
 *
 * @param string $href        Διεύθυνση προορισμού.
 * @param string $label       Ετικέτα συνδέσμου.
 * @param string $pageKey     Αναγνωριστικό σελίδας.
 * @param string $activePage  Τρέχουσα ενεργή σελίδα.
 * @param string $extraClass  Προαιρετική CSS κλάση (π.χ. 'btn-primary').
 * @return string
 */
function renderNavLink(
    string $href,
    string $label,
    string $pageKey,
    string $activePage,
    string $extraClass = ''
): string {
    $isActive = ($pageKey !== '' && $pageKey === $activePage);
    $classes  = [];

    if ($extraClass !== '') {
        $classes[] = $extraClass;
    }

    if ($isActive && $extraClass !== 'btn-primary') {
        $classes[] = 'nav-active';
    }

    $classStr = trim(implode(' ', array_filter(array_unique($classes))));
    $classAttr = $classStr !== '' ? ' class="' . htmlspecialchars($classStr, ENT_QUOTES, 'UTF-8') . '"' : '';
    $ariaAttr  = $isActive ? ' aria-current="page"' : '';

    return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"' . $classAttr . $ariaAttr . '>'
        . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
        . '</a>';
}

$navRoleId = isLoggedIn() ? (int) $_SESSION['role_id'] : 0;
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="css/style.css?v=5">
    <?php echo $extraHead; ?>
</head>
<body>

<header>
    <a href="index.php" class="logo">Δημοτική Βιβλιοθήκη 25ης Μαρτίου</a>
    <button type="button" class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="mainNav" aria-label="Άνοιγμα μενού">&#9776;</button>
    <nav id="mainNav" aria-label="Κύριο μενού">
        <?php echo renderNavLink('index.php', 'Αρχική', 'index', $activePage); ?>
        <?php if (isLoggedIn()): ?>
            <?php echo renderNavLink('dashboard.php', 'Dashboard', 'dashboard', $activePage); ?>
            <?php if ($navRoleId === ROLE_MEMBER): ?>
                <?php echo renderNavLink('member_area.php', 'Κατάλογος & Κρατήσεις', 'member_area', $activePage); ?>
                <?php echo renderNavLink('member_loans.php', 'Οι Δανεισμοί μου', 'member_loans', $activePage); ?>
                <?php echo renderNavLink('member_profile.php', 'Προφίλ Μέλους', 'member_profile', $activePage); ?>
            <?php elseif ($navRoleId === ROLE_LIBRARIAN): ?>
                <?php echo renderNavLink('librarian_area.php', 'Διαχείριση Βιβλίων', 'librarian_area', $activePage); ?>
                <?php echo renderNavLink('librarian_loans.php', 'Έγκριση Δανεισμών', 'librarian_loans', $activePage); ?>
                <?php echo renderNavLink('librarian_members.php', 'Διαχείριση Μελών', 'librarian_members', $activePage); ?>
            <?php endif; ?>
            <?php echo renderNavLink('logout.php', 'Αποσύνδεση', 'logout', $activePage); ?>
        <?php else: ?>
            <?php echo renderNavLink('login.php', 'Σύνδεση', 'login', $activePage); ?>
            <?php echo renderNavLink('register.php', 'Εγγραφή', 'register', $activePage, 'btn-primary'); ?>
        <?php endif; ?>
    </nav>
</header>
