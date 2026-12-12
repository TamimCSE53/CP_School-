(() => {
    const basePath = document.documentElement.dataset.base || '.';

    const resolvePath = (rel) => `${basePath}/${rel}`.replace(/\/{2,}/g, '/');

    /* ----------------------------------------------------------------------
       1. Responsive Navbar Toggle (works alongside or without Bootstrap JS)
       ---------------------------------------------------------------------- */
    const toggler = document.querySelector('.navbar-toggler[data-bs-target]');
    if (toggler) {
        const targetId = toggler.getAttribute('data-bs-target')?.replace(/^#/, '');
        const collapse = targetId ? document.getElementById(targetId) : null;
        if (collapse) {
            toggler.removeAttribute('data-bs-toggle');
            toggler.addEventListener('click', (event) => {
                event.preventDefault();
                const expanded = toggler.getAttribute('aria-expanded') === 'true';
                toggler.setAttribute('aria-expanded', String(!expanded));
                collapse.classList.toggle('show', !expanded);
            });
        }
    }

    /* ----------------------------------------------------------------------
       2. Global Search Across Curriculum Topics & Algorithms
       ---------------------------------------------------------------------- */
    const searchForm = document.getElementById('global-search-form');
    const searchInput = document.getElementById('global-search-input');
    const resultsSection = document.getElementById('search-results-section');
    const resultsGrid = document.getElementById('search-results-grid');
    const clearSearchBtn = document.getElementById('clear-search');

    const curriculumIndex = [
        { topic: 'C Language', title: 'Variables, Data Types, Loops, Arrays & Strings', url: 'pages/c.html', keywords: 'c programming subeen conditional logic functions' },
        { topic: 'C++ & STL', title: 'Vectors, List, Deque, Stack, Queue & Priority Queue', url: 'pages/cpp.html', keywords: 'cpp stl vector queue stack priority_queue deque' },
        { topic: 'C++ & STL', title: 'Set, Multiset, Ordered Set, Map & Unordered Map', url: 'pages/cpp.html', keywords: 'cpp stl set map multiset pair ordered_set' },
        { topic: 'Number Theory', title: 'Primality Test, Sieve of Eratosthenes & Segmented Sieve', url: 'pages/number-theory.html', keywords: 'prime factorization divisors sieve math' },
        { topic: 'Number Theory', title: 'Euclid GCD, Binary Exponentiation & Modular Inverse', url: 'pages/number-theory.html', keywords: 'gcd lcm modulo totient euler binomial' },
        { topic: 'Graph Theory', title: 'DFS, BFS, Bipartite Test, Cycle Detection & Bridges', url: 'pages/graph.html', keywords: 'graph traversal articulation points topological sort kahn scc kosaraju tarjan' },
        { topic: 'Graph Theory', title: 'Dijkstra, Bellman-Ford, Kruskal MST, LCA & Max-Flow', url: 'pages/graph.html', keywords: 'shortest path minimum spanning tree ford fulkerson edmonds karp binary lifting' },
        { topic: 'Trees & Queries', title: 'Segment Tree & Fenwick Tree (Binary Indexed Tree)', url: 'pages/tree.html', keywords: 'range query update segment bit count inversion' },
        { topic: 'Trees & Queries', title: 'Trie, Binary Tree Traversals & Binary Search Tree (BST)', url: 'pages/tree.html', keywords: 'trie xor autocomplete preorder inorder postorder catalan lca' },
        { topic: 'Dynamic Programming', title: '0-1 Knapsack, Coin Change, LIS & LCS', url: 'pages/dp.html', keywords: 'dp memoization tabulation fibonacci squares' },
        { topic: 'Dynamic Programming', title: 'Matrix Chain Multiplication, Kadane & Bitonic Subsequence', url: 'pages/dp.html', keywords: 'dp ugly numbers game strategy binary strings' }
    ];

    if (searchForm && searchInput && resultsSection && resultsGrid) {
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
                    item.keywords.toLowerCase().includes(q)
            );

            resultsGrid.innerHTML = '';
            if (matches.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-secondary mb-0';
                empty.textContent = `No lessons matched "${query}". Try "Dijkstra", "Segment Tree", "STL", or "DP".`;
                resultsGrid.append(empty);
            } else {
                matches.forEach((item) => {
                    const card = document.createElement('a');
                    card.className = 'search-result-card';
                    card.href = resolvePath(item.url);

                    const badge = document.createElement('span');
                    badge.textContent = item.topic;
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
       3. Lesson Filter Inside Topic Pages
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

    /* ----------------------------------------------------------------------
       4. Static Auth Forms (Password Match + Redirect Demo)
       ---------------------------------------------------------------------- */
    const staticSignupForm = document.getElementById('static-signup-form');
    if (staticSignupForm) {
        const pass = staticSignupForm.querySelector('[name="password"]');
        const cpass = staticSignupForm.querySelector('[name="cpassword"]');
        const checkMatch = () => {
            if (pass && cpass) {
                cpass.setCustomValidity(pass.value === cpass.value ? '' : 'Passwords do not match.');
            }
        };
        pass?.addEventListener('input', checkMatch);
        cpass?.addEventListener('input', checkMatch);
        staticSignupForm.addEventListener('submit', (event) => {
            checkMatch();
            if (!staticSignupForm.reportValidity()) {
                event.preventDefault();
            }
        });
    }
})();
