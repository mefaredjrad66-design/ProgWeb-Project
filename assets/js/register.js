
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registerForm');
    const responseMessage = document.getElementById('responseMessage');

    const email = document.getElementById('email');
    const matricule = document.getElementById('matricule');
    const password = document.getElementById('mot_de_passe');
    const confirmPassword = document.getElementById('confirmation_mot_de_passe');

    const emailMessage = document.getElementById('emailMessage');
    const matriculeMessage = document.getElementById('matriculeMessage');
    const confirmPasswordMessage = document.getElementById('confirmPasswordMessage');

    function validatePasswordMatch() {
        if (!password || !confirmPassword || !confirmPasswordMessage) return true;

        if (confirmPassword.value === '') {
            confirmPasswordMessage.textContent = '';
            confirmPasswordMessage.className = 'small mt-1';
            return false;
        }

        if (password.value !== confirmPassword.value) {
            confirmPasswordMessage.textContent = 'Passwords do not match.';
            confirmPasswordMessage.className = 'small mt-1 text-danger';
            return false;
        }

        confirmPasswordMessage.textContent = 'Passwords match.';
        confirmPasswordMessage.className = 'small mt-1 text-success';
        return true;
    }

    if (password && confirmPassword) {
        password.addEventListener('input', validatePasswordMatch);
        confirmPassword.addEventListener('input', validatePasswordMatch);
    }

    let emailTimer;
    let matriculeTimer;

    let emailController;
    let matriculeController;

    function checkAvailability(input, message, field) {

        if (!input || !message) return;

        input.addEventListener('input', function () {

            clearTimeout(field === 'email' ? emailTimer : matriculeTimer);

            if (field === 'email' && emailController) {
                emailController.abort();
            }

            if (field === 'matricule' && matriculeController) {
                matriculeController.abort();
            }

            const value = input.value.trim();

            message.textContent = '';
            message.className = 'small mt-1';

            if (value === '') return;

            if (field === 'email') {

                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!emailPattern.test(value)) {
                    message.textContent = 'Invalid email address.';
                    message.className = 'small mt-1 text-danger';
                    return;
                }
            }

            const timer = setTimeout(async function () {

                const controller = new AbortController();

                if (field === 'email') {
                    emailController = controller;
                } else {
                    matriculeController = controller;
                }

                message.textContent = 'Checking...';
                message.className = 'small mt-1 text-muted';

                try {

                    const formData = new FormData();
                    formData.append('field', field);
                    formData.append('value', value);

                    const response = await fetch('check_availability.php', {
                        method: 'POST',
                        body: formData,
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error('Server error');
                    }

                    const data = await response.json();

                    if (input.value.trim() !== value) return;

                    const available = data.success && data.available;

                    message.textContent = available
                        ? 'Available.'
                        : (data.message || 'This value is already in use.');

                    message.className = 'small mt-1 ' +
                        (available ? 'text-success' : 'text-danger');

                } catch (error) {

                    if (error.name !== 'AbortError') {
                        message.textContent = 'Availability check failed.';
                        message.className = 'small mt-1 text-danger';
                    }
                }

            }, 500);

            if (field === 'email') {
                emailTimer = timer;
            } else {
                matriculeTimer = timer;
            }
        });
    }

    checkAvailability(email, emailMessage, 'email');
    checkAvailability(matricule, matriculeMessage, 'matricule');

    if (form && responseMessage) {

        let isSubmitting = false;

        form.addEventListener('submit', async function (e) {

            e.preventDefault();

            if (isSubmitting) return;

            const nom = document.getElementById('nom')?.value.trim() || '';
            const prenom = document.getElementById('prenom')?.value.trim() || '';
            const matriculeVal = matricule?.value.trim() || '';
            const groupe = document.getElementById('groupe')?.value.trim() || '';
            const emailVal = email?.value.trim() || '';
            const passwordVal = password?.value || '';
            const confirmVal = confirmPassword?.value || '';

            if (!nom || !prenom || !matriculeVal || !groupe || !emailVal || !passwordVal || !confirmVal) {
                responseMessage.textContent = 'All fields are required.';
                responseMessage.className = 'alert alert-danger';
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                responseMessage.textContent = 'Invalid email address.';
                responseMessage.className = 'alert alert-danger';
                return;
            }

            if (passwordVal.length < 8) {
                responseMessage.textContent = 'Password must contain at least 8 characters.';
                responseMessage.className = 'alert alert-danger';
                return;
            }

            if (passwordVal !== confirmVal) {
                responseMessage.textContent = 'Passwords do not match.';
                responseMessage.className = 'alert alert-danger';
                validatePasswordMatch();
                return;
            }

            isSubmitting = true;

            const formData = new FormData(form);

            try {

                const response = await fetch('register.php', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Server error');
                }

                const data = await response.json();

                responseMessage.textContent = data.message;

                responseMessage.className = data.success
                    ? 'alert alert-success'
                    : 'alert alert-danger';

                if (data.success) {

                    form.reset();

                    if (emailMessage) {
                        emailMessage.textContent = '';
                        emailMessage.className = 'small mt-1';
                    }

                    if (matriculeMessage) {
                        matriculeMessage.textContent = '';
                        matriculeMessage.className = 'small mt-1';
                    }

                    if (confirmPasswordMessage) {
                        confirmPasswordMessage.textContent = '';
                        confirmPasswordMessage.className = 'small mt-1';
                    }
                }

            } catch (error) {

                responseMessage.textContent =
                    'An error occurred. Please try again.';

                responseMessage.className = 'alert alert-danger';

            } finally {

                isSubmitting = false;

            }
        });
    }

});
