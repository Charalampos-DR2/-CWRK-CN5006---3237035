<!-- ΑΡΧΕΙΟ .php ΓΙΑ ΤΟ DASHBOARD ΤΟΥ ΧΡΗΣΤΗ ΚΑΙ ΣΕ ΠΟΙΟΝ ΡΟΛΟ ΕΧΕΙ ΣΥΝΔΕΘΕΙ ΩΣ -->

<?php
require_once __DIR__ . '/includes/layout.php';

// ΕΛΕΓΧΟΣ ΓΙΑ ΥΠΟΧΡΕΩΤΙΚΗ ΣΥΝΔΕΣΗ ΓΙΑ ΠΡΟΣΒΑΣΗ ΑΠΟ ΤΟΝ ΧΡΗΣΤΗ ΣΕ ΑΥΤΗ ΤΗΝ ΣΕΛΙΔΑ //
require_login();

$roleId = (int) $_SESSION['role_id'];

dashboard_header('Πίνακας ελέγχου');
?>

<!-- ΕΜΦΑΝΙΣΗ MESSAGE ΓΙΑ ΤΗΝ ΕΙΣΑΓΩΓΗ ΤΟΥ ΧΡΗΣΤΗ ΣΤΗ ΣΕΛΙΔΑ ΚΑΙ ΕΜΦΑΝΙΣΗ ΤΙΣ ΛΕΙΤΟΥΡΓΙΕΣ ΤΟΥ ΡΟΛΟΥ ΜΕ ΤΟΥ ΟΠΟΙΟΥ ΕΧΕΙ ΣΥΝΔΕΘΕΙ ΩΣ -->
<h1>Καλώς ήρθατε, <?= e($_SESSION['username']) ?></h1>

<p class="muted">Έχετε συνδεθεί ως <strong><?= e(role_label($roleId)) ?></strong>. Επιλέξτε μία ενότητα:</p>

<!--  ΕΜΦΑΝΙΣΗ ΤΙΣ ΛΕΙΤΟΥΡΓΙΕΣ ΤΟΥ ΡΟΛΟΥ ΜΕ ΤΟΥ ΟΠΟΙΟΥ ΕΧΕΙ ΣΥΝΔΕΘΕΙ ΩΣ -->
<ul class="tiles">
    <?php foreach (menu_items($roleId) as [$path, $label]): ?>
        <li><a href="<?= e(base_url() . $path) ?>"><?= e($label) ?></a></li>
    <?php endforeach; ?>
</ul>
<?php dashboard_footer(); ?>
