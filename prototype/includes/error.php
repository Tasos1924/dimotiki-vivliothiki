<section class="placeholder-page">
    <div class="placeholder-card">
        <p class="eyebrow">HTTP <?= h((string) $status) ?></p>
        <h1><?= h($pageTitle) ?></h1>
        <p><?= h($message) ?></p>
        <a class="button" href="<?= Auth::signedIn() ? 'dashboard.php' : 'index.php' ?>">
            <?= Auth::signedIn() ? 'Επιστροφή στον λογαριασμό' : 'Επιστροφή στην αρχική' ?>
        </a>
    </div>
</section>
