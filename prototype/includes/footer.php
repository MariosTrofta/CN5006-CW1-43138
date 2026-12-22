<?php
/**
 * Κοινό πρότυπο υποσέλιδου (<footer> και scripts).
 * Χρησιμοποιεί προαιρετικά το $extraScripts.
 */

$extraScripts = $extraScripts ?? '';
?>

<footer>
    &copy; <?php echo date('Y'); ?> Δημοτική Βιβλιοθήκη 25ης Μαρτίου
</footer>

<script src="js/menu.js"></script>
<?php echo $extraScripts; ?>
</body>
</html>
