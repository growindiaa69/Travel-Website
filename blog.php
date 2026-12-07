<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$perPage = 6;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
$types = '';

// Map URL tag to actual category names - updated for digital marketing theme
$categoryMap = [
    'digital-marketing' => 'Digital Marketing',
    'seo' => 'Search Engine Optimization',
    'social-media' => 'Social Media Marketing',
    'google-ads' => 'Google Ads Specialist',
    'content-writing' => 'Content Writing',
    'web-development' => 'Web Development',
    'app-development' => 'App Development',
    'graphic-design' => 'Graphic Design & Animation',
    'ecommerce-marketing' => 'E-Commerce Marketing',
    'e-learning' => 'E-Learning',
];

// Tag filter
if (!empty($_GET['tag']) && isset($categoryMap[$_GET['tag']])) {
    $cat = $categoryMap[$_GET['tag']];
    $where[] = "category = ?";
    $params[] = $cat;
    $types .= 's';
}

// Search
if (!empty($_GET['q'])) {
    $q = '%' . $_GET['q'] . '%';
    $where[] = "(title LIKE ? OR content LIKE ?)";
    $params[] = $q;
    $params[] = $q;
    $types .= 'ss';
}

$where_sql = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

// Total posts for pagination
$sqlCount = "SELECT COUNT(*) FROM posts $where_sql";
$stmt = $conn->prepare($sqlCount);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

$pages = ceil($total / $perPage);

// Fetch posts for current page
$sql = "SELECT id, title, slug, content, excerpt, category, image, views, created_at FROM posts $where_sql ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

// Manually bind result columns for fetch
$stmt->store_result();
$stmt->bind_result($id, $title, $slug, $content, $excerpt, $category, $image, $views, $created_at);

// Fetch rows into array
$posts = [];
while ($stmt->fetch()) {
    $posts[] = [
        'id' => $id,
        'title' => $title,
        'slug' => $slug,
        'content' => $content,
        'excerpt' => $excerpt,
        'category' => $category,
        'image' => $image,
        'views' => $views,
        'created_at' => $created_at,
    ];
}
$stmt->close();

// Popular posts by views
$popStmt = $conn->prepare("SELECT title, slug, views, created_at FROM posts ORDER BY views DESC LIMIT 5");
$popStmt->execute();
$popStmt->store_result();
$popStmt->bind_result($pop_title, $pop_slug, $pop_views, $pop_created_at);

$popularPosts = [];
while ($popStmt->fetch()) {
    $popularPosts[] = [
        'title' => $pop_title,
        'slug' => $pop_slug,
        'views' => $pop_views,
        'created_at' => $pop_created_at,
    ];
}
$popStmt->close();
?>

<!DOCTYPE html>
<html lang="en">

  <?php
  $pageTitle = "Digitally Vocal Blog | Digital Marketing & Content Insights";
  $pageDescription = "Read Digitally Vocal's blog for insights on digital marketing, content writing, brand strategy, design, and more to grow your business online.";
  $pageKeywords = "digital marketing blog, content writing tips, SEO insights, social media strategies, Mumbai marketing";
  $canonicalURL = "https://digitallyvocal.com/blog";
  $ogImage = "https://digitallyvocal.com/assets/img/logo.png";
  $ogType = "website";

  include __DIR__ . '/includes/head.php';
  ?>


