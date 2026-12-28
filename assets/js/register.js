document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registerForm');
    const responseMessage = document.getElementById('responseMessage');

    const emailInput = document.getElementById('email');
    const matriculeInput = document.getElementById('matricule');

    function checkAvailability(field, value, input) {

        const formData = new FormData();
        formData.append('field', field);
        formData.append('value', value);

        fetch('check_availability.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {

            if (data.success && data.available) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }

        })
        .catch(error => {
            console.error(error);
        });
    }

    emailInput.addEventListener('blur', function () {
        const value = emailInput.value.trim();

        if (value !== '') {
            checkAvailability('email', value, emailInput);
        }
    });

    matriculeInput.addEventListener('blur', function () {
        const value = matriculeInput.value.trim();

        if (value !== '') {
            checkAvailability('matricule', value, matriculeInput);
        }
    });

    form.addEventListener('submit', function (e) {

        e.preventDefault();

        const formData = new FormData(form);

        fetch('register.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {

            responseMessage.textContent = data.message;

            responseMessage.className = data.success
                ? 'alert alert-success'
                : 'alert alert-danger';

            if (data.success) {
                form.reset();
                emailInput.classList.remove('is-valid', 'is-invalid');
                matriculeInput.classList.remove('is-valid', 'is-invalid');
            }

        })
        .catch(error => {
            responseMessage.textContent = 'An error occurred. Please try again.';
            responseMessage.className = 'alert alert-danger';
        });

    });

});