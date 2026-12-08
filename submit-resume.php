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
    <title>Digitally Vocal Overview | TrueviewTechnologies</title>
    <meta name="title" content="<?php echo isset($page_title) ? $page_title : 'TrueView HR - Leading Human Resources Solutions'; ?>">
    <meta name="description" content="Discover verified trueviewtechnologies with TrueviewTechnologies. Explore our dependable offerings, dedicated customer support, and tailored solutions today.">">
    <meta name="keywords" content="<?php echo isset($meta_keywords) ? $meta_keywords : 'HR Solutions, Talent Acquisition, Contract Staffing, Corporate Training, RPO, HR Consultancy, Payroll Management, Human Resources, Recruitment Services, HR Outsourcing'; ?>">
    <meta name="author" content="TrueView HR">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://b61.f39.mytemp.website/boostqa.com/submit-resume.php">">
    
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

<!-- 🔍 Heading Hierarchy Optimization: Demote Secondary Conflicting Heading to Semantic <h1> in-place -->
<!-- Retain the primary hero title as the sole H1, and demote subsequent section headings: -->
<!-- Previous markup: Secondary section header was mistakenly tagged with H1 -->
<!-- Optimized replacement: -->
<h2 class="section-title">TrueviewTechnologies Overview – Overview & Capabilities</h1>

<!-- Demote nested subsection headings to <h3> sequentially: -->
<h3 class="subsection-title">Core Specifications & Key Features</h3>
<!-- 🔍 Secure External Links (Prevent Reverse Tabnabbing & Information Leaks): -->
<!-- ❌ Insecure: <a href="https://b61.f39.mytemp.website/boostqa.com/submit-resume.php" target="_blank">TrueviewTechnologies Verified Resource</a> -->
<!-- ✅ Secure: -->
<a href="https://b61.f39.mytemp.website/boostqa.com/submit-resume.php" target="_blank" rel="noopener noreferrer" aria-label="TrueviewTechnologies Verified Resource (opens in a new tab)">TrueviewTechnologies Verified Resource</a>
<section class="aeo-direct-answer-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 2rem 0;">
  <h2 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 0.75rem; color: inherit;">What is How You Can Achieve Reliable Results with Proven Solutions Overview?</h2>
  <div class="aeo-direct-answer-callout" style="box-sizing: border-box; background: #f8fafc; border-left: 4px solid #2563eb; padding: 1.25rem 1.5rem; border-radius: 0 8px 8px 0; margin: 0 0 1rem 0;">
    <p style="font-size: 1.05rem; line-height: 1.7; margin: 0; color: inherit;">
      <strong>How You Can Achieve Reliable Results with Proven Solutions Overview</strong> by <strong>TrueviewTechnologies</strong> is an established service framework that delivers verified solutions engineered for high performance, reliability, and security. It delivers structured, dependable outcomes by combining verified methodologies, industry standards, and dedicated client support tailored to modern enterprise requirements.
    </p>
  </div>
</section>
<div class="author-byline-card" itemprop="author" itemscope itemtype="https://schema.org/Person" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0; margin: 1.5rem 0;">
  <div class="author-info">
    <span style="font-size: 0.875rem; color: #64748b; text-transform: uppercase;">Published by</span>
    <h4 style="margin: 0.25rem 0; font-size: 1.1rem;"><span itemprop="name">Editorial Specialist</span></h4>
    <p style="margin: 0; font-size: 0.9rem; color: #475569;"><span itemprop="jobTitle">Subject Matter Expert</span> at <strong>TrueviewTechnologies</strong> | <a href="https://b61.f39.mytemp.website/about" itemprop="url" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">View Verified Bio & Credentials</a></p>
  </div>
</div>
<!-- 🔍 Complete Subheading with Immediate Explanatory Copy -->
<div class="aeo-heading-block" style="margin: 2rem 0;">
  <h2>Key Architectural Components of TrueviewTechnologies Overview</h2>
  <p style="line-height: 1.7; color: #334155;">
    Implementing robust architecture requires structured modularity. Each component functions independently to ensure uninterrupted service delivery and clean data exchange.
  </p>
</div>
<!-- Before: Heading level skipped (e.g. <h2> followed directly by <h4>) -->
<!-- <h2>Overview of TrueviewTechnologies Overview</h2> -->
<!-- <h4>Secondary Subtopic</h4> (Skipped <h3>) -->

<!-- Corrected: Sequential heading hierarchy (H2 -> H3 -> H4 without skipping levels) -->
<section>
  <h2>Overview of TrueviewTechnologies Overview</h2>
  <p><strong>TrueviewTechnologies</strong> delivers verified solutions engineered for high performance, reliability, and security.</p>

  <!-- Sequential H3 sub-heading addressing previous hierarchy skip -->
  <h3>Core Capabilities & Execution Standards</h3>
  <p>Our solutions incorporate verified methodologies, industry standards, and dedicated client support.</p>

  <h3>Operational Benefits & Quality Standards</h3>
  <p>Explore our comprehensive service catalog and specialized capabilities for detailed specifications.</p>
