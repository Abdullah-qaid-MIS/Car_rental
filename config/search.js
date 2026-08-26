$(document).ready(function() {
    const searchInput = $('#adminSearchInput');
    const resultsOverlay = $('#searchResults');
    let debounceTimer;

    searchInput.on('keyup', function() {
        const query = $(this).val().trim();

        clearTimeout(debounceTimer);
        if (query.length < 2) {
            resultsOverlay.fadeOut(200);
            return;
        }

        debounceTimer = setTimeout(() => {
            fetchResults(query);
        }, 300);
    });

    // Close results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-container').length) {
            resultsOverlay.fadeOut(200);
        }
    });

    function fetchResults(query) {
        $.ajax({
            url: 'admin_search.php',
            method: 'GET',
            data: { q: query },
            success: function(response) {
                if (response.success) {
                    renderResults(response.results);
                }
            },
            error: function(xhr, status, error) {
                console.error("Search AJAX error:", status, error);
            }
        });
    }

    function renderResults(results) {
        let html = '';
        let hasResults = false;

        const categories = [
            { key: 'cars', label: 'السيارات', icon: 'fa-car' },
            { key: 'users', label: 'المستخدمين', icon: 'fa-users' },
            { key: 'bookings', label: 'الحجوزات', icon: 'fa-calendar-check' }
        ];

        categories.forEach(cat => {
            if (results[cat.key] && results[cat.key].length > 0) {
                hasResults = true;
                html += `<div class="search-result-category">${cat.label}</div>`;
                results[cat.key].forEach(item => {
                    html += `
                        <a href="${item.url}" class="search-result-item">
                            <i class="fas ${cat.icon}"></i>
                            <div class="search-result-info">
                                <h4>${item.title}</h4>
                                <p>${item.subtitle}</p>
                            </div>
                        </a>
                    `;
                });
            }
        });

        if (!hasResults) {
            html = '<div class="no-results">لا توجد نتائج مطابقة</div>';
        }

        resultsOverlay.html(html).fadeIn(200);
    }
});
