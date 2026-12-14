@include('template.header')

<main class="page" style="padding-top: 28px; padding-bottom: 48px">
    <h1 class="listing-title">Browse jobs</h1>

    <section class="search-bar" aria-label="Search jobs">
        <div class="search-bar__inner">
            <label class="search-bar__field">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="searchKeyword" placeholder="Job title or keywords" aria-label="Job title or keywords">
            </label>
            <label class="search-bar__field">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <input type="search" id="searchLocation" placeholder="Location" aria-label="Location">
            </label>
            <button class="search-bar__btn" id="findJobs" type="button">Find Jobs</button>
        </div>
    </section>

    <div class="layout">
        <aside class="sidebar" aria-label="Filter jobs">
            <section class="filter-card">
                <div class="filter-card__head"><span>Date Posted</span></div>
                <label class="filter-item active"><input type="radio" name="date" value="all" checked> Any time</label>
                <label class="filter-item"><input type="radio" name="date" value="0"> Today</label>
                <label class="filter-item"><input type="radio" name="date" value="7"> Last 7 Days</label>
                <label class="filter-item"><input type="radio" name="date" value="14"> Last 14 Days</label>
                <label class="filter-item"><input type="radio" name="date" value="21"> Last 21 Days</label>
                <label class="filter-item"><input type="radio" name="date" value="30"> Last 30 Days</label>
            </section>

            <section class="filter-card">
                <div class="filter-card__head"><span>Categories</span></div>
                @foreach (\App\Models\JobPosting::CATEGORIES as $category)
                    <label class="filter-item">
                        <input type="checkbox" name="category" value="{{ strtolower($category) }}">
                        {{ $category }}
                    </label>
                @endforeach
            </section>

            <section class="filter-card">
                <button class="dl-btn" id="downloadCsv" type="button">
                    Download .csv
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                </button>
                <button class="dl-btn" id="downloadTxt" type="button">
                    Download .txt
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                </button>
            </section>

            <section class="promo-card">
                <div class="promo-card__content">
                    <h2>Find your next opportunity</h2>
                    <p>Create a candidate account to start your job search.</p>
                    <a href="{{ route('register') }}" class="promo-card__btn">Create account</a>
                </div>
            </section>
        </aside>

        <section aria-label="Job results">
            <div class="results-bar">
                <div class="results-bar__count" aria-live="polite">
                    Showing <span id="rangeStart">{{ count($jobs) ? 1 : 0 }}</span>–<span id="rangeEnd">{{ min(5, count($jobs)) }}</span>
                    of <span id="totalCount">{{ count($jobs) }}</span> jobs
                </div>
                <div class="results-bar__sort">
                    <label for="sortSelect">Sort by:</label>
                    <select id="sortSelect">
                        <option value="az">A to Z</option>
                        <option value="za">Z to A</option>
                        <option value="newest">Newest</option>
                        <option value="oldest">Oldest</option>
                    </select>
                </div>
            </div>

            <div class="job-cards" id="jobCards">
                @foreach ($jobs as $job)
                    <article
                        class="job-card"
                        data-title="{{ strtolower($job['title']) }}"
                        data-location="{{ strtolower($job['location']) }}"
                        data-category="{{ strtolower($job['category']) }}"
                        data-salary="{{ $job['salary'] }}"
                        data-days="{{ $job['days'] }}"
                    >
                        <div class="job-card__logo" aria-hidden="true">{{ strtoupper(substr($job['company'], 0, 1)) }}</div>
                        <div class="job-card__body">
                            <h2 class="job-card__title">Vacancy For {{ $job['title'] }}</h2>
                            <div class="job-card__date">Published {{ $job['days'] }} days ago · {{ $job['company'] }}</div>
                            <div class="job-card__meta">
                                <span class="job-card__meta-item">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $job['location'] }}
                                </span>
                                <span class="job-card__meta-item">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                    {{ $job['category'] }}
                                </span>
                                <span class="job-card__meta-item">{{ $job['salary'] }}</span>
                            </div>
                        </div>
                        <span class="job-badge job-badge--{{ $job['typeClass'] }}">{{ $job['type'] }}</span>
                        <a class="job-apply" href="{{ route('register') }}">Apply</a>
                    </article>
                @endforeach
            </div>

            <div class="empty-state" id="emptyState" @if (count($jobs) > 0) hidden @endif>
                @if (count($jobs) > 0)
                    No jobs match your search. Try changing the keywords or filters.
                @else
                    There are no active job postings yet. Please check back soon.
                @endif
            </div>
            <nav class="pagination" id="pagination" aria-label="Job result pages"></nav>
        </section>
    </div>