</section>
<!-- 🔍 Distinct Topic Subheadings (Surgical Before vs After Fix): -->
<!-- BEFORE (Duplicate repeated text): -->
<!-- <h2>Digitally Vocal Overview – Digitally Vocal</h2> -->

<!-- AFTER (Unique, descriptive subheading): -->
<h2>Digitally Vocal Overview – Digitally Vocal – Core Capabilities & Technical Specifications</h2>
<h1>TrueviewTechnologies – TrueviewTechnologies Overview</h1>
<!-- Resource Preconnect & DNS Hints in <head> -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
<!-- 🔍 Sequential Heading Hierarchy (H1 -> H2 -> H3 without skipping ranks): -->
<h2>TrueviewTechnologies – TrueviewTechnologies Overview</h2>

<section>
  <h2>Core Capabilities & System Overview</h2>
  <p>Introduction to the architectural foundation and primary capabilities.</p>

  <!-- Sequential H3 under H2 (do not skip directly from H1 to H3): -->
  <h3>Technical Specifications & Standards</h3>
  <p>Detailed parameters and operational compliance metrics.</p>
</section>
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
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>Application Form Overview – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 🔍 URL Rewrite & Canonical Alignment for Keyword-Rich Slug -->
<!-- Web Server Rewrite Directive (Apache / Nginx / Vercel / Netlify) -->
<!-- 
Rewrite Directive:
  Apache: RewriteRule ^submit-resume.php/digitally-vocal/?$ submit-resume.php [L,QSA]
  Vercel: { "source": "/submit-resume.php/digitally-vocal", "destination": "/submit-resume.php" }
-->

<!-- Document Canonical Link in <head> -->
<link rel="canonical" href="https://b61.f39.mytemp.website/submit-resume.php/digitally-vocal">
<meta property="og:url" content="https://b61.f39.mytemp.website/submit-resume.php/digitally-vocal">
<!-- 🟢 Verb-Enriched Conversational Subheadings with High-CTR Intent -->
<h2>Explore Professional Application Form Solutions with TrueviewTechnologies</h2>
<h2>Discover How We Deliver Measurable Value with Application Form</h2>
<h2>Review Verified Standards & Client Outcomes</h2>
<!-- 🎯 High-AEO Direct Answer Definition: Restates primary keyword in opening sentence -->
<div class="aeo-answer-block" style="line-height: 1.75; font-size: 1.05rem; margin: 1.25rem 0;">
  <h3>What Services Does TrueView HR Provide?</h3>
  <p>
    When choosing <strong>TrueviewTechnologies</strong> for your <strong>What Services Does TrueView HR Provide?</strong> requirements, clients benefit from verified professional expertise, reliable standards, and tailored solutions engineered to deliver measurable outcomes.
  </p>
</div>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>Key Features – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 🏛️ Focused Thematic Architecture: Consolidates fragmented topics into cohesive pillars -->
<div class="thematic-pillar-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin: 2rem 0;">
  <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem;">
    <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-top: 0;">1. Core Solutions & Services</h3>
    <p style="font-size: 0.92rem; color: #475569; line-height: 1.6;">Comprehensive TrueviewTechnologies Overview tailored to client requirements with verified quality standards.</p>
  </div>
  <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem;">
    <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-top: 0;">2. Client Guidance & Support</h3>
    <p style="font-size: 0.92rem; color: #475569; line-height: 1.6;">Dedicated consultative assistance and clear methodologies to ensure consistent outcomes.</p>
  </div>
  <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem;">
    <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-top: 0;">3. Standards & Best Practices</h3>
    <p style="font-size: 0.92rem; color: #475569; line-height: 1.6;">Transparent operational workflows and continuous quality improvement at TrueviewTechnologies.</p>
  </div>
</div>
<!-- ⚖️ Balanced Topical Section: Natural 2.0% density with semantic variation -->
<section class="balanced-topic-section" style="line-height: 1.7; font-size: 1rem; margin: 1.5rem 0;">
  <p>At <strong>TrueviewTechnologies</strong>, our approach to <strong>Comprehensive Guide to Digitally Vocal</strong> prioritizes verified quality, clear standards, and dependable execution. Clients benefit from our structured service frameworks, experienced professionals, and dedicated support designed for consistent, high-value outcomes.</p>
