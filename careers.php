<?php
/* careers.php - Job listings page for Digitally Vocal */
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

// Fallback function for safety
if (!function_exists('e')) {
    function e($str)
    {
        return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Helper functions if not defined
if (!function_exists('truncate_text')) {
    function truncate_text($text, $length = 100)
    {
        return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $format = 'M j, Y')
    {
        return date($format, strtotime($date));
    }
}

if (!function_exists('render_pagination')) {
    function render_pagination($current, $total, $url, $params = [])
    {
        if ($total <= 1)
            return '';

        $html = '<nav><ul class="pagination justify-content-center">';
        $query = http_build_query($params);
        $separator = $query ? '&' : '';

        // Previous
        if ($current > 1) {
            $prev = $current - 1;
            $html .= "<li class=\"page-item\"><a class=\"page-link\" href=\"{$url}?{$query}{$separator}page={$prev}\">Previous</a></li>";
        }

        // Pages
        $start = max(1, $current - 2);
        $end = min($total, $current + 2);

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $current) ? ' active' : '';
            $html .= "<li class=\"page-item{$active}\"><a class=\"page-link\" href=\"{$url}?{$query}{$separator}page={$i}\">{$i}</a></li>";
        }

        // Next
        if ($current < $total) {
            $next = $current + 1;
            $html .= "<li class=\"page-item\"><a class=\"page-link\" href=\"{$url}?{$query}{$separator}page={$next}\">Next</a></li>";
        }

        $html .= '</ul></nav>';
        return $html;
    }
}

// Search and filter parameters
$search = trim($_GET['search'] ?? '');
$location_filter = trim($_GET['location'] ?? '');
$type_filter = trim($_GET['type'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Build SQL query with filters
$whereConditions = ['is_active = 1'];
$params = [];
$paramTypes = '';

if ($search) {
    $whereConditions[] = '(title LIKE ? OR short_desc LIKE ? OR skills LIKE ?)';
    $searchParam = '%' . $search . '%';
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
    $paramTypes .= 'sss';
}

if ($location_filter) {
    $whereConditions[] = 'location LIKE ?';
    $params[] = '%' . $location_filter . '%';
    $paramTypes .= 's';
}

if ($type_filter) {
    $whereConditions[] = 'job_type = ?';
    $params[] = $type_filter;
    $paramTypes .= 's';
}

$whereClause = implode(' AND ', $whereConditions);

// Count total jobs for pagination using bind_result()
$countSql = "SELECT COUNT(*) FROM jobs WHERE $whereClause";
$countStmt = $conn->prepare($countSql);
if ($params) {
    $countStmt->bind_param($paramTypes, ...$params);
}
$countStmt->execute();
$countStmt->bind_result($totalJobs);
$countStmt->fetch();
$countStmt->close();

$totalPages = ceil($totalJobs / $perPage);

// Fetch jobs with pagination using bind_result()
$sql = "SELECT id, slug, title, location, job_type, short_desc, full_description, skills, experience, responsibilities, salary_range, is_active, created_at FROM jobs WHERE $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($paramTypes . 'ii', ...array_merge($params, [$perPage, $offset]));
} else {
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$stmt->store_result();

$jobs = [];
if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $slug, $title, $location, $job_type, $short_desc, $full_description, $skills, $experience, $responsibilities, $salary_range, $is_active, $created_at);
    while ($stmt->fetch()) {
        $jobs[] = [
            'id' => $id,
            'slug' => $slug,
            'title' => $title,
            'location' => $location,
            'job_type' => $job_type,
            'short_desc' => $short_desc,
            'full_description' => $full_description,
            'skills' => $skills,
            'experience' => $experience,
            'responsibilities' => $responsibilities,
            'salary_range' => $salary_range,
            'is_active' => $is_active,
            'created_at' => $created_at,
        ];
    }
}
$stmt->close();

// Get unique locations using bind_result()
$locationsStmt = $conn->prepare("SELECT DISTINCT location FROM jobs WHERE is_active = 1 ORDER BY location");
$locationsStmt->execute();
$locationsStmt->store_result();

