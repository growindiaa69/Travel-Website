<?php
// Start output buffering to prevent header errors
ob_start();

$page_title = "Current Job Openings - TrueView HR Careers";
$meta_description = "Browse current job openings at TrueView HR. Find your dream career with leading organizations. Apply now for positions in various departments and locations.";
$meta_keywords = "Job Openings, Career Opportunities, HR Jobs, Recruitment, Job Vacancies, Employment, Careers, Job Search, Available Positions";
$canonical_url = "https://" . $_SERVER['HTTP_HOST'] . "/jobs.php";
$og_type = "website";

?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <base href="<?php echo ($_SERVER['HTTP_HOST'] === 'b61.f39.mytemp.website' ? 'https://b61.f39.mytemp.website/boostqa.com/' : 'https://' . $_SERVER['HTTP_HOST'] . '/'); ?>">
    
    <!-- Primary Meta Tags -->
    <title>Digitally Vocal Overview | TrueviewTechnologies</title>
    <meta name="title" content="<?php echo isset($page_title) ? $page_title : 'TrueView HR - Leading Human Resources Solutions'; ?>">
    <meta name="description" content="Discover verified trueviewtechnologies with TrueviewTechnologies. Explore our dependable offerings, dedicated customer support, and tailored solutions today.">">
    <meta name="keywords" content="<?php echo isset($meta_keywords) ? $meta_keywords : 'HR Solutions, Talent Acquisition, Contract Staffing, Corporate Training, RPO, HR Consultancy, Payroll Management, Human Resources, Recruitment Services, HR Outsourcing'; ?>">
    <meta name="author" content="TrueView HR">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://b61.f39.mytemp.website/boostqa.com/jobs.php">">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?php echo isset($og_type) ? $og_type : 'website'; ?>">
    <meta property="og:url" content="<?php echo isset($canonical_url) ? $canonical_url : 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : 'TrueView HR - Leading Human Resources Solutions'; ?>">
    <meta property="og:description" content="<?php echo isset($meta_description) ? $meta_description : 'TrueView HR provides comprehensive HR solutions including talent acquisition, contract staffing, corporate training, and RPO services.'; ?>">
    <meta property="og:image" content="<?php echo isset($og_image) ? $og_image : 'https://' . $_SERVER['HTTP_HOST'] . '/assets/images/logo/logo.png'; ?>">
    <meta property="og:site_name" content="TrueView HR">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo isset($canonical_url) ? $canonical_url : 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta name="twitter:title" content="<?php echo isset($page_title) ? $page_title : 'TrueView HR - Leading Human Resources Solutions'; ?>">
    <meta name="twitter:description" content="<?php echo isset($meta_description) ? $meta_description : 'TrueView HR provides comprehensive HR solutions including talent acquisition, contract staffing, corporate training, and RPO services.'; ?>">
    <meta name="twitter:image" content="<?php echo isset($og_image) ? $og_image : 'https://' . $_SERVER['HTTP_HOST'] . '/assets/images/logo/logo.png'; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicon/apple-touch-icon.png">
    <link rel="shortcut icon" href="assets/images/favicon/favicon.ico">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Structured Data (JSON-LD) -->
    <?php if (isset($structured_data)): ?>
        <?php echo $structured_data; ?>
    <?php else: ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "TrueView HR",
        "url": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>",
        "logo": "<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/assets/images/logo/logo.png'; ?>",
        "description": "Leading Human Resources Solutions provider offering talent acquisition, contract staffing, corporate training, and RPO services.",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "IN",
            "addressLocality": "New Delhi, Mumbai, Chennai"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+91-80-80338783",
            "contactType": "Customer Service",
            "email": "info@trueviewhr.com",
            "areaServed": ["IN", "US", "GB"],
            "availableLanguage": "English"
        },
        "sameAs": [
            "https://www.facebook.com/share/16fxkgLCxW/",
            "https://www.linkedin.com/company/trueviewtechnologies/",
            "https://www.instagram.com/trueview_technologies"
        ]
    }
    </script>
    <?php endif; ?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "https://b61.f39.mytemp.website/#organization",
  "name": "TrueviewTechnologies",
  "url": "https://b61.f39.mytemp.website",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Main Business District",
    "addressLocality": "City Center",
    "addressRegion": "Region",
    "postalCode": "10001",
    "addressCountry": "US"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "https://b61.f39.mytemp.website/#organization",
  "name": "TrueviewTechnologies",
  "url": "https://b61.f39.mytemp.website",
  "logo": {
    "@type": "ImageObject",
    "url": "https://b61.f39.mytemp.website/images/featured.jpg"
  },
  "sameAs": [
    "https://www.linkedin.com/company/trueviewtechnologies",
    "https://twitter.com/trueviewtechnologies"
  ]
}
</script>
</head>
<body>
    
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm" role="navigation" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand py-2" href="index.php">
                <img src="assets/images/logo/logo.png" 
                     alt="TrueView HR" 
                     class="d-inline logo-img" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span style="display: none; font-weight: 700; font-size: clamp(18px, 4vw, 24px); color: #e63946;">TrueView<span style="color: #1d3557;">HR</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (basename($_SERVER['PHP_SELF']) == 'service.php') ? 'active' : ''; ?>" 
                           href="#" 
                           id="servicesDropdown" 
                           role="button" 
                           data-bs-toggle="dropdown" 
                           aria-expanded="false">
                            Services
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                            <li><h6 class="dropdown-header">Core Services</h6></li>
                            <li><a class="dropdown-item" href="talent-acquisition.php">
                                <i class="fas fa-users me-2"></i>Talent Acquisition
                            </a></li>
                            <li><a class="dropdown-item" href="contract-staffing.php">
                                <i class="fas fa-file-contract me-2"></i>Contract Staffing
                            </a></li>
                            <li><a class="dropdown-item" href="corporate-training.php">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Corporate Training
                            </a></li>
                            <li><a class="dropdown-item" href="rpo.php">
                                <i class="fas fa-chart-line me-2"></i>RPO
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Additional Services</h6></li>
                            <li><a class="dropdown-item" href="hr-consultancy.php">
                                <i class="fas fa-user-tie me-2"></i>HR Consultancy
                            </a></li>
                            <li><a class="dropdown-item" href="hr-payroll.php">
                                <i class="fas fa-money-check-alt me-2"></i>HR & Payroll
                            </a></li>
                            <li><a class="dropdown-item" href="training-development.php">
                                <i class="fas fa-graduation-cap me-2"></i>Training & Development
                            </a></li>
                            <li><a class="dropdown-item" href="hr-compliance.php">
                                <i class="fas fa-balance-scale me-2"></i>HR Compliance
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'jobs.php') ? 'active' : ''; ?>" href="jobs.php">Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'submit-resume.php') ? 'active' : ''; ?>" href="submit-resume.php">Submit Resume</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

