<?php
require_once __DIR__ . '/includes/bootstrap.php';
Auth::requireLogin();
$sections = require __DIR__ . '/includes/sections.php';
$roleId = $_SESSION['role_id'];
$pageTitle = 'Ο λογαριασμός μου';
require __DIR__ . '/includes/header.php';
?>
<section class="dashboard">
    <p class="eyebrow"><?= h(role_label($roleId)) ?></p>
    <h1>Ο λογαριασμός μου</h1>
    <p class="signed-in">Συνδεδεμένος χρήστης: <strong><?= h($_SESSION['username']) ?></strong></p>
    <nav class="dashboard-grid" aria-label="Ενότητες λογαριασμού">
        <?php foreach ($sections as $slug => [$role, $title, $description]): ?>
            <?php if ($role === $roleId): ?>
            <a class="dashboard-card" href="<?= h($slug) ?>.php">
                <h2><?= h($title) ?></h2>
                <p><?= h($description) ?></p>
            </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
