const list = document.querySelector('[data-async-list]');
const search = list.querySelector('[data-search]');
const rows = list.querySelector('[data-list-rows]');
const status = list.querySelector('[data-list-status]');
const previous = list.querySelector('[data-previous]');
const next = list.querySelector('[data-next]');
const pageLabel = list.querySelector('[data-page]');

let currentPage = 1;
let lastPage = 1;
let pendingSearch;
let activeRequest;
let visibleSearch = '';

function updatePagination(busy) {
    if (pageLabel) {
        previous.disabled = busy || currentPage <= 1;
        next.disabled = busy || currentPage >= lastPage;
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }
}

async function loadRows(page = 1) {
    activeRequest?.abort();
    const request = new AbortController();
    activeRequest = request;
    const term = search.value.trim();
    const url = new URL(list.dataset.url);
    url.search = new URLSearchParams({ search: term, page });
    status.textContent = 'Loading…';
    updatePagination(true);

    try {
        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: request.signal,
        });
        if (!response.ok) {
            throw new Error(`Request failed (${response.status})`);
        }
        const data = await response.json();
        if (request.signal.aborted) {
            return;
        }

        // The server supplies escaped Blade markup for the table and its actions.
        rows.innerHTML = data.rows;
        visibleSearch = term;
        currentPage = data.current_page ?? 1;
        lastPage = data.last_page ?? 1;
        status.textContent = 'Results updated.';
    } catch (error) {
        if (error.name !== 'AbortError') {
            status.textContent = 'Could not load results. Please try again.';
        }
    } finally {
        if (activeRequest === request && !request.signal.aborted) {
            updatePagination(term !== visibleSearch);
        }
    }
}

search.addEventListener('input', () => {
    clearTimeout(pendingSearch);
    activeRequest?.abort();
    updatePagination(true);
    pendingSearch = setTimeout(() => loadRows(), 300);
});

if (pageLabel) {
    previous.addEventListener('click', () => loadRows(currentPage - 1));
    next.addEventListener('click', () => loadRows(currentPage + 1));
    loadRows();
}