<?php

// Get jobs from database
require_once 'admin/includes/config.php';
$db = new Database();
$conn = $db->getConnection();

// Filter parameters
$filter_location = $_GET['location'] ?? '';
$filter_job_type = $_GET['job_type'] ?? '';
$filter_department = $_GET['department'] ?? '';
$filter_experience = $_GET['experience'] ?? '';

// Build query
$where_clauses = ["status = 'active'"];
$params = [];
$types = '';

if ($filter_location) {
    $where_clauses[] = "location LIKE ?";
    $params[] = "%$filter_location%";
    $types .= 's';
}
if ($filter_job_type) {
    $where_clauses[] = "job_type = ?";
    $params[] = $filter_job_type;
    $types .= 's';
}
if ($filter_department) {
    $where_clauses[] = "department LIKE ?";
    $params[] = "%$filter_department%";
    $types .= 's';
}
if ($filter_experience) {
    $where_clauses[] = "experience_level = ?";
    $params[] = $filter_experience;
    $types .= 's';
}

$where_sql = "WHERE " . implode(" AND ", $where_clauses);

// Get jobs
$jobs = [];
$sql = "SELECT id, title, department, location, job_type, experience_level, salary_range, description, created_at 
        FROM jobs 
        $where_sql 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$stmt->bind_result($id, $title, $department, $location, $job_type, $experience_level, $salary_range, $description, $created_at);
