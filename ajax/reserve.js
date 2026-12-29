
function reserverLivre(LivreId) {

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const formData = new FormData();
    formData.append('book_id', LivreId);
    formData.append('csrf_token', csrfToken);

    fetch('../ajax/reserve.php', {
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
