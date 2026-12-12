<?php
/** Κανόνες εγκυρότητας για τα στοιχεία σύνδεσης και εγγραφής. */
class Validator
{
    public const USERNAME_PATTERN = '[A-Za-z0-9_Α-ΡΣ-Ωα-ωΆΈΉΊΌΎΏΪΫάέήίόύώϊϋΐΰ]{5,20}';

    /** Ελέγχει τη διεύθυνση και τα όρια του συνθηματικού, μετρώντας bytes σε UTF-8. */
    public static function credentials(string $email, string $password): array
    {
        $errors = [];
        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !preg_match('/\A[^\s@]+@[^\s@]+\.[^\s@]+\z/', $email)) {
            $errors['email'] = 'Απαιτείται έγκυρη διεύθυνση email.';
        }
        if (strlen($password) > 72 || strpos($password, "\0") !== false
            || !preg_match('/\A.{8,}\z/us', $password)) {
            $errors['password'] = 'Το συνθηματικό χρειάζεται τουλάχιστον 8 χαρακτήρες και έως 72 bytes.';
        }
        return $errors;
    }

    /** Ελέγχει επιπλέον το όνομα χρήστη και τον ειδικό κωδικό του επιλεγμένου ρόλου. */
    public static function registration(string $username, string $email, string $password, string $role, string $code): array
    {
        $errors = self::credentials($email, $password);
        if (!preg_match('/\A' . self::USERNAME_PATTERN . '\z/u', $username)) {
            $errors['username'] = 'Χρειάζονται 5–20 ελληνικά ή λατινικά γράμματα, αριθμοί ή κάτω παύλα (_).';
        }
        if (!isset(REGISTRATION_CODES[$role])) {
            $errors['role_id'] = 'Επίλεξε ρόλο.';
        } elseif (!hash_equals(REGISTRATION_CODES[$role], $code)) {
            $errors['registration_code'] = 'Ο ειδικός κωδικός δεν αντιστοιχεί στον ρόλο.';
        }
        return $errors;
    }
}
