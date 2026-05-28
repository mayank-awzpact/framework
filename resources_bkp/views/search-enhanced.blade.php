<!-- Enhanced search modal with better UX -->
<div class="search-modal" id="searchModal">
    <div class="search-modal-content position-relative">
        <button class="search-close" id="closeSearchModal">
            <i class="bi bi-x-lg"></i>
        </button>
        <h4 class="mb-4 text-center">
            <i class="bi bi-search me-2 text-primary"></i>Search Articles
        </h4>
        <div class="mb-3">
            <input type="text" class="form-control search-input"
                placeholder="Search for articles, news, updates..." autofocus>
            <div class="search-suggestions mt-2" id="searchSuggestions" style="display: none;">
                <small class="text-muted">Try searching for: Income Tax, GST, Finance, Budget</small>
            </div>
        </div>
        <div id="searchResults"></div>
        <div id="searchStatus" class="text-center mt-3" style="display: none;">
            <small class="text-muted">Type at least 3 characters to search</small>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchModal = document.getElementById('searchModal');
    const searchButton = document.getElementById('searchButton');
    const closeSearchModal = document.getElementById('closeSearchModal');
    const searchInput = searchModal.querySelector('input');
    const searchResults = document.getElementById('searchResults');
    const searchStatus = document.getElementById('searchStatus');
    const searchSuggestions = document.getElementById('searchSuggestions');

    searchButton.addEventListener('click', function() {
        searchModal.classList.add('active');
        setTimeout(() => {
            searchInput.focus();
            searchStatus.style.display = 'block';
        }, 300);
    });

    closeSearchModal.addEventListener('click', function() {
        searchModal.classList.remove('active');
        resetSearch();
    });

    searchModal.addEventListener('click', function(e) {
        if (e.target === searchModal) {
            searchModal.classList.remove('active');
            resetSearch();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            searchModal.classList.remove('active');
            resetSearch();
        }
    });

    function resetSearch() {
        searchInput.value = '';
        searchResults.innerHTML = '';
        searchStatus.style.display = 'block';
        searchSuggestions.style.display = 'none';
    }

    let searchTimeout;
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(searchTimeout);

        if (query.length === 0) {
            searchResults.innerHTML = '';
            searchStatus.style.display = 'block';
            searchSuggestions.style.display = 'block';
            return;
        }

        if (query.length < 3) {
            searchResults.innerHTML = '';
            searchStatus.innerHTML = '<small class="text-muted">Type at least 3 characters to search</small>';
            searchStatus.style.display = 'block';
            searchSuggestions.style.display = 'none';
            return;
        }

        searchStatus.style.display = 'none';
        searchSuggestions.style.display = 'none';
        searchResults.innerHTML = '<div class="text-center"><div class="loading"></div><p class="mt-2 text-muted">Searching...</p></div>';

        searchTimeout = setTimeout(() => {
            fetch(`/api/search?query=${encodeURIComponent(query)}`)
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Search request failed');
                    }
                    return res.json();
                })
                .then(data => {
                    if (data.error) {
                        throw new Error(data.error);
                    }

                    if (data.length) {
                        let resultsHTML = '<div class="list-group">';
                        data.forEach(result => {
                            resultsHTML += `
                                <a href="${result.url}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">${result.title}</h6>
                                        <small class="text-muted">
                                            <i class="bi bi-tag me-1"></i>${result.category}
                                            ${result.created_at ? `<span class="ms-2"><i class="bi bi-calendar me-1"></i>${new Date(result.created_at).toLocaleDateString()}</span>` : ''}
                                        </small>
                                    </div>
                                    <i class="bi bi-arrow-right text-primary"></i>
                                </a>
                            `;
                        });
                        resultsHTML += '</div>';
                        searchResults.innerHTML = resultsHTML;
                    } else {
                        searchResults.innerHTML = `
                            <div class="text-center py-4">
                                <i class="bi bi-search text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">No results found for "${query}"</p>
                                <small class="text-muted">Try different keywords or check spelling</small>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                    searchResults.innerHTML = `
                        <div class="text-center py-4">
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                            <p class="text-danger mt-2">Error fetching results</p>
                            <small class="text-muted">Please try again later</small>
                        </div>
                    `;
                });
        }, 500);
    });

    searchInput.addEventListener('keydown', function(e) {
        const results = searchResults.querySelectorAll('.list-group-item');
        if (results.length === 0) return;

        let currentIndex = Array.from(results).findIndex(item => item.classList.contains('active'));

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (currentIndex < results.length - 1) {
                if (currentIndex >= 0) results[currentIndex].classList.remove('active');
                results[currentIndex + 1].classList.add('active');
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentIndex > 0) {
                results[currentIndex].classList.remove('active');
                results[currentIndex - 1].classList.add('active');
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (currentIndex >= 0) {
                results[currentIndex].click();
            }
        }
    });
});
</script>
