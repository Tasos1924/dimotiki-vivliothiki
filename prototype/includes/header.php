<?php
// Κοινή πλοήγηση και αρχεία της τρέχουσας σελίδας.
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($currentPage === '404.php'): ?>
    <base href="<?= h(rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/') ?>">
    <?php endif; ?>
    <title><?= h($pageTitle) ?><?= $currentPage === 'index.php' ? '' : ' | Δημοτική Βιβλιοθήκη' ?></title>
    <?php if ($currentPage === 'index.php'): ?>
    <link rel="stylesheet" href="vendor/leaflet/leaflet.css">
    <script src="vendor/leaflet/leaflet.js" defer></script>
    <script src="js/map.js" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Μετάβαση στο περιεχόμενο</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="Δημοτική Βιβλιοθήκη — Αρχική">
            <span class="book-mark" aria-hidden="true"></span>
            <strong>Δημοτική Βιβλιοθήκη</strong>
        </a>
        <nav class="site-nav" aria-label="Κύρια πλοήγηση">
            <a href="index.php"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Αρχική</a>
            <?php if (Auth::signedIn()): ?>
                <a href="dashboard.php"<?= $currentPage === 'dashboard.php' ? ' aria-current="page"' : '' ?>>Λογαριασμός</a>
                <form action="logout.php" method="post" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <button class="button button-small button-outline" type="submit">Αποσύνδεση</button>
                </form>
            <?php else: ?>
                <a href="login.php"<?= $currentPage === 'login.php' ? ' aria-current="page"' : '' ?>>Σύνδεση</a>
                <a class="button button-small" href="register.php"<?= $currentPage === 'register.php' ? ' aria-current="page"' : '' ?>>Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="main" tabindex="-1">
