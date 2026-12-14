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
    <title><?php echo isset($page_title) ? $page_title : 'TrueView HR - Leading Human Resources Solutions'; ?></title>
    <meta name="title" content="<?php echo isset($page_title) ? $page_title : 'TrueView HR - Leading Human Resources Solutions'; ?>">
    <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : 'TrueView HR provides comprehensive HR solutions including talent acquisition, contract staffing, corporate training, and RPO services. Partner with industry experts for your business success.'; ?>">
    <meta name="keywords" content="<?php echo isset($meta_keywords) ? $meta_keywords : 'HR Solutions, Talent Acquisition, Contract Staffing, Corporate Training, RPO, HR Consultancy, Payroll Management, Human Resources, Recruitment Services, HR Outsourcing'; ?>">
    <meta name="author" content="TrueView HR">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo isset($canonical_url) ? $canonical_url : 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    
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

