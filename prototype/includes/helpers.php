<?php
/** Εμφανίζει απλό κείμενο με ασφαλή μετατροπή των ειδικών χαρακτήρων HTML. */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Επισημαίνει ένα σφάλμα και εστιάζει στο πρώτο πεδίο που χρειάζεται διόρθωση. */
function field_state(string $name, array $errors, ?string $firstInvalid): string
{
    $invalid = isset($errors[$name]) ? 'true' : 'false';
    return 'aria-invalid="' . $invalid . '"' . ($firstInvalid === $name ? ' autofocus' : '');
}

/** Διαβάζει ένα πεδίο κειμένου από τη φόρμα. */
function post_string(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

/** Οδηγεί τον browser σε διαδρομή της εφαρμογής και τερματίζει το αίτημα. */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/** Επιστρέφει την ελληνική ονομασία του συνδεδεμένου ρόλου. */
function role_label(int $role): string
{
    return $role === LIBRARIAN_ROLE ? 'Βιβλιοθηκονόμος' : 'Μέλος';
}

/** Δημιουργεί ένα token για τις φόρμες της τρέχουσας συνεδρίας. */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Ελέγχει ότι η φόρμα υποβλήθηκε από την ίδια συνεδρία. */
function validate_csrf_token(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/** Εμφανίζει την κοινή σελίδα σφάλματος με τον αντίστοιχο κωδικό HTTP. */
function error_page(int $status, string $pageTitle, string $message): void
{
    http_response_code($status);
    require __DIR__ . '/header.php';
    require __DIR__ . '/error.php';
    require __DIR__ . '/footer.php';
    exit;
}
