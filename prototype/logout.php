<?php
require_once __DIR__ . '/includes/bootstrap.php';
Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    error_page(405, 'Αποσύνδεση', 'Η αποσύνδεση γίνεται από το κουμπί στο μενού.');
}
if (!validate_csrf_token(post_string('csrf_token'))) {
    error_page(403, 'Η φόρμα έχει λήξει', 'Άνοιξε ξανά τον λογαριασμό σου και επίλεξε αποσύνδεση.');
}
Auth::logout();
redirect('index.php');