$locations = [];
if ($locationsStmt->num_rows > 0) {
    $locationsStmt->bind_result($location);
    while ($locationsStmt->fetch()) {
        $locations[] = ['location' => $location];
    }
}
$locationsStmt->close();

// Get unique job types using bind_result()
$typesStmt = $conn->prepare("SELECT DISTINCT job_type FROM jobs WHERE is_active = 1 ORDER BY job_type");
$typesStmt->execute();
$typesStmt->store_result();

$jobTypes = [];
if ($typesStmt->num_rows > 0) {
    $typesStmt->bind_result($job_type);
    while ($typesStmt->fetch()) {
        $jobTypes[] = ['job_type' => $job_type];
    }
}
$typesStmt->close();
?>

<!DOCTYPE html>
<html lang="en">


<?php
$pageTitle = "Careers - Join Our Team | Digitally Vocal - Mumbai Digital Marketing Agency";
$pageDescription = "Join Digitally Vocal's team in Mumbai. Explore career opportunities in digital marketing, content writing, SEO, web development & more. Build your career with India's leading digital agency.";
$pageKeywords = "digital marketing jobs Mumbai, content writer jobs, SEO specialist careers, web developer jobs, marketing careers Mumbai";
$canonicalURL = "https://digitallyvocal.com/careers";
$ogImage = "https://digitallyvocal.com/assets/img/logo.png";
$ogType = "website";

include __DIR__ . '/includes/head.php';
?>