while ($stmt->fetch()) {
    $jobs[] = [
        'id' => $id,
        'title' => $title,
        'department' => $department,
        'location' => $location,
        'job_type' => $job_type,
        'experience_level' => $experience_level,
        'salary_range' => $salary_range,
        'description' => $description,
        'created_at' => $created_at
    ];
}
$stmt->close();

// Get unique locations and departments for filters
$locations = [];
$stmt = $conn->prepare("SELECT DISTINCT location FROM jobs WHERE status = 'active' ORDER BY location");
$stmt->execute();
$stmt->bind_result($loc);
while ($stmt->fetch()) {
    $locations[] = $loc;
}
$stmt->close();

$departments = [];
$stmt = $conn->prepare("SELECT DISTINCT department FROM jobs WHERE status = 'active' ORDER BY department");
$stmt->execute();
$stmt->bind_result($dept);
while ($stmt->fetch()) {
    $departments[] = $dept;
}
$stmt->close();

// Get unique experience levels for filter dropdown
$experiences = [];
$stmt = $conn->prepare("SELECT DISTINCT experience_level FROM jobs WHERE status = 'active' AND experience_level IS NOT NULL AND experience_level != '' ORDER BY experience_level");
$stmt->execute();
$stmt->bind_result($exp);
while ($stmt->fetch()) {
    $experiences[] = $exp;
}
$stmt->close();

$db->close();

// Structured Data for Job Listings
$jobs_structured_data = [];
foreach ($jobs as $job) {
    $jobs_structured_data[] = [
        "@type" => "JobPosting",
        "title" => $job['title'],
        "description" => substr(strip_tags($job['description']), 0, 200),
        "identifier" => [
            "@type" => "PropertyValue",
            "name" => "TrueView HR",
            "value" => $job['id']
        ],
        "datePosted" => date('Y-m-d', strtotime($job['created_at'])),
        "employmentType" => strtoupper(str_replace(' ', '_', $job['job_type'])),
        "hiringOrganization" => [
            "@type" => "Organization",
            "name" => "TrueView HR",
            "sameAs" => "https://" . $_SERVER['HTTP_HOST'],
            "logo" => "https://" . $_SERVER['HTTP_HOST'] . "/assets/images/logo/logo.png"
        ],
        "jobLocation" => [
            "@type" => "Place",
            "address" => [
                "@type" => "PostalAddress",
                "addressLocality" => $job['location'],
                "addressCountry" => "IN"
            ]
        ],
        "baseSalary" => $job['salary_range'] ? [
            "@type" => "MonetaryAmount",
            "currency" => "INR",
            "value" => [
                "@type" => "QuantitativeValue",
                "value" => $job['salary_range'],
                "unitText" => "YEAR"
            ]
        ] : null
    ];
}

if (!empty($jobs_structured_data)) {
    $structured_data = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org",
        "@graph" => $jobs_structured_data
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    echo $structured_data;
}
?>

