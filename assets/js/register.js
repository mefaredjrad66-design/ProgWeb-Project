
const form = document.getElementById('registerForm');
const responseMessage = document.getElementById('responseMessage');

const email = document.getElementById('email');
const matricule = document.getElementById('matricule');

const emailMessage = document.getElementById('emailMessage');
const matriculeMessage = document.getElementById('matriculeMessage');

let emailTimer;
let matriculeTimer;

let emailController;
let matriculeController;

function checkAvailability(input, message, field) {

    input.addEventListener('input', function () {

        clearTimeout(
            field === 'email' ? emailTimer : matriculeTimer
        );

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
                message.textContent = 'Adresse email invalide.';
                message.classList.add('text-danger');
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

            message.textContent = 'Vérification...';
            message.className = 'small mt-1 text-muted';

            try {

                const formData = new FormData();

                formData.append('field', field);
                formData.append('value', value);

                const response = await fetch('check_register.php', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData,
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Erreur serveur');
                }

                const data = await response.json();

                if (input.value.trim() !== value) return;

                message.textContent = data.message;

                message.className = 'small mt-1 ' +
                    (data.available ? 'text-success' : 'text-danger');

            } catch (error) {

                if (error.name !== 'AbortError') {
                    message.textContent = 'Erreur de vérification.';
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

if (email && emailMessage) {
    checkAvailability(email, emailMessage, 'email');
}

if (matricule && matriculeMessage) {
    checkAvailability(matricule, matriculeMessage, 'matricule');
}

if (form && responseMessage) {

    let isSubmitting = false;

    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        if (isSubmitting) return;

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
                throw new Error('Erreur serveur');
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
            }

        } catch (error) {

            responseMessage.textContent =
                'Une erreur est survenue.';

            responseMessage.className = 'alert alert-danger';

        } finally {

            isSubmitting = false;

        }
    });
}