<body>
    <?php
    $activePage = 'career';
    include __DIR__ . '/includes/header.php';
    ?>

    <!-- Career Hero Section -->
    <section class="career-hero mb-5">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="display-3 text-uppercase mb-4" style="font-weight: 700;">Join Our Digital Revolution</h1>
                    <p class="lead mb-4 text-light">Build your career with Mumbai's leading digital marketing & content
                        writing agency</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Search & Filters -->
    <div class="container">
        <div class="search-filters">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search Jobs</label>
                    <input type="text" class="form-control" id="search" name="search" value="<?= e($search) ?>"
                        placeholder="Job title, skills, keywords...">
                </div>
                <div class="col-md-3">
                    <label for="location" class="form-label">Location</label>
                    <select class="form-select" id="location" name="location">
                        <option value="">All Locations</option>
                        <?php foreach ($locations as $loc): ?>
                            <option value="<?= e($loc['location']) ?>" <?= $location_filter === $loc['location'] ? 'selected' : '' ?>>
                                <?= e($loc['location']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="type" class="form-label">Job Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">All Types</option>
                        <?php foreach ($jobTypes as $type): ?>
                            <option value="<?= e($type['job_type']) ?>" <?= $type_filter === $type['job_type'] ? 'selected' : '' ?>>
                                <?= e($type['job_type']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn search-btn w-100">
                        <i class="fa fa-search"></i>Search
                    </button>
                </div>
            </form>

            <?php if ($search || $location_filter || $type_filter): ?>
                <div class="mt-4">
                    <small class="text-muted">
                        Found <strong><?= $totalJobs ?></strong> job<?= $totalJobs !== 1 ? 's' : '' ?>
                        <?php if ($search): ?>
                            for "<strong><?= e($search) ?></strong>"
                        <?php endif; ?>
                    </small>
                    <a href="careers.php" class="btn btn-outline-secondary btn-sm ms-3">Clear filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Job Listings -->
    <main class="container py-5 carreer-jobs-section">
        <?php if (empty($jobs)): ?>
            <div class="empty-state">
                <i class="fa fa-search"></i>
                <h3 class="text-uppercase mb-3" style="font-weight: 600;">No Jobs Found</h3>
                <p class="mb-4">We're always looking for talented individuals. Try adjusting your search criteria or check
                    back later for new opportunities.</p>
                <a href="careers.php" class="btn btn-apply">View All Jobs</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($jobs as $job): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="job-card">
                            <div class="job-card-header">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h4 class="text-uppercase mb-0" style="font-weight: 600; color: #333;">
                                        <?= e($job['title']) ?></h4>
                                    <span
                                        class="job-type-badge job-type-<?= strtolower(str_replace(['-', ' '], ['', ''], $job['job_type'])) ?>">
                                        <?= e($job['job_type']) ?>
                                    </span>
                                </div>

                                <div class="job-meta">
                                    <div class="meta-item">
                                        <i class="fa fa-map-marker-alt"></i>
                                        <span><?= e($job['location']) ?></span>
                                    </div>
                                    <?php if (!empty($job['salary_range'])): ?>
                                        <div class="meta-item">
                                            <i class="fa fa-rupee-sign"></i>
                                            <span><?= e($job['salary_range']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($job['experience'])): ?>
                                        <div class="meta-item">
                                            <i class="fa fa-user-graduate"></i>
                                            <span><?= e($job['experience']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="job-card-body">
                                <p class="text-muted mb-3"><?= e(truncate_text($job['short_desc'], 120)) ?></p>
                            </div>

                            <div class="job-card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fa fa-clock"></i>
                                        Posted <?= format_date($job['created_at'], 'M j, Y') ?>
                                    </small>
                                    <a href="career-apply.php?job=<?= e($job['slug']) ?>" class="btn btn-apply">
                                        Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="text-center mt-5">
                    <?php
                    $params = [];
                    if ($search)
                        $params['search'] = $search;
                    if ($location_filter)
                        $params['location'] = $location_filter;
                    if ($type_filter)
                        $params['type'] = $type_filter;
                    echo render_pagination($page, $totalPages, 'careers.php', $params);
                    ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <!-- Benefits Section -->
    <section class="benefits-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 text-uppercase mb-4" style="font-weight: 700;">Why Join Digitally Vocal?</h2>
                <p class="lead text-muted">Build your career with Mumbai's most innovative digital marketing agency</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-chart-line"></i>
                        </div>
                        <h5 class="text-uppercase mb-3" style="font-weight: 600;">Career Growth</h5>
                        <p class="text-muted">Clear advancement paths with mentorship programs and skill development
                            opportunities in digital marketing and content creation.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <h5 class="text-uppercase mb-3" style="font-weight: 600;">Learning & Development</h5>
                        <p class="text-muted">Continuous learning with certified training programs, workshops, and
                            access to premium marketing tools and platforms.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-home"></i>
                        </div>
                        <h5 class="text-uppercase mb-3" style="font-weight: 600;">Flexible Work</h5>
                        <p class="text-muted">Hybrid work options with modern office spaces in Mumbai and remote work
                            opportunities based on role requirements.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-users"></i>
                        </div>
                        <h5 class="text-uppercase mb-3" style="font-weight: 600;">Collaborative Culture</h5>
                        <p class="text-muted">Work with diverse, talented teams on innovative projects for leading
                            brands across multiple industries.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-shield-alt"></i>
                        </div>
                        <h5 class="text-uppercase mb-3" style="font-weight: 600;">Competitive Benefits</h5>
                        <p class="text-muted">Comprehensive health insurance, performance bonuses, and employee
                            recognition programs with career milestone rewards.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-rocket"></i>
                        </div>
                        <h5 class="text-uppercase mb-3" style="font-weight: 600;">Innovation Focus</h5>
                        <p class="text-muted">Work on cutting-edge digital marketing campaigns, AI-driven content
                            strategies, and next-generation web solutions.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <p class="lead mb-4">Ready to accelerate your career in digital marketing?</p>
                <a href="/contact-us" class="btn btn-warning text-uppercase py-3 px-5 mb-3"
                    style="color:black;background-color:#FFAA17!important;font-weight:600;">Get In Touch</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script>
        // Auto-submit form when filters change
        document.querySelectorAll('#location, #type').forEach(function(element) {
            element.addEventListener('change', function() {
                this.form.submit();
            });
        });

        // Search form enhancement
        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            // Load header and footer dynamically
            $("#header-container").load("header.html");
            $("#footer-container").load("footer.html");
        });
    </script>
</body>

</html>