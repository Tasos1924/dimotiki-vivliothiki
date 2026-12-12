<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Δημοτική Βιβλιοθήκη';
require __DIR__ . '/includes/header.php';
?>
<section class="hero container">
    <div class="hero-copy">
        <h1>Δημοτική<br>Βιβλιοθήκη</h1>
        <p class="hero-lead">Δες το <a href="#opening-hours">ωράριο</a> του αναγνωστηρίου και βρες την είσοδο της βιβλιοθήκης στον <a href="#location-title">χάρτη</a>.</p>
        <div class="actions">
        <?php if (Auth::signedIn()): ?>
            <a class="button" href="dashboard.php">Ο λογαριασμός μου</a>
        <?php else: ?>
            <a class="button" href="login.php">Σύνδεση</a>
            <a class="text-link" href="register.php">Δημιουργία λογαριασμού</a>
        <?php endif; ?>
        </div>
    </div>
    <figure class="hero-art">
        <img src="pictures/library-reading.jpg" width="1200" height="800" alt="Ξύλινα ράφια και πάγκος δίπλα σε μεγάλα παράθυρα.">
        <figcaption>Ενδεικτική φωτογραφία · <a href="https://unsplash.com/photos/books-on-shelves-in-a-modern-library-reading-area-kmVR1xWdSxs">Leo Okuyama (2025), Unsplash</a></figcaption>
    </figure>
</section>
<section class="about-section">
    <div class="container about-grid">
        <figure class="library-photo">
            <img src="pictures/library-portico.jpg" width="1600" height="1124" loading="lazy" alt="Λευκό αέτωμα και κίονες κάτω από γαλάζιο ουρανό, με την επιγραφή «PUBLIC LIBRARY».">
            <figcaption>Ενδεικτική φωτογραφία · <a href="https://unsplash.com/photos/a-building-with-a-sign-that-reads-public-library-E933tEDII1k">chris robert (2023), Unsplash</a></figcaption>
        </figure>
        <div>
            <h2>Η συλλογή και τα μέλη</h2>
            <p>Στα ράφια της βιβλιοθήκης θα βρεις λογοτεχνικά έργα και βιβλία για την τέχνη, την ιστορία και τις επιστήμες.</p>
            <p>Τα μέλη έχουν ξεχωριστό μενού για τον κατάλογο, τις κρατήσεις και το ιστορικό δανεισμών τους.</p>
            <div class="opening-hours">
                <h3 id="opening-hours" tabindex="-1">Ώρες λειτουργίας</h3>
                <dl>
                    <div><dt>Δευτέρα–Παρασκευή</dt><dd>09:00–19:00</dd></div>
                    <div><dt>Σάββατο</dt><dd>09:00–14:00</dd></div>
                    <div><dt>Κυριακή</dt><dd>Κλειστά</dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>
<section class="container location-section" aria-labelledby="location-title">
    <div class="location-copy">
        <h2 id="location-title" tabindex="-1">Η βιβλιοθήκη στη γειτονιά</h2>
        <p>Θα τη βρεις δίπλα στην πλατεία, ένα τετράγωνο από τον δημοτικό κήπο.</p>
    </div>
    <figure class="map-frame">
        <div id="library-map" data-plan="<?= h(MAP_PLAN['file']) ?>"
             data-width="<?= MAP_PLAN['width'] ?>" data-height="<?= MAP_PLAN['height'] ?>"
             data-east="<?= MAP_PLAN['east'] ?>" data-north="<?= MAP_PLAN['north'] ?>"
             data-label="<?= h(MAP_PLAN['label']) ?>" role="region" aria-label="Χάρτης της γειτονιάς">
            <div class="static-map">
                <img src="<?= h(MAP_PLAN['file']) ?>" width="1200" height="800" alt="Σχέδιο της γειτονιάς με την πλατεία και τον δημοτικό κήπο">
                <span class="static-pin" role="img" aria-label="<?= h(MAP_PLAN['label']) ?>"
                      style="left: <?= 100 * MAP_PLAN['east'] / MAP_PLAN['width'] ?>%; bottom: <?= 100 * MAP_PLAN['north'] / MAP_PLAN['height'] ?>%;"></span>
            </div>
        </div>
        <figcaption>
            <?= h(MAP_PLAN['label']) ?> · <?= MAP_PLAN['east'] ?> μ. ανατολικά και <?= MAP_PLAN['north'] ?> μ. βόρεια από τη νοτιοδυτική γωνία του χάρτη.
            <button type="button" id="map-reset" aria-controls="library-map" hidden>Επιστροφή στην είσοδο</button>
            <span id="map-status" class="map-credit" role="status"></span>
        </figcaption>
    </figure>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