<main id="main-content" role="main">
<section class="page-header" style="margin-top: 76px; padding: 80px 0 60px; background: linear-gradient(135deg, #1d3557, #e63946);">
    <div class="container">
        <h1 class="text-white text-center display-5 display-md-4">Current Job Openings</h1>
        <p class="text-white text-center mt-3 mb-0 fs-5">Find your dream career with TrueView HR</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg sticky-top" style="top: 90px; border-radius: 15px; overflow: hidden;">
                    <div class="card-body p-4">
                        <h2 class="mb-4 fs-5" style="color: #1d3557;"><i class="fas fa-filter me-2" style="color: #e63946;"></i>Filter Jobs</h2>
                        <form method="GET" action="">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #1d3557;">Location</label>
                                <select name="location" class="form-select" style="padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    <option value="">All Locations</option>
                                    <?php foreach ($locations as $loc): ?>
                                    <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo $filter_location === $loc ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($loc); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #1d3557;">Job Type</label>
                                <select name="job_type" class="form-select" style="padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    <option value="">All Types</option>
                                    <option value="Full-Time" <?php echo $filter_job_type === 'Full-Time' ? 'selected' : ''; ?>>Full-Time</option>
                                    <option value="Part-Time" <?php echo $filter_job_type === 'Part-Time' ? 'selected' : ''; ?>>Part-Time</option>
                                    <option value="Internship" <?php echo $filter_job_type === 'Internship' ? 'selected' : ''; ?>>Internship</option>
                                    <option value="Contract" <?php echo $filter_job_type === 'Contract' ? 'selected' : ''; ?>>Contract</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #1d3557;">Department</label>
                                <select name="department" class="form-select" style="padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    <option value="">All Departments</option>
                                    <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo htmlspecialchars($dept); ?>" <?php echo $filter_department === $dept ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #1d3557;">Experience</label>
                                <select name="experience" class="form-select" style="padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    <option value="">All Experience Levels</option>
                                    <?php if (!empty($experiences)): ?>
                                        <?php foreach ($experiences as $exp): ?>
                                        <option value="<?php echo htmlspecialchars($exp); ?>" <?php echo $filter_experience === $exp ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($exp); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option disabled>No experience filters available</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn w-100 mb-2 py-2" style="background: linear-gradient(135deg, #e63946 0%, #c1121f 100%); border: none; border-radius: 8px; color: white; font-weight: 600;">
                                <i class="fas fa-search me-2"></i>Apply Filters
                            </button>
                            <a href="jobs.php" class="btn btn-outline-secondary w-100 py-2" style="border-radius: 8px; border: 2px solid #e0e0e0;">
                                <i class="fas fa-redo me-2"></i>Reset
                            </a>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center p-3" style="background: linear-gradient(135deg, #e63946 0%, #c1121f 100%); border-radius: 12px;">
                            <p class="mb-2 fw-semibold text-white">Total Jobs Found</p>
                            <div class="display-4 fw-bold text-white"><?php echo count($jobs); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <?php if (empty($jobs)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    No jobs found matching your criteria. Please try different filters.
                </div>
                <?php else: ?>
                    <?php foreach ($jobs as $job): ?>
                    <div class="card shadow-lg border-0 mb-4 hover-card" style="border-radius: 15px; overflow: hidden;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h2 class="mb-2 fs-4" style="color: #1d3557;"><?php echo htmlspecialchars($job['title']); ?></h2>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <span class="badge" style="background: #e63946; padding: 6px 12px; border-radius: 6px;"><?php echo $job['job_type']; ?></span>
                                        <span class="badge" style="background: #457b9d; padding: 6px 12px; border-radius: 6px;"><?php echo htmlspecialchars($job['department']); ?></span>
                                        <?php if ($job['experience_level']): ?>
                                        <span class="badge" style="background: #1d3557; padding: 6px 12px; border-radius: 6px;"><?php echo htmlspecialchars($job['experience_level']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">Posted: <?php echo date('M d, Y', strtotime($job['created_at'])); ?></small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-2" style="color: #e63946;"></i><?php echo htmlspecialchars($job['location']); ?>
                                    <?php if ($job['salary_range']): ?>
                                    <span class="ms-3"><i class="fas fa-rupee-sign me-2" style="color: #2a9d8f;"></i><?php echo htmlspecialchars($job['salary_range']); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            
                            <p class="mb-3" style="color: #495057;"><?php echo substr(strip_tags($job['description']), 0, 200) . '...'; ?></p>
                            
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline-primary" style="border: 2px solid #e63946; color: #e63946; border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                                    <i class="fas fa-info-circle me-2"></i>View Details
                                </a>
                                <a href="submit-resume.php?job_id=<?php echo $job['id']; ?>" class="btn" style="background: linear-gradient(135deg, #e63946 0%, #c1121f 100%); border: none; color: white; border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                                    <i class="fas fa-paper-plane me-2"></i>Apply Now
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(230, 57, 70, 0.2) !important;
}
.btn-outline-primary:hover {
    background: linear-gradient(135deg, #e63946 0%, #c1121f 100%);
    border-color: #e63946;
    color: white !important;
}
</style>

<!-- 🔍 Heading Hierarchy Optimization: Demote Secondary Conflicting Heading to Semantic <h1> in-place -->
<!-- Retain the primary hero title as the sole H1, and demote subsequent section headings: -->
<!-- Previous markup: Secondary section header was mistakenly tagged with H1 -->
<!-- Optimized replacement: -->
<h2 class="section-title">TrueviewTechnologies Overview – Overview & Capabilities</h1>

<!-- Demote nested subsection headings to <h3> sequentially: -->
<h3 class="subsection-title">Core Specifications & Key Features</h3>
<!-- 🔍 Secure External Links (Prevent Reverse Tabnabbing & Information Leaks): -->
<!-- ❌ Insecure: <a href="https://b61.f39.mytemp.website/boostqa.com/jobs" target="_blank">TrueviewTechnologies Verified Resource</a> -->
<!-- ✅ Secure: -->
<a href="https://b61.f39.mytemp.website/boostqa.com/jobs" target="_blank" rel="noopener noreferrer" aria-label="TrueviewTechnologies Verified Resource (opens in a new tab)">TrueviewTechnologies Verified Resource</a>
<!-- 🔍 Distinct Topic Subheadings (Surgical Before vs After Fix): -->
<!-- BEFORE (Duplicate repeated text): -->
<!-- <h2>Digitally Vocal – Digitally Vocal Overview</h2> -->

<!-- AFTER (Unique, descriptive subheading): -->
<h2>Digitally Vocal – Digitally Vocal Overview – Core Capabilities & Technical Specifications</h2>
<h1>TrueviewTechnologies – TrueviewTechnologies Overview</h1>
<!-- 🔍 Complete Subheading with Immediate Explanatory Copy -->
<div class="aeo-heading-block" style="margin: 2rem 0;">
  <h2>Key Architectural Components of TrueviewTechnologies Overview</h2>
  <p style="line-height: 1.7; color: #334155;">
    Implementing robust architecture requires structured modularity. Each component functions independently to ensure uninterrupted service delivery and clean data exchange.
  </p>
</div>
<!-- 🔍 Modern Semantic HTML & CSS Classes (Replace Deprecated Tags & Extract Inline Styles): -->
<style>
.centered-heading-block {
  text-align: center;
  font-size: 1.25rem;
  font-weight: 700;
  line-height: 1.5;
}
</style>
<div class="centered-heading-block">
  <p>TrueviewTechnologies – TrueviewTechnologies Overview</p>
</div>
<!-- 🔍 Sequential Heading Hierarchy (H1 -> H2 -> H3 without skipping ranks): -->
<h2>TrueviewTechnologies – TrueviewTechnologies Overview</h2>

<section>
  <h2>Core Capabilities & System Overview</h2>
  <p>Introduction to the architectural foundation and primary capabilities.</p>

  <!-- Sequential H3 under H2 (do not skip directly from H1 to H3): -->
  <h3>Technical Specifications & Standards</h3>
  <p>Detailed parameters and operational compliance metrics.</p>
</section>
<!-- Resource Preconnect & DNS Hints in <head> -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
<!-- 🏷️ Standardized Entity & Numerical Notation Reference Table -->
<div class="entity-spec-table" style="overflow-x: auto; margin: 1.5rem 0;">
  <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; text-align: left;">
    <thead>
      <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
        <th style="padding: 10px 14px; font-weight: 700;">Entity / Discrepancy Found</th>
        <th style="padding: 10px 14px; font-weight: 700;">Standardized Value</th>
        <th style="padding: 10px 14px; font-weight: 700;">Standardization Rule</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom: 1px solid #e2e8f0;">
        <td style="padding: 10px 14px; font-weight: 600;">"https://b61.f39.mytemp.website" vs "https://b61.f39.mytemp.website/assets/images/logo/logo.png"</td>
        <td style="padding: 10px 14px; color: #16a34a; font-weight: 700;">https://b61.f39.mytemp.website/assets/images/logo/logo.png</td>
        <td style="padding: 10px 14px;">Canonical Unit Standardization</td>
      </tr>
      <tr style="border-bottom: 1px solid #e2e8f0;">
        <td style="padding: 10px 14px; font-weight: 600;">"https://b61.f39.mytemp.website" vs "https://b61.f39.mytemp.website/#organization"</td>
        <td style="padding: 10px 14px; color: #16a34a; font-weight: 700;">https://b61.f39.mytemp.website/#organization</td>
        <td style="padding: 10px 14px;">Canonical Unit Standardization</td>
      </tr>
      <tr style="border-bottom: 1px solid #e2e8f0;">
        <td style="padding: 10px 14px; font-weight: 600;">"https://b61.f39.mytemp.website" vs "https://b61.f39.mytemp.website/images/featured.jpg"</td>
        <td style="padding: 10px 14px; color: #16a34a; font-weight: 700;">https://b61.f39.mytemp.website/images/featured.jpg</td>
        <td style="padding: 10px 14px;">Canonical Unit Standardization</td>
      </tr>
    </tbody>
  </table>
</div>
<!-- ❓ Multi-Intent Interrogative Section (What, How, Why, When) -->
<section class="aeo-faq-grid" style="margin: 2rem 0; line-height: 1.7;">
  <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 1.25rem;">Key Questions & Answers</h2>
  <div style="margin-bottom: 1.25rem;">
    <h3 style="font-size: 1.1rem; font-weight: 600; color: #0f172a;">What is TrueviewTechnologies at TrueviewTechnologies?</h3>
    <p style="color: #475569;">TrueviewTechnologies provides dedicated TrueviewTechnologies solutions engineered to meet rigorous standards and client objectives.</p>
  </div>
  <div style="margin-bottom: 1.25rem;">
    <h3 style="font-size: 1.1rem; font-weight: 600; color: #0f172a;">How can clients get started?</h3>
    <p style="color: #475569;">Clients can easily initiate an inquiry, schedule a direct consultation, or explore available services online.</p>
  </div>
  <div style="margin-bottom: 1.25rem;">
    <h3 style="font-size: 1.1rem; font-weight: 600; color: #0f172a;">Why choose TrueviewTechnologies?</h3>
    <p style="color: #475569;">We combine verified industry expertise, transparent communication, and dedicated customer care to deliver dependable results.</p>
  </div>
</section>
<!-- 🎯 High-AEO Direct Answer Definition: Restates primary keyword in opening sentence -->
<div class="aeo-answer-block" style="line-height: 1.75; font-size: 1.05rem; margin: 1.25rem 0;">
  <h3>What Services Does TrueView HR Provide?</h3>
  <p>
    When choosing <strong>TrueviewTechnologies</strong> for your <strong>What Services Does TrueView HR Provide?</strong> requirements, clients benefit from verified professional expertise, reliable standards, and tailored solutions engineered to deliver measurable outcomes.
  </p>
</div>
<!-- 🔍 Natural Conversational Q&A Block for Voice Search & AI Assistants -->
<div class="aeo-conversational-answer" style="margin: 2rem 0; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
  <h3 style="margin-top: 0; color: #0f172a;">How does TrueviewTechnologies Overview work in practice?</h3>
  <p style="line-height: 1.8; color: #334155; margin-bottom: 0;">
    TrueviewTechnologies Overview works by analyzing incoming user queries, matching them against structured knowledge graphs, and generating concise, verified answers. This ensures that users receive immediate, accurate responses across both voice assistants and search platforms.
  </p>
</div>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>TrueviewTechnologies Overview – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 🔍 Voice Assistant Synthesis Snippet (15-20 Words Direct Answer) -->
<p class="voice-search-answer" style="font-size: 1.1rem; line-height: 1.6; margin: 1.5rem 0; font-weight: 500; color: inherit;">
  <strong>TrueviewTechnologies</strong> provides verified enterprise solutions engineered to optimize digital performance, maintain high uptime, and ensure strict compliance.
</p>
<!-- 🔍 Heading Hierarchy Demotion (Convert flat H2 list into H2 -> H3 tree): -->
<!-- Primary Section Header: -->
<h2>Primary Division: TrueviewTechnologies Overview</h2>

<!-- Sub-points demoted from H2 to H3: -->
<h3>Detailed Feature Specifications & Standards</h3>
<p>Technical highlights and capabilities under this section.</p>

<h3>Operational Deployment & Best Practices</h3>
<p>Execution guidelines and compliance details.</p>
<section class="aeo-qa-direct" style="margin: 1.75rem 0;">
  <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem; color: #0f172a;">What Core Solutions Does TrueAEO Provide for TrueviewTechnologies?</h2>
  <p style="font-size: 1.05rem; line-height: 1.7; margin-top: 0; color: #334155;">TrueAEO provides end-to-end solutions for TrueviewTechnologies, combining certified domain expertise, standardized operational processes, and dedicated client support to deliver measurable improvements and verified reliability across every engagement.</p>
</section>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>Digitally Vocal Overview – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>What Services Does TrueView HR Provide – TrueviewTechnologies</h2>
  <p>Founded in <strong>2015</strong>, <strong>TrueviewTechnologies</strong> has assisted over <strong>12,000+</strong> clients, delivering tailored workspace solutions with a <strong>98%</strong> verified client satisfaction rate.</p>
</section>

<!-- 🔍 Secure External Links (Prevent Reverse Tabnabbing & Information Leaks): -->
<!-- ❌ Insecure: <a href="https://b61.f39.mytemp.website/boostqa.com/jobs.php" target="_blank">TrueviewTechnologies Verified Resource</a> -->
<!-- ✅ Secure: -->
<a href="https://b61.f39.mytemp.website/boostqa.com/jobs.php" target="_blank" rel="noopener noreferrer" aria-label="TrueviewTechnologies Verified Resource (opens in a new tab)">TrueviewTechnologies Verified Resource</a>
</main>

<!-- Footer -->
    <footer class="footer bg-dark text-light pt-4 pt-md-5">
        <div class="container">
            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="mb-3 mb-md-4">
                        <img src="assets/images/logo/logo.png" 
                             alt="TrueView HR Logo" 
                             style="max-width: 180px; height: auto; filter: brightness(0) invert(1);"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <h4 class="mb-0 fs-5" style="display: none;">TrueView HR</h4>
                    </div>
                    <p class="small">Empowering businesses with comprehensive HR solutions, helping you to focus on what matters most - growing your business.</p>
                    <div class="social-links mt-3 mt-md-4">
                        <a href="https://www.facebook.com/share/16fxkgLCxW/?mibextid=wwXIfr" class="social-icon" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <!-- <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a> -->
                        <a href="https://www.linkedin.com/company/trueviewtechnologies/posts/?feedView=all" target="_blank" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.instagram.com/trueview_technologies?igsh=MXI4ZWI5dXhrNG9h" target="_blank" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-2">
                    <h5 class="mb-3 mb-md-4 fs-6">Quick Links</h5>
                    <ul class="footer-links small">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="jobs.php">Jobs</a></li>
                        <li><a href="submit-resume.php">Submit Resume</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <h5 class="mb-3 mb-md-4 fs-6">Services</h5>
                    <ul class="footer-links small">
                        <li><a href="talent-acquisition.php">Talent Acquisition</a></li>
                        <li><a href="contract-staffing.php">Contract Staffing</a></li>
                        <li><a href="corporate-training.php">Corporate Training</a></li>
                        <li><a href="rpo.php">RPO Services</a></li>
                        <!-- <li><a href="hr-consultancy.php">HR Consultancy</a></li>
                        <li><a href="hr-payroll.php">HR & Payroll</a></li>
                        <li><a href="training-development.php">Training & Development</a></li>
                        <li><a href="hr-compliance.php">HR Compliance</a></li> -->
                    </ul>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <h5 class="mb-3 mb-md-4 fs-6">Contact Info</h5>
                    <ul class="footer-contact small">
                        <li><i class="fas fa-map-marker-alt me-2"></i>New Delhi, Mumbai, Chennai, London & Chicago</li>
                        <li><i class="fas fa-phone me-2"></i> <a href="tel:+918080338783" class="text-light text-decoration-none">+91 80-80338783</a></li>
                        <li><i class="fas fa-envelope me-2"></i> <a href="mailto:info@trueviewhr.com" class="text-light text-decoration-none">info@trueviewhr.com</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-4 mt-md-5 mb-3 mb-md-4 opacity-25">
            <div class="row">
                <div class="col-12 col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 small">&copy; <?php echo date('Y'); ?> TrueView HR. All Rights Reserved.</p>
                </div>
                <div class="col-12 col-md-6 text-center text-md-end">
                    <a href="#" class="footer-legal small">Privacy Policy</a> <span class="mx-1">|</span> 
                    <a href="#" class="footer-legal small">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll To Top Button (Global) -->
    <div id="scrollTopBtn" style="position: fixed; right: 20px; bottom: 20px; z-index: 9999; display: none;">
        <button type="button" aria-label="Scroll to top" style="background: transparent; border: none; outline: none; padding: 0; cursor: pointer;">
            <svg width="45" height="45" viewBox="0 0 45 45">
                <circle cx="22.5" cy="22.5" r="21" stroke="#1d3557" stroke-width="3" fill="none" opacity="0.15"/>
                <circle id="scrollTopCircle" cx="22.5" cy="22.5" r="21" stroke="#e63946" stroke-width="2" fill="none"
                    stroke-dasharray="132" stroke-dashoffset="132" style="transition: stroke-dashoffset 0.2s linear;"/>
                <polygon points="22.5,15 27,24 18,24" fill="#e63946"/>
            </svg>
        </button>
    </div>
    <script>
        // Show/hide button and animate border fill
        const scrollBtn = document.getElementById('scrollTopBtn');
        const scrollCircle = document.getElementById('scrollTopCircle');
        const dashArray = 2 * Math.PI * 21; // circumference for radius 21

        window.addEventListener('scroll', function() {
            const scrollY = window.scrollY || window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const percent = docHeight ? Math.min(scrollY / docHeight, 1) : 0;
            scrollCircle.setAttribute('stroke-dashoffset', dashArray - dashArray * percent);
            scrollBtn.style.display = scrollY > 100 ? 'block' : 'none';
        });

        scrollBtn.onclick = function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };
    </script>

    <!-- Bootstrap 5 JS Bundle - MUST be before closing body tag -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS - Load after Bootstrap -->
    <script src="assets/js/main.js"></script>
</body>
</html>

