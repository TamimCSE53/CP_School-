<?php
require_once __DIR__ . '/auth/controller.php';

$email = $_SESSION['email'] ?? '';
$authenticated = !empty($_SESSION['authenticated']);

if ($email === '' || !$authenticated || !$con) {
    header('Location: auth/login.php');
    exit();
}

$stmt = mysqli_prepare($con, 'SELECT name, status, code FROM usertable WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$fetchInfo = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$fetchInfo) {
    header('Location: auth/login.php');
    exit();
}

if ($fetchInfo['status'] !== 'verified') {
    header('Location: auth/user-otp.php');
    exit();
}

if ((int) $fetchInfo['code'] !== 0) {
    header('Location: auth/reset-code.php');
    exit();
}

$userName = htmlspecialchars($fetchInfo['name'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-base=".">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $userName; ?> | CP School</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script defer src="assets/js/main.js"></script>
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand cp-brand" href="home.php" aria-label="CP School Home">
                    <span class="cp-logo-mark">&lt;/&gt;</span>
                    <span class="cp-logo-text">CP <span>School</span></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="pages/c.html">C</a></li>
                        <li class="nav-item"><a class="nav-link" href="pages/cpp.html">C++</a></li>
                        <li class="nav-item"><a class="nav-link" href="pages/number-theory.html">Number Theory</a></li>
                        <li class="nav-item"><a class="nav-link" href="pages/graph.html">Graph</a></li>
                        <li class="nav-item"><a class="nav-link" href="pages/tree.html">Tree</a></li>
                        <li class="nav-item"><a class="nav-link" href="pages/dp.html">DP</a></li>
                    </ul>
                    <div class="nav-tools">
                        <form class="nav-search" role="search" id="global-search-form">
                            <input type="search" id="global-search-input" placeholder="Search topic or algorithm..." aria-label="Search topics and algorithms">
                            <button type="submit" aria-label="Search"><i class="fas fa-search" aria-hidden="true"></i></button>
                        </form>
                        <div class="nav-auth">
                            <span class="user-pill"><i class="fa-solid fa-user-check" aria-hidden="true"></i> <?php echo $userName; ?></span>
                            <a class="btn-outline-cp" href="auth/logout.php">Log Out</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-carousel-section">
            <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active hero-slide">
                        <img src="assets/images/hero/slide-1.jpg" class="d-block w-100 hero-slide__img" alt="Competitive programming workspace">
                    </div>
                    <div class="carousel-item hero-slide">
                        <img src="assets/images/hero/slide-2.jpg" class="d-block w-100 hero-slide__img" alt="Algorithm study desk">
                    </div>
                    <div class="carousel-item hero-slide">
                        <img src="assets/images/hero/slide-3.jpg" class="d-block w-100 hero-slide__img" alt="Developers collaborating">
                    </div>
                </div>
                <div class="hero-overlay">
                    <div class="container hero-overlay__content">
                        <span class="hero-badge"><i class="fa-solid fa-terminal" aria-hidden="true"></i> Welcome back, <?php echo $userName; ?></span>
                        <h1>CP Learning &amp;<br><span>Algorithm Mastery</span></h1>
                        <p>CP School, a place of learning and delight, where algorithms and code take flight. Master C, C++, Number Theory, Graphs, Trees, and Dynamic Programming.</p>
                        <div class="hero-cta">
                            <a href="#curriculum" class="btn-cp-primary">Explore Curriculum <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                            <a href="pages/cpp.html" class="btn-cp-ghost">Start C++ STL</a>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev" aria-label="Previous slide">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next" aria-label="Next slide">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </section>

        <section class="container search-results-section" id="search-results-section" hidden>
            <div class="search-results-header">
                <h2>Search Results</h2>
                <button type="button" class="btn-clear-search" id="clear-search">Clear</button>
            </div>
            <div class="search-results-grid" id="search-results-grid"></div>
        </section>

        <section class="curriculum-section" id="curriculum">
            <div class="container">
                <div class="section-heading">
                    <span class="section-eyebrow">STRUCTURED ROADMAP</span>
                    <h2>Core Competitive Programming Tracks</h2>
                    <p>Select a module below to read concepts and follow curated video lectures.</p>
                </div>

                <div class="topics-grid">
                    <a class="topic-card" href="pages/c.html">
                        <div class="topic-card__thumb"><img src="assets/images/topics/c-lang.jpg" alt="C Programming" loading="lazy"></div>
                        <div class="topic-card__body">
                            <span class="topic-tag">01 · Fundamentals</span>
                            <h3>C Language</h3>
                            <p>Procedural syntax, variables, loops, arrays, functions, and strings from scratch.</p>
                            <span class="topic-meta">5 Lessons · Beginner</span>
                        </div>
                    </a>
                    <a class="topic-card" href="pages/cpp.html">
                        <div class="topic-card__thumb"><img src="assets/images/topics/cpp-lang.jpg" alt="C++ and STL" loading="lazy"></div>
                        <div class="topic-card__body">
                            <span class="topic-tag">02 · STL &amp; Speed</span>
                            <h3>C++ &amp; STL</h3>
                            <p>Vectors, sets, maps, priority queues, stacks, and fast competitive templates.</p>
                            <span class="topic-meta">22 Lessons · Essential</span>
                        </div>
                    </a>
                    <a class="topic-card" href="pages/number-theory.html">
                        <div class="topic-card__thumb"><img src="assets/images/topics/number-theory.jpg" alt="Number Theory" loading="lazy"></div>
                        <div class="topic-card__body">
                            <span class="topic-tag">03 · Math</span>
                            <h3>Number Theory</h3>
                            <p>Sieve of Eratosthenes, modular arithmetic, GCD, binary exponentiation, and totients.</p>
                            <span class="topic-meta">13 Lessons · Intermediate</span>
                        </div>
                    </a>
                    <a class="topic-card" href="pages/graph.html">
                        <div class="topic-card__thumb"><img src="assets/images/topics/graph.png" alt="Graph Theory" loading="lazy"></div>
                        <div class="topic-card__body">
                            <span class="topic-tag">04 · Networks</span>
                            <h3>Graph Theory</h3>
                            <p>DFS, BFS, Dijkstra, Bellman-Ford, Kruskal MST, LCA, Bridges, and Max-Flow.</p>
                            <span class="topic-meta">33 Lessons · Core CP</span>
                        </div>
                    </a>
                    <a class="topic-card" href="pages/tree.html">
                        <div class="topic-card__thumb"><img src="assets/images/topics/tree.gif" alt="Trees and Range Queries" loading="lazy"></div>
                        <div class="topic-card__body">
                            <span class="topic-tag">05 · Data Structures</span>
                            <h3>Trees &amp; Queries</h3>
                            <p>Binary Trees, BST, Segment Trees, Fenwick Trees (BIT), and Trie algorithms.</p>
                            <span class="topic-meta">47 Lessons · Advanced</span>
                        </div>
                    </a>
                    <a class="topic-card" href="pages/dp.html">
                        <div class="topic-card__thumb"><img src="assets/images/topics/dp.webp" alt="Dynamic Programming" loading="lazy"></div>
                        <div class="topic-card__body">
                            <span class="topic-tag">06 · Optimization</span>
                            <h3>Dynamic Programming</h3>
                            <p>Knapsack, LIS, LCS, Matrix Chain Multiplication, Kadane, and state transitions.</p>
                            <span class="topic-meta">19 Lessons · Advanced</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <div class="cp-brand">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </div>
            <nav class="site-footer__links" aria-label="Footer navigation">
                <a href="pages/c.html">C</a>
                <a href="pages/cpp.html">C++</a>
                <a href="pages/number-theory.html">Number Theory</a>
                <a href="pages/graph.html">Graph</a>
                <a href="pages/tree.html">Tree</a>
                <a href="pages/dp.html">DP</a>
            </nav>
            <p class="site-footer__copy">&copy; 2026 CP School. Competitive Programming Learning Hub.</p>
        </div>
    </footer>
</body>
</html>