<body>
    <?php
    $activePage = 'blog';
    include __DIR__ . '/includes/header.php';
    ?>
    <!-- Page Header -->
    <section class="page-header container-fluid bg-primary text-center py-5">
        <h1 class="display-3 text-uppercase mb-3">Blog</h1>
        <p class="text-white mb-0">Insights, updates, and stories on digital marketing & content.</p>
    </section>

    <!-- Search and Filters Section -->

    <!-- Blog Posts -->
    <!-- Blog Layout -->
    <main class="container py-5 blog-page">
        <div class="row">
            <!-- Blog Entries LEFT -->
            <div class="col-lg-8 order-lg-1">
                <?php if (!empty($_GET['q']) || !empty($_GET['tag'])): ?>
                    <div class="results-info mb-4"
                        style="background: #f9fbfd; border-left: 4px solid #502ac4; border-radius: 8px;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <strong>Search Results:</strong>
                                <?= $total ?> article<?= $total != 1 ? 's' : '' ?> found
                                <?php if (!empty($_GET['q'])): ?>
                                    for "<em><?= e($_GET['q']) ?></em>"
                                <?php endif; ?>
                                <?php if (!empty($_GET['tag'])): ?>
                                    in <strong><?= $categoryMap[$_GET['tag']] ?></strong>
                                <?php endif; ?>
                            </div>
                            <a href="blog.php" class="clear-filters btn btn-sm btn-outline-danger ms-3">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-center mb-5">
                    <p>Explore our latest articles on digital content, brand strategy, design, e-learning, and
                        innovative
                        solutions that drive impact for businesses worldwide.</p>
                </div>

                <?php if ($total > 0): ?>
                    <section class="row">
                        <?php foreach ($posts as $row): ?>
                            <article class="col-md-6 mb-4" itemscope itemtype="https://schema.org/BlogPosting">
                                <div class="card border-0 shadow-sm h-100">
                                    <?php if (!empty($row['image'])): ?>
                                        <img src="uploads/blog/<?= e($row['image']) ?>" alt="<?= e($row['title']) ?>"
                                            class="blog-card-img" itemprop="image" loading="lazy">
                                    <?php endif; ?>
                                    <div class="card-body d-flex flex-column">
                                        <div class="mb-2">
                                            <span class="badge bg-secondary"><?= e($row['category']) ?></span>
                                            <small
                                                class="text-muted ms-2"><?= date('M j, Y', strtotime($row['created_at'])) ?></small>
                                        </div>
                                        <meta itemprop="datePublished"
                                            content="<?= date('c', strtotime($row['created_at'])) ?>">
                                        <h2 class="card-title h5 text-uppercase" itemprop="headline"><?= e($row['title']) ?>
                                        </h2>
                                        <p class="card-text text-justify flex-grow-1" itemprop="description">
                                            <?= substr(strip_tags($row['excerpt'] ?: $row['content']), 0, 140) ?>…
                                        </p>
                                        <div class="mt-auto">
                                            <a href="/post/<?= e($row['slug']) ?>"
                                                class="btn btn-primary text-uppercase py-2 px-4">
                                                Read More
                                            </a>
                                            <small class="text-muted ms-3"><i class="fas fa-eye"></i> <?= $row['views'] ?>
                                                views</small>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </section>

                    <!-- Pagination -->
                    <?php if ($pages > 1): ?>
                        <nav aria-label="Blog Pagination" class="text-center mt-5">
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                                        <i class="fas fa-chevron-left"></i> Previous
                                    </a>
                                </li>
                                <?php
                                $start = max(1, $page - 2);
                                $end = min($pages, $page + 2);
                                if ($start > 1): ?>
                                    <li class="page-item"><a class="page-link"
                                            href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>">1</a></li>
                                    <?php if ($start > 2): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php for ($p = $start; $p <= $end; $p++): ?>
                                    <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                                        <a class="page-link"
                                            href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>
                                <?php if ($end < $pages): ?>
                                    <?php if ($end < $pages - 1): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="?<?= http_build_query(array_merge($_GET, ['page' => $pages])) ?>"><?= $pages ?></a>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h3>No Articles Found</h3>
                        <p class="text-muted">Try adjusting your search terms or browse all articles.</p>
                        <a href="blog.php" class="btn btn-primary">View All Articles</a>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Sidebar FILTERS/CATEGORIES RIGHT -->
            <aside class="col-lg-4 order-lg-2">
                <div class="card border-0 shadow-sm mb-4" style="background: #fff;">
                    <div class="card-body">
                        <form method="get" action="blog.php" class="mb-3">
                            <div class="input-group">
                                <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>"
                                    placeholder="Search articles..." class="form-control" />
                                <button type="submit" class="btn" style="background: black; color: #fff;"><i
                                        class="fas fa-search"></i></button>
                                <?php if (!empty($_GET['tag'])): ?>
                                    <input type="hidden" name="tag" value="<?= e($_GET['tag']) ?>">
                                <?php endif; ?>
                            </div>
                        </form>
                        <div>
                            <label class="fw-bold mb-2" style="color: black;">Categories</label>
                            <div class="category-tags mb-3">
                                <a href="blog.php"
                                    class="category-tag btn btn-sm <?= empty($_GET['tag']) && empty($_GET['q']) ? 'btn-primary' : 'btn-outline-primary' ?>"
                                    style="margin-bottom:4px;">
                                    All Articles
                                </a>
                                <?php foreach ($categoryMap as $tag => $name): ?>
                                    <a href="?tag=<?= $tag ?>"
                                        class="category-tag btn btn-sm <?= (($_GET['tag'] ?? '') === $tag) ? 'btn-primary' : 'btn-outline-primary' ?>"
                                        style="margin-bottom:4px;">
                                        <?= $name ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Popular posts -->
                <div class="card border-0 shadow-sm mb-4" style="background: #fff;">
                    <div class="card-body">
                        <h5 class="mb-3" style="color: black;">Popular Posts</h5>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($popularPosts as $pop): ?>
                                <li class="list-group-item">
                                    <a class="link-dark text-decoration-none"
                                        href="/post/<?= e($pop['slug']) ?>"><?= e($pop['title']) ?></a>
                                    <div class="text-muted small"><?= date('M j, Y', strtotime($pop['created_at'])) ?> •
                                        <?= $pop['views'] ?> views
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <!-- Subscribe -->
            </aside>
        </div>
    </main>

      <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- JSON-LD Structured Data for Blog -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Blog",
        "name": "Digitally Vocal Blog",
        "description": "Insights on digital marketing, content writing, and brand strategy",
        "url": "https://digitallyvocal.com/blog",
        "publisher": {
            "@type": "Organization",
            "name": "Digitally Vocal",
            "logo": {
                "@type": "ImageObject",
                "url": "https://digitallyvocal.com/assets/img/logo.png"
            }
        }
    }
    </script>

    <!-- JSON-LD Structured Data for CollectionPage -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "Digitally Vocal Blog Posts",
        "description": "Latest articles on digital marketing and content strategy",
        "url": "https://digitallyvocal.com/blog",
        "breadcrumb": {
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "https://digitallyvocal.com/"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Blog",
                    "item": "https://digitallyvocal.com/blog"
                }
            ]
        }
    }
    </script>

</body>

</html>
