(() => {
    const basePath = document.documentElement.dataset.base || '.';
    const resolvePath = (rel) => `${basePath}/${rel}`.replace(/\/{2,}/g, '/');

    /* ----------------------------------------------------------------------
       1. Responsive Navbar Toggle (Bootstrap fallback + click-outside close)
       ---------------------------------------------------------------------- */
    const toggler = document.querySelector('.navbar-toggler[data-bs-target]');
    if (toggler) {
        const targetId = toggler.getAttribute('data-bs-target')?.replace(/^#/, '');
        const collapseEl = targetId ? document.getElementById(targetId) : null;

        if (collapseEl && !window.bootstrap) {
            toggler.addEventListener('click', (event) => {
                event.preventDefault();
                const expanded = toggler.getAttribute('aria-expanded') === 'true';
                toggler.setAttribute('aria-expanded', String(!expanded));
                collapseEl.classList.toggle('show', !expanded);
            });
        }

        if (collapseEl) {
            document.addEventListener('click', (event) => {
                if (collapseEl.classList.contains('show') && !event.target.closest('.site-header')) {
                    if (window.bootstrap?.Collapse) {
                        window.bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
                    } else {
                        collapseEl.classList.remove('show');
                        toggler.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        }
    }

    /* ----------------------------------------------------------------------
       2. Global Search Across All Curriculum Tracks & Lessons
       ---------------------------------------------------------------------- */
    const searchForm = document.getElementById('global-search-form');
    const searchInput = document.getElementById('global-search-input');
    const resultsSection = document.getElementById('search-results-section');
    const resultsGrid = document.getElementById('search-results-grid');
    const clearSearchBtn = document.getElementById('clear-search');
    const indexScript = document.getElementById('curriculum-index');

    if (searchForm && searchInput && resultsSection && resultsGrid && indexScript) {
        let curriculumIndex = [];
        try {
            curriculumIndex = JSON.parse(indexScript.textContent || '[]');
        } catch {
            curriculumIndex = [];
        }

        const renderSearch = (query) => {
            const q = query.trim().toLowerCase();
            if (!q) {
                resultsSection.hidden = true;
                resultsGrid.innerHTML = '';
                return;
            }

            const matches = curriculumIndex.filter(
                (item) =>
                    item.topic.toLowerCase().includes(q) ||
                    item.title.toLowerCase().includes(q) ||
                    (item.section || '').toLowerCase().includes(q)
            );

            resultsGrid.innerHTML = '';
            if (matches.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-secondary mb-0';
                empty.textContent = `No lessons matched "${query}". Try "Dijkstra", "Segment Tree", "STL", or "Knapsack".`;
                resultsGrid.append(empty);
            } else {
                matches.slice(0, 12).forEach((item) => {
                    const card = document.createElement('a');
                    card.className = 'search-result-card';
                    card.href = resolvePath(item.url);

                    const badge = document.createElement('span');
                    badge.textContent = `${item.topic} · ${item.section}`;
                    const title = document.createElement('strong');
                    title.textContent = item.title;

                    card.append(badge, title);
                    resultsGrid.append(card);
                });
            }

            resultsSection.hidden = false;
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        };

        searchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            renderSearch(searchInput.value);
        });

        clearSearchBtn?.addEventListener('click', () => {
            searchInput.value = '';
            renderSearch('');
        });
    }

    /* ----------------------------------------------------------------------
       3. Live Lesson Filter Inside Topic Pages
       ---------------------------------------------------------------------- */
    const lessonFilter = document.getElementById('lesson-filter');
    if (lessonFilter) {
        const lessons = [...document.querySelectorAll('.lesson-list li')];
        lessonFilter.addEventListener('input', () => {
            const q = lessonFilter.value.trim().toLowerCase();
            lessons.forEach((li) => {
                li.hidden = Boolean(q) && !li.textContent.toLowerCase().includes(q);
            });
        });
    }
})();
