/**
 * Client-side έλεγχος εγκυρότητας για τις φόρμες εγγραφής και σύνδεσης.
 */
document.addEventListener('DOMContentLoaded', () => {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /**
     * Κρύβει τυχόν προηγούμενο server-side πλαίσιο σφαλμάτων PHP.
     */
    function hidePhpErrors() {
        const phpBox = document.getElementById('php-error-box');
        if (phpBox) {
            phpBox.classList.add('hidden');
        }
    }

    /**
     * Εμφανίζει τη λίστα σφαλμάτων στο πλαίσιο σφαλμάτων και μεταφέρει το focus.
     * @param {string[]} errors
     */
    function showErrors(errors) {
        hidePhpErrors();
        const box = document.getElementById('js-error-box');
        if (!box) return;

        box.replaceChildren(...errors.map((msg) => {
            const div = document.createElement('div');
            div.textContent = msg;
            return div;
        }));
        box.classList.remove('hidden');
        box.focus();
    }

    /**
     * Καθαρίζει και κρύβει το πλαίσιο σφαλμάτων.
     */
    function clearErrors() {
        hidePhpErrors();
        const box = document.getElementById('js-error-box');
        if (!box) return;

        box.replaceChildren();
        box.classList.add('hidden');
    }

    // Έλεγχος φόρμας εγγραφής
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (event) => {
            const errors = [];
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const roleSelect = document.getElementById('role_id');
            const roleId = roleSelect.value;
            const regCode = document.getElementById('reg_code').value.trim();

            const validRoles = Array.from(roleSelect.options)
                .map((opt) => opt.value)
                .filter((val) => val !== '');

            if (username.length < 3 || username.length > 50) {
                errors.push('Το username πρέπει να έχει από 3 έως 50 χαρακτήρες.');
            }

            if (email.length > 150 || !emailPattern.test(email)) {
                errors.push('Παρακαλώ εισάγετε έγκυρη διεύθυνση email.');
            }

            const passwordBytes = typeof TextEncoder !== 'undefined'
                ? new TextEncoder().encode(password).length
                : password.length;

            if (password.length < 8) {
                errors.push('Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
            } else if (passwordBytes > 72) {
                errors.push('Ο κωδικός πρόσβασης είναι υπερβολικά μεγάλος.');
            }

            if (!validRoles.includes(roleId)) {
                errors.push('Παρακαλώ επιλέξτε έγκυρο ρόλο.');
            }

            if (regCode === '') {
                errors.push('Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.');
            }

            if (errors.length > 0) {
                event.preventDefault();
                showErrors(errors);
            } else {
                clearErrors();
            }
        });
    }

    // Έλεγχος φόρμας σύνδεσης
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (event) => {
            const errors = [];
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (email.length > 150 || !emailPattern.test(email)) {
                errors.push('Παρακαλώ εισάγετε έγκυρη διεύθυνση email.');
            }

            if (password === '') {
                errors.push('Παρακαλώ εισάγετε τον κωδικό πρόσβασης.');
            }

            if (errors.length > 0) {
                event.preventDefault();
                showErrors(errors);
            } else {
                clearErrors();
            }
        });
    }
});