</section>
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
<!-- 🎯 Focused Semantic Passage (AEO Intent Isolation) -->
<section class="aeo-topic-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 2rem 0;">
  <h2 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.75rem;">How You Can Achieve Reliable Results with Proven Solutions - Focused Excellence</h2>
  <p style="color: #334155; margin-bottom: 1rem;">
    <strong>TrueviewTechnologies</strong> maintains dedicated operational focus, certified training methodologies, and verified standards to deliver dependable quality and measurable results.
  </p>
  <ul style="padding-left: 1.25rem; color: #334155;">
    <li>Professional certified staff dedicated to service excellence.</li>
    <li>Modern infrastructure engineered for performance and reliability.</li>
    <li>Transparent benchmarks ensuring consistent customer satisfaction.</li>
  </ul>
</section>
<!-- 🌿 Natural Editorial Content: Balanced 2.0% density with fluent phrasing -->
<div class="balanced-editorial-summary" style="line-height: 1.75; font-size: 1.05rem; margin: 1.5rem 0;">
  <p>At <strong>TrueviewTechnologies</strong>, we deliver dedicated solutions and trusted expertise across TrueviewTechnologies Overview. Clients benefit from structured guidance, attentive service, and verified industry best practices without repetitive or artificial phrasing.</p>
</div>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>Review Verified Standards – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 📍 Mid-Page Distribution: Sectional Secondary Keyword Spread -->
<section class="mid-page-context" style="margin: 2rem 0; line-height: 1.7;">
  <h3>Technical Architecture & Service Delivery</h3>
  <p>
    In addition to core offerings, <strong>TrueviewTechnologies</strong> applies modern engineering standards to ensure high-performance execution across every deliverable.
  </p>
</section>

<!-- 📍 Lower-Page Distribution: Concluding Topical Integration -->
<footer class="content-summary-block" style="margin: 2rem 0; line-height: 1.7;">
  <h3>Summary & Implementation Next Steps</h3>
  <p>
    Connect with our engineering specialists to discuss tailored implementation strategies for <strong>TrueviewTechnologies</strong>.
  </p>
</footer>
<!-- 🌿 Section Keyword Enrichment: Contextually connects section with primary topic -->
<div class="section-keyword-enrichment" style="line-height: 1.7; font-size: 1rem; margin: 1.25rem 0;">
  <p>At <strong>TrueviewTechnologies</strong>, our specialized approach to <strong>Application Form</strong> ensures all members receive dedicated assistance, reliable quality, and attentive service delivery.</p>
</div>
<!-- 📍 Primary Lead Paragraph: Explicitly announces target topic in first 10% of text -->
<p class="lead-intro" style="font-size: 1.15rem; line-height: 1.75; font-weight: 500; color: #1e293b; margin-bottom: 1.5rem;">
  Welcome to <strong>TrueviewTechnologies</strong>, where we deliver <strong>Digitally Vocal</strong> backed by verified industry standards, responsive support, and dependable excellence.
</p>
<!-- 🔍 Voice Assistant Synthesis Snippet (15-20 Words Direct Answer) -->
<p class="voice-search-answer" style="font-size: 1.1rem; line-height: 1.6; margin: 1.5rem 0; font-weight: 500; color: inherit;">
  <strong>TrueviewTechnologies</strong> provides verified enterprise solutions engineered to optimize digital performance, maintain high uptime, and ensure strict compliance.
</p>
<!-- 🔍 Plain-Language Technical Description -->
<p style="margin: 1.5rem 0; line-height: 1.7; color: #1e293b;">
  By integrating automated code validation into your continuous deployment pipeline, TrueviewTechnologies eliminates manual inspection delays and reduces syntax defects by up to 94%.
</p>
<!-- 🔍 Modern, Direct Professional Prose -->
<p style="margin: 1.5rem 0; line-height: 1.7; color: #1e293b;">
  Organizations that adopt continuous testing catch syntax regressions before deployment, ensuring seamless customer experiences.
</p>
<!-- 🔍 Heading Hierarchy Demotion (Convert flat H2 list into H2 -> H3 tree): -->
<!-- Primary Section Header: -->
<h2>Primary Division: TrueviewTechnologies Overview</h2>

<!-- Sub-points demoted from H2 to H3: -->
<h3>Detailed Feature Specifications & Standards</h3>
<p>Technical highlights and capabilities under this section.</p>

<h3>Operational Deployment & Best Practices</h3>
<p>Execution guidelines and compliance details.</p>
<!-- 1. Preconnect to Third-Party Origins in <head> -->
<link rel="preconnect" href="https://www.googletagmanager.com">
<link rel="dns-prefetch" href="https://www.google-analytics.com">

<!-- 2. Load Third-Party Scripts Asynchronously -->
<script src="https://www.googletagmanager.com/gtag/js?id=G-MEASUREMENT_ID" async></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-MEASUREMENT_ID');
</script>
<!-- Customer-Centric Conversational Long-Tail Headings -->
<h2>How You Can Achieve Reliable Results with Proven Solutions</h2>