</main>

<script>
(() => {
    const cardsContainer = document.getElementById('jobCards');
    const cards = Array.from(cardsContainer.querySelectorAll('.job-card'));
    const pageSize = 5;
    let filteredCards = cards.slice();
    let currentPage = 1;

    const selectedCategories = () => Array.from(
        document.querySelectorAll('input[name="category"]:checked')
    ).map((input) => input.value);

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
        document.getElementById('totalCount').textContent = String(filteredCards.length);
        document.getElementById('emptyState').hidden = filteredCards.length > 0;

        const pagination = document.getElementById('pagination');
        pagination.replaceChildren();
        if (totalPages <= 1) return;

        const addButton = (label, page, disabled, active) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `page-btn${active ? ' active' : ''}`;
            button.textContent = label;
            button.disabled = disabled;
            button.setAttribute('aria-current', active ? 'page' : 'false');
            button.addEventListener('click', () => {
                currentPage = page;
                render();
            });
            pagination.appendChild(button);
        };

        addButton('← Prev', currentPage - 1, currentPage === 1, false);
        for (let page = 1; page <= totalPages; page += 1) {
            addButton(String(page), page, false, page === currentPage);
        }
        addButton('Next →', currentPage + 1, currentPage === totalPages, false);
    }

    function applyFilters() {
        const keyword = document.getElementById('searchKeyword').value.trim().toLowerCase();
        const location = document.getElementById('searchLocation').value.trim().toLowerCase();
        const dateLimit = document.querySelector('input[name="date"]:checked')?.value;
        const categories = selectedCategories();

        filteredCards = cards.filter((card) => {
            const matchesKeyword = !keyword || card.dataset.title.includes(keyword);
            const matchesLocation = !location || card.dataset.location.includes(location);
            const matchesDate = !dateLimit || dateLimit === 'all' || Number(card.dataset.days) <= Number(dateLimit);
            const matchesCategory = categories.length === 0 || categories.includes(card.dataset.category);

            return matchesKeyword && matchesLocation && matchesDate && matchesCategory;
        });

        const sort = document.getElementById('sortSelect').value;
        filteredCards.sort((first, second) => {
            if (sort === 'za') return second.dataset.title.localeCompare(first.dataset.title);
            if (sort === 'newest') return Number(first.dataset.days) - Number(second.dataset.days);
            if (sort === 'oldest') return Number(second.dataset.days) - Number(first.dataset.days);
            return first.dataset.title.localeCompare(second.dataset.title);
        });

        filteredCards.forEach((card) => cardsContainer.appendChild(card));
        currentPage = 1;
        render();
    }

    ['searchKeyword', 'searchLocation'].forEach((id) => {
        document.getElementById(id).addEventListener('input', applyFilters);
    });
    document.getElementById('findJobs').addEventListener('click', applyFilters);
    document.getElementById('sortSelect').addEventListener('change', applyFilters);
    document.querySelectorAll('input[name="date"], input[name="category"]').forEach((input) => {
        input.addEventListener('change', () => {
            if (input.type === 'radio') {
                document.querySelectorAll(`input[name="${input.name}"]`).forEach((option) => {
                    option.parentElement.classList.toggle('active', option.checked);
                });
            } else {
                input.parentElement.classList.toggle('active', input.checked);
            }
            applyFilters();
        });
    });

    function download(filename, content, mimeType) {
        const link = document.createElement('a');
        const url = URL.createObjectURL(new Blob([content], { type: mimeType }));
        link.href = url;
        link.download = filename;
        link.click();
        window.setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    function jobRows() {
        return filteredCards.map((card) => [
            card.querySelector('.job-card__title').textContent.trim(),
            card.querySelector('.job-card__date').textContent.trim(),
            card.dataset.location,
            card.dataset.category,
            card.dataset.salary,
        ]);
    }

    document.getElementById('downloadCsv').addEventListener('click', () => {
        const csvValue = (value) => `"${String(value).replace(/"/g, '""')}"`;
        const csv = [['Title', 'Published', 'Country', 'Job Type', 'Salary'], ...jobRows()]
            .map((row) => row.map(csvValue).join(','))
            .join('\n');
        download('jobs.csv', csv, 'text/csv;charset=utf-8');
    });
    document.getElementById('downloadTxt').addEventListener('click', () => {
        const text = jobRows().map((row) => row.join(' | ')).join('\n');
        download('jobs.txt', text, 'text/plain;charset=utf-8');
    });

    applyFilters();
})();
</script>

@include('template.footer')
