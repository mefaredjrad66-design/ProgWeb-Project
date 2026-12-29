
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contact-form');
    const result = document.getElementById('contact-result');
    const submitButton = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        const formData = new FormData(form);

        submitButton.disabled = true;
        submitButton.textContent = 'Sending...';

        result.textContent = '';

        fetch('ajax/send_message.php', {
            method: 'POST',
            body: formData
        })

        .then(response => {
            if (!response.ok) {
                throw new Error('Server error');
            }

            return response.json();
        })

        .then(data => {

            result.textContent = data.message;

            if (data.success) {
                form.reset();
                result.style.color = 'green';
            } else {
                result.style.color = 'red';
            }

        })

        .catch(error => {

            result.textContent = 'Something went wrong. Please try again.';
            result.style.color = 'red';

            console.error(error);

        })

        .finally(() => {

            submitButton.disabled = false;
            submitButton.textContent = 'Send Message';

        });

    });

});
