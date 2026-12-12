<?php
/** Εγγραφή, σύνδεση και δικαιώματα πρόσβασης στους λογαριασμούς. */
class Auth
{
    /** Αποθηκεύει τον λογαριασμό με το hash του συνθηματικού. */
    public static function register(string $username, string $email, string $password, int $role): void
    {
        $query = Database::connect()->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
        );
        $query->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    }

    /** Επαληθεύει τα διαπιστευτήρια και δημιουργεί νέα ταυτότητα συνεδρίας. */
    public static function login(string $email, string $password): bool
    {
        $query = Database::connect()->prepare(
            'SELECT user_id, username, role_id, password_hash FROM users WHERE email = ?'
        );
        $query->execute([$email]);
        $account = $query->fetch();
        if (!$account || !password_verify($password, $account['password_hash'])
            || !in_array((int) $account['role_id'], [MEMBER_ROLE, LIBRARIAN_ROLE], true)) {
            return false;
        }
        if (!session_regenerate_id(true)) {
            return false;
        }
        $_SESSION = [
            'user_id' => (int) $account['user_id'],
            'username' => $account['username'],
            'role_id' => (int) $account['role_id'],
        ];
        return true;
    }

    /** Ελέγχει την ταυτότητα και τον ρόλο που κρατά ο server στη συνεδρία. */
    public static function signedIn(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])
            && $_SESSION['user_id'] > 0
            && in_array($_SESSION['role_id'], [MEMBER_ROLE, LIBRARIAN_ROLE], true);
    }

    /** Μεταφέρει τον επισκέπτη στη σύνδεση πριν αποσταλεί οποιοδήποτε περιεχόμενο. */
    public static function requireLogin(): void
    {
        if (!self::signedIn()) {
            redirect('login.php');
        }
    }

    /** Επιτρέπει πρόσβαση μόνο στον ρόλο της ζητούμενης ενότητας. */
    public static function requireRole(int $role): void
    {
        self::requireLogin();
        if ($_SESSION['role_id'] !== $role) {
            error_page(403, 'Forbidden Action', 'Ο ρόλος σου δεν επιτρέπει την πρόσβαση σε αυτή την ενότητα.');
        }
    }

    /** Καταστρέφει τη συνεδρία στον server και λήγει το ίδιο cookie στον browser. */
    public static function logout(): void
    {
        $params = session_get_cookie_params();
        $_SESSION = [];
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'],
        ]);
        if (!session_destroy()) {
            error_page(500, 'Αποσύνδεση', 'Η αποσύνδεση δεν ολοκληρώθηκε.');
        }
    }
}
