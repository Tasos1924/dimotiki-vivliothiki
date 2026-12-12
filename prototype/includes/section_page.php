<?php
Auth::requireLogin();
$sections = require __DIR__ . '/sections.php';
if (!is_string($sectionKey) || !isset($sections[$sectionKey])) {
    error_page(404, 'Η σελίδα δεν βρέθηκε', 'Δεν υπάρχει ενότητα με αυτό το όνομα.');
}
[$requiredRole, $pageTitle, $description] = $sections[$sectionKey];
Auth::requireRole($requiredRole);
require __DIR__ . '/header.php';
?>
<section class="placeholder-page">
    <p class="eyebrow"><?= h(role_label($requiredRole)) ?></p>
    <h1><?= h($pageTitle) ?></h1>
    <p><?= h($description) ?> Η λειτουργία θα είναι διαθέσιμη στο Β΄ μέρος.</p>
    <a class="text-link" href="dashboard.php">Επιστροφή στον λογαριασμό</a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
