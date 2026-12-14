@include('template.header')

<main class="employee-section">
    <header class="employer-directory-heading">
        <h1>Employer Listing</h1>
        <p>Browse registered employers and explore their open roles.</p>
    </header>

    <form class="employer-search" id="employerSearch" role="search">
        <label>
            <span class="sr-only">Company name</span>
            <input id="searchKeyword" type="search" placeholder="Company name" autocomplete="off">
        </label>
        <label>
            <span class="sr-only">Country</span>
            <input id="searchLocation" type="search" placeholder="Country" autocomplete="off">
        </label>
        <button type="submit">Search employers</button>
    </form>

    <button class="mobile-filter-button" id="toggleFilters" type="button" aria-expanded="false">
        Show filters
    </button>

    <div class="employee-layout">
        <aside class="employee-sidebar" aria-label="Filter employers">
            <section class="filter-card">
                <h2 class="filter-heading">Country</h2>
                @forelse ($countries as $country)
                    <label class="filter-option">
                        <input type="checkbox" name="country" value="{{ strtolower($country) }}">
                        {{ $country }}
                    </label>
                @empty
                    <p class="employer-filter-empty">No country filters yet.</p>
                @endforelse
            </section>

            <section class="filter-card">
                <label class="filter-heading" for="sortSelect">Sort by</label>
                <select class="sort-select" id="sortSelect">
                    <option value="az">Company name: A to Z</option>
                    <option value="za">Company name: Z to A</option>
                </select>
            </section>
        </aside>

        <section class="employee-main" aria-label="Employer results">
            <div class="results-bar">
                <p class="results-text" aria-live="polite">
                    Showing <strong id="rangeStart">{{ $employers->isEmpty() ? 0 : 1 }}</strong> -
                    <strong id="rangeEnd">{{ min(8, $employers->count()) }}</strong>
                    of <strong id="totalResults">{{ $employers->count() }}</strong> employers
                </p>
            </div>

            <div class="employee-list" id="employerList">
                @foreach ($employers as $employer)
                    <article
                        class="employee-card"
                        data-name="{{ strtolower($employer->company_name) }}"
                        data-country="{{ strtolower($employer->country ?? '') }}"
                    >
                        <div class="employee-photo employer-mark" aria-hidden="true">
                            {{ strtoupper(substr($employer->company_name, 0, 1)) }}
                        </div>
                        <div class="employee-info">
                            <h2 class="employee-name">{{ $employer->company_name }}</h2>
                            <div class="employee-meta">
                                <span class="meta-item">
                                    <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    {{ $employer->country ?: 'Country not provided' }}
                                </span>
                                <span class="meta-item">Registered employer</span>
                            </div>
                            <p class="employee-skills">Explore current vacancies from this employer.</p>
                        </div>
                        <a class="profile-button" href="{{ route('jobs.index') }}">View jobs</a>
                    </article>
                @endforeach
            </div>

            <div class="empty-state" id="emptyState" @if ($employers->isNotEmpty()) hidden @endif>
                <h3 id="emptyTitle">{{ $employers->isEmpty() ? 'No employers listed yet' : 'No employers match your search' }}</h3>
                <p id="emptyMessage">
                    {{ $employers->isEmpty() ? 'Registered employers with a company profile will appear here.' : 'Try changing your search or filters.' }}
                </p>
            </div>
            <nav class="pagination" id="pagination" aria-label="Employer result pages"></nav>
        </section>
    </div>
</main>

<script>
(() => {
    const list = document.getElementById('employerList');
    const cards = Array.from(list.querySelectorAll('.employee-card'));
    const pageSize = 8;
    let filteredCards = cards.slice();
    let currentPage = 1;

    function render() {
        const totalPages = Math.ceil(filteredCards.length / pageSize);
        currentPage = Math.min(Math.max(currentPage, 1), Math.max(totalPages, 1));
        const start = (currentPage - 1) * pageSize;
        const visibleCards = new Set(filteredCards.slice(start, start + pageSize));

        cards.forEach((card) => {
            card.hidden = !visibleCards.has(card);
        });

        document.getElementById('rangeStart').textContent = filteredCards.length ? String(start + 1) : '0';
        document.getElementById('rangeEnd').textContent = String(Math.min(start + pageSize, filteredCards.length));
        document.getElementById('totalResults').textContent = String(filteredCards.length);
        document.getElementById('emptyState').hidden = filteredCards.length > 0;

        const pagination = document.getElementById('pagination');
        pagination.replaceChildren();
        if (totalPages <= 1) return;

        const addButton = (label, page, disabled, active) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `page-button${active ? ' active' : ''}`;
            button.textContent = label;
            button.disabled = disabled;
            button.setAttribute('aria-current', active ? 'page' : 'false');
            button.addEventListener('click', () => {
                currentPage = page;
                render();
            });
            pagination.appendChild(button);
        };

        addButton('Previous', currentPage - 1, currentPage === 1, false);
        for (let page = 1; page <= totalPages; page += 1) {
            addButton(String(page), page, false, page === currentPage);
        }
        addButton('Next', currentPage + 1, currentPage === totalPages, false);
    }

    function applyFilters() {
        const name = document.getElementById('searchKeyword').value.trim().toLowerCase();
        const country = document.getElementById('searchLocation').value.trim().toLowerCase();
        const selectedCountries = Array.from(
            document.querySelectorAll('input[name="country"]:checked')
        ).map((input) => input.value);

        filteredCards = cards.filter((card) => {
            const matchesName = !name || card.dataset.name.includes(name);
            const matchesCountry = !country || card.dataset.country.includes(country);
            const matchesSelectedCountry = selectedCountries.length === 0
                || selectedCountries.includes(card.dataset.country);
            return matchesName && matchesCountry && matchesSelectedCountry;
        });

        const sort = document.getElementById('sortSelect').value;
        filteredCards.sort((first, second) => {
            const comparison = first.dataset.name.localeCompare(second.dataset.name);
            return sort === 'za' ? -comparison : comparison;
        });
        filteredCards.forEach((card) => list.appendChild(card));

        const noEmployers = cards.length === 0;
        document.getElementById('emptyTitle').textContent = noEmployers
            ? 'No employers listed yet'
            : 'No employers match your search';
        document.getElementById('emptyMessage').textContent = noEmployers
            ? 'Registered employers with a company profile will appear here.'
            : 'Try changing your search or filters.';

        currentPage = 1;
        render();
    }

    document.getElementById('employerSearch').addEventListener('submit', (event) => {
        event.preventDefault();
        applyFilters();
    });
    ['searchKeyword', 'searchLocation'].forEach((id) => {
        document.getElementById(id).addEventListener('input', applyFilters);
    });
    document.getElementById('sortSelect').addEventListener('change', applyFilters);
    document.getElementById('toggleFilters').addEventListener('click', (event) => {
        const sidebar = document.querySelector('.employee-sidebar');
        const isOpen = sidebar.classList.toggle('open');
        event.currentTarget.setAttribute('aria-expanded', String(isOpen));
        event.currentTarget.textContent = isOpen ? 'Hide filters' : 'Show filters';
    });
    document.querySelectorAll('input[name="country"]').forEach((input) => {
        input.addEventListener('change', () => {
            input.parentElement.classList.toggle('active', input.checked);
            applyFilters();
        });
    });

    render();
})();
</script>

@include('template.footer')