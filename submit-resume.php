<?php
ob_start(); // Add this at the very top

$page_title = "Submit Your Resume - Apply for Jobs at TrueView HR";
$meta_description = "Submit your resume to TrueView HR and join our talent pool. Explore exciting career opportunities with leading organizations worldwide. Apply for jobs now!";
$meta_keywords = "Submit Resume, Apply for Jobs, Job Application, Career Opportunities, Upload Resume, Job Seekers, Employment Application, Join Talent Pool";
$canonical_url = "https://" . $_SERVER['HTTP_HOST'] . "/submit-resume.php";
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

// Get active jobs
require_once 'admin/includes/config.php';
$db = new Database();
$conn = $db->getConnection();

// Get pre-selected job from URL
$selected_job_id = intval($_GET['job_id'] ?? 0);

$jobs = [];
$stmt = $conn->prepare("SELECT id, title FROM jobs WHERE status = 'active' ORDER BY title");
$stmt->execute();
$stmt->bind_result($job_id, $job_title);
while ($stmt->fetch()) {
    $jobs[] = ['id' => $job_id, 'title' => $job_title];
}
$stmt->close();
$db->close();

$csrf_token = generate_csrf_token();
$has_jobs = count($jobs) > 0;
?>

<main id="main-content" role="main">
    <section class="page-header" style="margin-top: 76px; padding: 80px 0 60px; background: linear-gradient(135deg, #1d3557, #e63946);">
        <div class="container">
            <h1 class="text-white text-center display-5 display-md-4">Submit Your Resume</h1>
            <p class="text-white text-center mt-3 mb-0">Join our talent pool and explore exciting career opportunities</p>
        </div>
    </section>
    
    <section class="py-4 py-md-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="card shadow border-0">
                        <div class="card-body p-3 p-sm-4 p-md-5">
                            <h2 class="card-title mb-4 text-center text-md-start fs-3">Application Form</h2>
                            
                            <div id="responseMessage"></div>
                            
                            <form id="resumeForm" enctype="multipart/form-data">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">First Name *</label>
                                        <input type="text" name="first_name" class="form-control" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Last Name *</label>
                                        <input type="text" name="last_name" class="form-control" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Email *</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Phone *</label>
                                        <input type="tel" name="phone" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Apply For Position *</label>
                                        <select name="job_id" class="form-select" required>
                                            <option value="">Select Position</option>
                                            <option value="0">General Application (No Specific Position)</option>
                                            <?php foreach ($jobs as $job): ?>
                                            <option value="<?php echo $job['id']; ?>" <?php echo $selected_job_id == $job['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($job['title']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (!$has_jobs): ?>
                                        <div class="alert alert-info mt-2 mb-0">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <small>No specific positions are currently open. Select "General Application" to join our talent pool and we'll contact you when a suitable position becomes available.</small>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Upload Resume *</label>
                                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
                                        <small class="form-text text-muted d-block mt-1">Accepted formats: PDF, DOC, DOCX (Max 5MB)</small>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Cover Letter</label>
                                        <textarea name="cover_letter" class="form-control" rows="5" placeholder="Tell us why you'd be a great fit..."></textarea>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg w-100" style="background: linear-gradient(135deg, #e63946 0%, #c1121f 100%); border: none; border-radius: 8px; color: white; font-weight: 600; transition: all 0.3s ease;">
                                            <i class="fas fa-paper-plane me-2"></i>Submit Application
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Info Cards -->
                    <div class="row g-3 g-md-4 mt-3 mt-md-4">
                        <div class="col-12 col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-shield-alt text-primary fs-3 mb-2"></i>
                                <p class="mb-1 fw-bold">Secure & Private</p>
                                <small class="text-muted">Your data is protected</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-clock text-primary fs-3 mb-2"></i>
                                <p class="mb-1 fw-bold">Quick Response</p>
                                <small class="text-muted">We'll review within 48hrs</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="fas fa-user-check text-primary fs-3 mb-2"></i>
                                <p class="mb-1 fw-bold">Expert Review</p>
                                <small class="text-muted">HR professionals evaluate</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <script>
    document.getElementById('resumeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
        
        fetch('submit-resume-handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            const messageDiv = document.getElementById('responseMessage');
            
            if (data.success) {
                messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                this.reset();
            } else {
                messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
            }
            
            button.disabled = false;
            button.innerHTML = originalText;
            
            // Scroll to message
            messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        })
        .catch(error => {
            document.getElementById('responseMessage').innerHTML = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
            button.disabled = false;
            button.innerHTML = originalText;
        });
    });
    </script>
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

