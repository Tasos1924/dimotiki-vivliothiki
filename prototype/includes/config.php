<?php
/** Χρησιμοποιεί τις τοπικές ρυθμίσεις του XAMPP, εκτός αν έχουν οριστεί τιμές στον server. */
function setting(string $name, string $default): string
{
    $value = getenv($name);
    return $value === false ? $default : $value;
}

define('DB_HOST', setting('LIBRARY_DB_HOST', '127.0.0.1'));
define('DB_PORT', setting('LIBRARY_DB_PORT', '3306'));
define('DB_NAME', setting('LIBRARY_DB_NAME', 'library_cn5006'));
define('DB_USER', setting('LIBRARY_DB_USER', 'root'));
define('DB_PASS', setting('LIBRARY_DB_PASS', ''));

const MEMBER_ROLE = 1;
const LIBRARIAN_ROLE = 2;
const REGISTRATION_CODES = [MEMBER_ROLE => 'MEMB2026', LIBRARIAN_ROLE => 'LIBR2026'];

// Τοπικό σχέδιο σε μέτρα: από τη νοτιοδυτική γωνία, x ανατολικά και y βόρεια.
const MAP_PLAN = [
    'file' => 'pictures/neighbourhood.svg',
    'width' => 600,
    'height' => 400,
    'east' => 320,
    'north' => 210,
    'label' => 'Είσοδος Δημοτικής Βιβλιοθήκης',
];
