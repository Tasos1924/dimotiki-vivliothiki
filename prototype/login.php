<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::signedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Σύνδεση';
$email = strtolower(trim(post_string('email')));
$errors = [];
$formError = '';
$clearErrorOn = '';
$successMessage = empty($_SESSION['registration_success']) ? '' : 'Η εγγραφή ολοκληρώθηκε. Μπορείς να συνδεθείς.';
unset($_SESSION['registration_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_string('password');
    if (!validate_csrf_token(post_string('csrf_token'))) {
        http_response_code(403);
        $formError = 'Η φόρμα έχει λήξει. Απαιτείται νέα υποβολή.';
    } else {
        $errors = Validator::credentials($email, $password);
        if (!$errors) {
            try {
                if (Auth::login($email, $password)) {
                    redirect('dashboard.php');
                }
                $formError = 'Το email ή ο κωδικός πρόσβασης είναι λανθασμένος.';
                $clearErrorOn = 'email password';
            } catch (PDOException $exception) {
                $formError = 'Η σύνδεση δεν είναι διαθέσιμη αυτή τη στιγμή.';
            }
        }
    }
}

$firstInvalid = array_key_first($errors);
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-intro">
        <h1>Σύνδεση στη βιβλιοθήκη</h1>
        <p>Συνδέσου με το email και τον κωδικό πρόσβασής σου για να μπεις στον προσωπικό σου χώρο.</p>
        <p class="auth-switch">Δεν έχεις λογαριασμό; <a href="register.php">Κάνε εγγραφή</a>.</p>
        <img src="pictures/library-reading.jpg" width="1200" height="800" alt="">
    </div>
    <div class="auth-card">
        <h2>Στοιχεία σύνδεσης</h2>
        <?php if ($successMessage !== ''): ?>
            <p class="notice success" role="status"><?php echo h($successMessage); ?></p>
        <?php endif; ?>
        <form id="login-form" data-form="login" action="login.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
            <p id="form-error" class="form-error" role="alert" tabindex="-1" data-clear-on="<?= h($clearErrorOn) ?>"<?= $formError !== '' ? ' autofocus' : '' ?>><?= $errors ? 'Έλεγξε τα πεδία που επισημαίνονται.' : h($formError) ?></p>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?php echo h($email); ?>" maxlength="254" autocomplete="email" aria-describedby="email-error" <?= field_state('email', $errors, $firstInvalid) ?> required>
                <p id="email-error" class="field-error"><?php echo h($errors['email'] ?? ''); ?></p>
            </div>
            <div class="field">
                <label for="password">Συνθηματικό</label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="current-password" aria-describedby="password-help password-error" <?= field_state('password', $errors, $firstInvalid) ?> required>
                <p id="password-help" class="field-help">Τουλάχιστον 8 χαρακτήρες και έως 72 bytes. Επιτρέπονται ελληνικά γράμματα.</p>
                <p id="password-error" class="field-error"><?php echo h($errors['password'] ?? ''); ?></p>
            </div>
            <button class="button button-full" type="submit">Σύνδεση</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

