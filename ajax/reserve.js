function reserverLivre(LivreId) {

    if (!confirm('Do you want to reserve this book?')) {
        return;
    }

    const metaToken = document.querySelector('meta[name="csrf-token"]');
    const inputToken = document.getElementById('reserve-csrf-token');
    const csrfToken = metaToken ? metaToken.content : (inputToken ? inputToken.value : '');

    const formData = new FormData();
    formData.append('book_id', LivreId);
    formData.append('csrf_token', csrfToken);

    const endpoint = window.location.pathname.includes('/etudiant/')
        ? '../ajax/reserve.php'
        : 'ajax/reserve.php';

    fetch(endpoint, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);

        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error(error);
        alert('Something went wrong. Please try again.');
    });

}
