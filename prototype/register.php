<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::signedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Εγγραφή';
$usernamePattern = Validator::USERNAME_PATTERN;
$username = trim(post_string('username'));
$email = strtolower(trim(post_string('email')));
$roleValue = post_string('role_id');
$errors = [];
$formError = '';
$clearErrorOn = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_string('password');
    if (!validate_csrf_token(post_string('csrf_token'))) {
        http_response_code(403);
        $formError = 'Η φόρμα έχει λήξει. Απαιτείται νέα υποβολή.';
    } else {
        $errors = Validator::registration($username, $email, $password, $roleValue, post_string('registration_code'));
        if (!$errors) {
            try {
                Auth::register($username, $email, $password, (int) $roleValue);
                $_SESSION['registration_success'] = true;
                redirect('login.php');
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                    $formError = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
                    $clearErrorOn = 'username email';
                } else {
                    $formError = 'Η εγγραφή δεν είναι διαθέσιμη αυτή τη στιγμή.';
                }
            }
        }
    }
}

$invalidFields = array_intersect(['username', 'email', 'password', 'role_id', 'registration_code'], array_keys($errors));
$firstInvalid = $invalidFields ? reset($invalidFields) : null;
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-intro">
        <h1>Δημιουργία λογαριασμού</h1>
        <p>Επίλεξε τον ρόλο σου και συμπλήρωσε τον ειδικό κωδικό που σου δόθηκε από τη Διεύθυνση της βιβλιοθήκης.</p>
        <p class="auth-switch">Έχεις ήδη λογαριασμό; <a href="login.php">Συνδέσου</a>.</p>
        <img src="pictures/library-reading.jpg" width="1200" height="800" alt="">
    </div>
    <div class="auth-card">
        <h2>Τα στοιχεία σου</h2>
        <p class="form-hint">Όλα τα πεδία είναι υποχρεωτικά.</p>
        <form id="register-form" data-form="register" action="register.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
            <p id="form-error" class="form-error" role="alert" tabindex="-1" data-clear-on="<?= h($clearErrorOn) ?>"<?= $formError !== '' ? ' autofocus' : '' ?>><?= $errors ? 'Έλεγξε τα πεδία που επισημαίνονται.' : h($formError) ?></p>
            <div class="field">
                <label for="username">Όνομα χρήστη</label>
                <input id="username" name="username" type="text" value="<?php echo h($username); ?>" minlength="5" maxlength="20" pattern="<?= h($usernamePattern) ?>" autocomplete="username" aria-describedby="username-help username-error" <?= field_state('username', $errors, $firstInvalid) ?> required>
                <p id="username-help" class="field-help">5–20 χαρακτήρες από ελληνικά ή λατινικά γράμματα, αριθμούς και κάτω παύλα (_).</p>
                <p id="username-error" class="field-error"><?php echo h($errors['username'] ?? ''); ?></p>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?php echo h($email); ?>" maxlength="254" autocomplete="email" aria-describedby="email-error" <?= field_state('email', $errors, $firstInvalid) ?> required>
                <p id="email-error" class="field-error"><?php echo h($errors['email'] ?? ''); ?></p>
            </div>
            <div class="field">
                <label for="password">Συνθηματικό</label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" aria-describedby="password-help password-error" <?= field_state('password', $errors, $firstInvalid) ?> required>
                <p id="password-help" class="field-help">Τουλάχιστον 8 χαρακτήρες και έως 72 bytes. Επιτρέπονται ελληνικά γράμματα.</p>
                <p id="password-error" class="field-error"><?php echo h($errors['password'] ?? ''); ?></p>
            </div>
            <div class="field">
                <label for="role_id">Ρόλος</label>
                <select id="role_id" name="role_id" aria-describedby="role_id-error" <?= field_state('role_id', $errors, $firstInvalid) ?> required>
                    <option value="">Επίλεξε ρόλο</option>
                    <option value="1"<?php echo $roleValue === '1' ? ' selected' : ''; ?>>Μέλος</option>
                    <option value="2"<?php echo $roleValue === '2' ? ' selected' : ''; ?>>Βιβλιοθηκονόμος</option>
                </select>
                <p id="role_id-error" class="field-error"><?php echo h($errors['role_id'] ?? ''); ?></p>
            </div>
            <div class="field">
                <label for="registration_code">Ειδικός κωδικός εγγραφής</label>
                <input id="registration_code" name="registration_code" type="password" pattern="[A-Z]{4}[0-9]{4}" autocomplete="off" aria-describedby="registration_code-help registration_code-error" <?= field_state('registration_code', $errors, $firstInvalid) ?> required>
                <p id="registration_code-help" class="field-help">Ο κωδικός της Διεύθυνσης έχει 4 κεφαλαία λατινικά γράμματα και 4 ψηφία.</p>
                <p id="registration_code-error" class="field-error"><?php echo h($errors['registration_code'] ?? ''); ?></p>
            </div>
            <button class="button button-full" type="submit">Δημιουργία λογαριασμού</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
