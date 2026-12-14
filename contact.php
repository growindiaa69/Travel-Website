<?php
ob_start(); // Add this at the very top

// Load config first before any output
require_once 'admin/includes/config.php';

$page_title = "Contact Us - Get in Touch with TrueView HR";
$meta_description = "Get in touch with TrueView HR. Contact us for HR solutions, talent acquisition, recruitment services, and consulting. We're here to help your business grow.";
$meta_keywords = "Contact TrueView HR, HR solutions contact, recruitment services, HR consultancy contact, talent acquisition contact, get in touch, business inquiry";
$canonical_url = "https://" . $_SERVER['HTTP_HOST'] . "/contact.php";
$og_type = "website";

// Structured Data for Contact Page
$structured_data = '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ContactPage",
    "mainEntity": {
        "@type": "Organization",
        "name": "TrueView HR",
        "url": "https://' . $_SERVER['HTTP_HOST'] . '",
        "logo": "https://' . $_SERVER['HTTP_HOST'] . '/assets/images/logo/logo.png",
        "contactPoint": [
            {
                "@type": "ContactPoint",
                "telephone": "+91-80-80338783",
                "contactType": "Customer Service",
                "email": "info@trueviewhr.com",
                "areaServed": ["IN", "US", "GB"],
                "availableLanguage": "English",
                "contactOption": "TollFree"
            }
        ],
        "address": [
            {
                "@type": "PostalAddress",
                "addressLocality": "New Delhi",
                "addressCountry": "IN"
            },
            {
                "@type": "PostalAddress",
                "addressLocality": "Mumbai",
                "addressCountry": "IN"
            },
            {
                "@type": "PostalAddress",
                "addressLocality": "Chennai",
                "addressCountry": "IN"
            },
            {
                "@type": "PostalAddress",
                "addressLocality": "London",
                "addressCountry": "GB"
            },
            {
                "@type": "PostalAddress",
                "addressLocality": "Chicago",
                "addressCountry": "US"
            }
        ]
    }
}
</script>';

// Generate CSRF token
$csrf_token = generate_csrf_token();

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


<main id="main-content" role="main">
    <section class="page-header" style="margin-top: 76px; padding: 80px 0 60px; background: linear-gradient(135deg, #1d3557, #e63946);">
        <div class="container">
            <h1 class="text-white text-center display-5 display-md-4">Get In Touch</h1>
            <p class="text-white text-center mt-3 mb-0 fs-5">We're here to help and answer any question you might have</p>
        </div>
    </section>
    
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="mb-4 fs-3">Send Us a Message</h2>
                            
                            <div id="contactMessage"></div>
                            
                            <form id="contactForm">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" style="color: #1d3557;">Full Name *</label>
                                        <input type="text" name="name" class="form-control" placeholder="John Doe" required style="padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" style="color: #1d3557;">Email Address *</label>
                                        <input type="email" name="email" class="form-control" placeholder="john@example.com" required style="padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" style="color: #1d3557;">Phone Number</label>
                                        <input type="tel" name="phone" class="form-control" placeholder="+91 98765 43210" style="padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" style="color: #1d3557;">Subject</label>
                                        <select name="subject" class="form-select" style="padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px;">
                                            <option value="">Select a subject</option>
                                            <option value="Talent Acquisition">Talent Acquisition</option>
                                            <option value="Contract Staffing">Contract Staffing</option>
                                            <option value="Corporate Training">Corporate Training</option>
                                            <option value="RPO Services">RPO Services</option>
                                            <option value="General Inquiry">General Inquiry</option>
                                            <option value="Partnership">Partnership Opportunity</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold" style="color: #1d3557;">Your Message *</label>
                                        <textarea name="message" class="form-control" rows="6" placeholder="Tell us about your requirements..." required style="padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px;"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-lg px-5 py-3" style="background: linear-gradient(135deg, #e63946 0%, #c1121f 100%); border: none; border-radius: 8px; color: white; font-weight: 600; transition: all 0.3s ease;">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg h-100" style="border-radius: 15px; overflow: hidden; background: linear-gradient(180deg, #e63946 0%, #c1121f 100%);">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column h-100 text-white">
                            <h2 class="mb-4 fs-4">Contact Information</h2>
                            
                            <div class="mb-4">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-phone-alt fs-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="fs-6 mb-1">Call Us</h4>
                                        <a href="tel:+918080338783" class="text-white text-decoration-none">+91 80-80338783</a>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-envelope fs-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="fs-6 mb-1">Email Us</h4>
                                        <a href="mailto:info@trueviewhr.com" class="text-white text-decoration-none">info@trueviewhr.com</a>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <i class="fas fa-map-marker-alt fs-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="fs-6 mb-1">Our Offices</h4>
                                        <p class="mb-0 small">New Delhi, Mumbai, Chennai, London & Chicago</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-auto pt-4">
                                <h4 class="fs-6 mb-3">Follow Us</h4>
                                <div class="d-flex gap-3">
                                    <a href="https://www.facebook.com/share/16fxkgLCxW/?mibextid=wwXIfr" target="_blank" class="text-white" style="font-size: 1.5rem;">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/company/trueviewtechnologies/posts/?feedView=all" target="_blank" class="text-white" style="font-size: 1.5rem;">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                    <a href="https://www.instagram.com/trueview_technologies?igsh=MXI4ZWI5dXhrNG9h" target="_blank" class="text-white" style="font-size: 1.5rem;">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
        
        fetch('contact-handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            const messageDiv = document.getElementById('contactMessage');
            
            if (data.success) {
                messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                this.reset();
            } else {
                messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
            }
            
            button.disabled = false;
            button.innerHTML = originalText;
            messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        })
        .catch(error => {
            document.getElementById('contactMessage').innerHTML = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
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

