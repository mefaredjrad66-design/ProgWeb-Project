
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('catalogue-form');
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');
    const availabilityFilter = document.getElementById('availability-filter');
    const booksContainer = document.getElementById('books-container');
    const booksCount = document.getElementById('books-count');
    const paginationContainer = document.getElementById('pagination-container');

    let searchTimer;
    let currentRequest;

    function loadBooks(page = 1) {

        const params = new URLSearchParams();

        params.set('q', searchInput.value);
        params.set('category', categoryFilter.value);
        params.set('availability', availabilityFilter.value);
        params.set('page', page);
        params.set('view', 'student');

        if (currentRequest) {
            currentRequest.abort();
        }

        currentRequest = new AbortController();

        booksContainer.innerHTML = '<p>Loading books...</p>';

        fetch('../ajax/search_books.php?' + params.toString(), {
            signal: currentRequest.signal
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Server error');
            }

            return response.json();
        })
        .then(data => {

            if (!data.success) {
                throw new Error('Unable to load books');
            }

            booksContainer.innerHTML = data.booksHtml;
            booksCount.textContent = 'Books Found: ' + data.totalBooks;
            paginationContainer.innerHTML = data.paginationHtml;

            const url = new URL('catalogue.php', window.location.href);
            url.search = params.toString();
            window.history.replaceState({}, '', url);

        })
        .catch(error => {

            if (error.name !== 'AbortError') {
                booksContainer.innerHTML =
                    '<p>Something went wrong. Please try again.</p>';
                console.error(error);
            }

        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(searchTimer);
        loadBooks(1);
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadBooks(1);
        }, 400);
    });

    categoryFilter.addEventListener('change', function () {
        loadBooks(1);
    });

    availabilityFilter.addEventListener('change', function () {
        loadBooks(1);
    });

    paginationContainer.addEventListener('click', function (event) {

        const link = event.target.closest('a[data-page]');

        if (!link) {
            return;
        }

        event.preventDefault();

        const page = parseInt(link.dataset.page, 10);

        if (page > 0) {
            loadBooks(page);
        }

    });

    booksContainer.addEventListener('click', function (event) {

        const button = event.target.closest('button[data-book-id]');

        if (!button) {
            return;
        }

        const bookId = parseInt(button.dataset.bookId, 10);

        if (bookId > 0) {
            reserverLivre(bookId);
        }

    });

    loadBooks(1);

});
