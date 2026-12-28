const form = document.getElementById('registerForm');
const responseMessage = document.getElementById('responseMessage');

form.addEventListener('submit', function(e) {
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
        }
    })
    .catch(error => {
        responseMessage.textContent = 'Une erreur est survenue.';
        responseMessage.className = 'alert alert-danger';
    });
});