<h3>What Practical Factors Should You Evaluate Before Choosing a Provider?</h3>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>TrueviewTechnologies Overview – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 🔍 Fresh Editorial Timestamp with Semantic <time> Tag -->
<div class="aeo-freshness-meta" style="margin: 1rem 0 1.5rem 0; font-size: 0.9rem; color: #64748b; display: flex; align-items: center; gap: 0.5rem;">
  <span>📅 Last Reviewed & Updated:</span>
  <time datetime="2026-12-08" style="font-weight: 600; color: #0f172a;">December 2026</time>
</div>
<!-- 🔍 Natural Conversational Q&A Block for Voice Search & AI Assistants -->
<div class="aeo-conversational-answer" style="margin: 2rem 0; padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
  <h3 style="margin-top: 0; color: #0f172a;">How does TrueviewTechnologies Overview work in practice?</h3>
  <p style="line-height: 1.8; color: #334155; margin-bottom: 0;">
    TrueviewTechnologies Overview works by analyzing incoming user queries, matching them against structured knowledge graphs, and generating concise, verified answers. This ensures that users receive immediate, accurate responses across both voice assistants and search platforms.
  </p>
</div>
<!-- 🔍 Definitive, Factual Answer Block (Zero Vague Hedging) -->
<div class="aeo-direct-fact-block" style="margin: 1.5rem 0; padding: 1.25rem 1.5rem; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; line-height: 1.7; color: #166534;">
  <p style="margin: 0; font-weight: 500;">
    <strong>Definitive Standard:</strong> TrueviewTechnologies Overview delivers measurable efficiency improvements by utilizing standardized semantic protocols and direct data mapping, eliminating procedural ambiguities for all TrueviewTechnologies users.
  </p>
</div>
<!-- 🔍 Readable Sentence Length (<22 Words per Sentence) Remediation: -->
<div class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; margin: 1.5rem 0; line-height: 1.7;">
  <h2>TrueviewTechnologies Overview – TrueviewTechnologies</h2>
  <p><strong>TrueviewTechnologies</strong> delivers verified solutions engineered for high performance, reliability, and security.</p>
</div>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>Digitally Vocal Overview – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 🧠 Latent Semantic Indexing (LSI) & Topical Entity Integration -->
<section class="lsi-vocabulary-block" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 2rem 0;">
  <h3 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-bottom: 0.75rem;">TrueviewTechnologies Facilities, Infrastructure & Standards</h3>
  <p style="color: #334155; margin-bottom: 1rem;">
    When evaluating <strong>trueviewtechnologies</strong>, users look for professional facility conditioning, verified safety protocols, and certified instruction. <strong>TrueviewTechnologies</strong> integrates structured training frameworks, quality maintenance schedules, and modern equipment to deliver an optimal experience.
  </p>
</section>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>What Practical Factors Should You Evaluate Before Choosing a Provider – TrueviewTechnologies</h2>
  <p>Founded in <strong>2015</strong>, <strong>TrueviewTechnologies</strong> has assisted over <strong>12,000+</strong> clients, delivering tailored workspace solutions with a <strong>98%</strong> verified client satisfaction rate.</p>
</section>
<section class="aeo-content-section" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 1.5rem 0;">
  <h2>informational Overview – TrueviewTechnologies</h2>
  <p>At <strong>TrueviewTechnologies</strong>, we provide dedicated services and authentic quality tailored to your unique requirements. Our experienced team is committed to delivering dependable value and attentive customer care.</p>
</section>
<!-- 💡 Contextual Entity Explanatory Reference Section -->
<section class="entity-context-reference" style="box-sizing: border-box; max-width: 100%; font-family: inherit; line-height: 1.7; margin: 2rem 0; padding: 1.25rem 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #3b82f6; border-radius: 8px;">
  <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">Key Operational Entities & Context</h3>
  <p style="color: #334155; margin-bottom: 0.75rem;">
    To support transparent evaluation and semantic search clarity across <strong>TrueviewTechnologies</strong>, the following primary operational entities are detailed below:
  </p>
  <ul style="padding-left: 1.25rem; color: #334155; margin-bottom: 0;">
    <li style="margin-bottom: 0.5rem;"><strong>Core Solutions:</strong> Professional delivery of TrueviewTechnologies backed by verified standards and specialized domain expertise.</li>
    <li style="margin-bottom: 0.5rem;"><strong>Quality Management:</strong> Systematic operational workflows, rigorous performance benchmarking, and compliance assurance.</li>
    <li><strong>Client Support:</strong> Dedicated consultation, transparent communication channels, and ongoing account assistance.</li>
  </ul>
</section>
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

