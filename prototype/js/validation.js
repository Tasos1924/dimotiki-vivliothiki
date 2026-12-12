/* Έλεγχοι των φορμών πριν από την αποστολή στον server. */
(function initialiseForm() {
    'use strict';

    const form = document.querySelector('form[data-form]');
    if (!form) {
        return;
    }
    form.noValidate = true;
    const fields = form.querySelectorAll('[aria-invalid]');
    const summary = document.getElementById('form-error');
    let hasFieldSummary = Boolean(form.querySelector('[aria-invalid="true"]'));

    /** Ελέγχει τη μορφή του email χωρίς λίστα επιτρεπόμενων καταλήξεων. */
    function validEmail(field) {
        const value = field.value;
        const local = value.split('@')[0];
        return value.length <= 254 && local.length <= 64 && field.validity.valid &&
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) &&
            !local.startsWith('.') && !local.endsWith('.') && !local.includes('..');
    }

    /** Η PHP και η JavaScript μετρούν χαρακτήρες και bytes κωδικοποίησης UTF-8. */
    function validPassword(value) {
        return !value.includes('\0') && Array.from(value).length >= 8 &&
            new TextEncoder().encode(value).length <= 72;
    }

    /** Επιστρέφει το μήνυμα του πεδίου ή κενό κείμενο όταν η τιμή είναι έγκυρη. */
    function fieldError(field) {
        switch (field.name) {
        case 'username':
            return field.validity.valid ? '' : 'Χρειάζονται 5–20 ελληνικά ή λατινικά γράμματα, αριθμοί ή κάτω παύλα (_).';
        case 'email':
            return validEmail(field) ? '' : 'Συμπλήρωσε μια έγκυρη διεύθυνση email.';
        case 'password':
            return validPassword(field.value) ? '' : 'Το συνθηματικό χρειάζεται τουλάχιστον 8 χαρακτήρες και έως 72 bytes.';
        case 'role_id':
            return ['1', '2'].includes(field.value) ? '' : 'Επίλεξε ρόλο.';
        case 'registration_code':
            return field.validity.valid ? '' : 'Συμπλήρωσε 4 κεφαλαία λατινικά γράμματα και 4 ψηφία.';
        default:
            return '';
        }
    }

    /** Ενημερώνει το μήνυμα που συνδέεται με το πεδίο και την ένδειξη εγκυρότητας. */
    function updateField(field) {
        const message = fieldError(field);
        document.getElementById(field.name + '-error').textContent = message;
        field.setAttribute('aria-invalid', message ? 'true' : 'false');
    }

    /** Επανεξετάζει μόνο τα πεδία με σφάλμα που επηρεάζονται από την αλλαγή. */
    function checkCorrection(event) {
        const field = event.target;
        if (summary.dataset.clearOn.split(' ').includes(field.name)) {
            summary.textContent = '';
        }
        if (field.getAttribute('aria-invalid') === 'true') {
            updateField(field);
        }
        const code = form.elements.registration_code;
        if (field.name === 'role_id' && code.getAttribute('aria-invalid') === 'true') {
            updateField(code);
        }
        if (hasFieldSummary && !form.querySelector('[aria-invalid="true"]')) {
            summary.textContent = '';
            hasFieldSummary = false;
        }
    }

    form.addEventListener('input', checkCorrection);
    form.addEventListener('change', checkCorrection);
    /** Ελέγχει τη φόρμα κατά την υποβολή και εστιάζει στο πρώτο σφάλμα. */
    form.addEventListener('submit', function validateForm(event) {
        const email = form.elements.email;
        email.value = email.value.trim().toLowerCase();
        if (form.elements.username) {
            form.elements.username.value = form.elements.username.value.trim();
        }
        fields.forEach(updateField);
        const firstInvalid = form.querySelector('[aria-invalid="true"]');
        if (firstInvalid) {
            event.preventDefault();
            summary.dataset.clearOn = '';
            summary.textContent = 'Έλεγξε τα πεδία που επισημαίνονται.';
            hasFieldSummary = true;
            firstInvalid.focus();
        }
    });
}());
