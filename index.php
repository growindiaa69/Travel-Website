<?php
// Include database connection and functions
/*require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Fetch latest 3 blog posts
$latestBlogsStmt = $conn->prepare("SELECT id, title, slug, content, excerpt, category, image, views, created_at FROM posts ORDER BY created_at DESC LIMIT 3");
$latestBlogsStmt->execute();
$latestBlogsStmt->store_result();
$latestBlogsStmt->bind_result($blog_id, $blog_title, $blog_slug, $blog_content, $blog_excerpt, $blog_category, $blog_image, $blog_views, $blog_created_at);

$latestBlogs = [];
while ($latestBlogsStmt->fetch()) {
    $latestBlogs[] = [
        'id' => $blog_id,
        'title' => $blog_title,
        'slug' => $blog_slug,
        'content' => $blog_content,
        'excerpt' => $blog_excerpt,
        'category' => $blog_category,
        'image' => $blog_image,
        'views' => $blog_views,
        'created_at' => $blog_created_at,
    ];
}
$latestBlogsStmt->close();
*/
?>
<!DOCTYPE html>
<html lang="en">

<?php
$pageTitle = "Best Digital Marketing & Content Agency Mumbai";
$pageDescription = "Digitally Vocal is Mumbai’s premier digital marketing & content writing agency, delivering expert SEO, engaging copy, blogs, and web content to boost your brand’s online growth.";
$pageKeywords = "digital marketing agency Mumbai, content writing agency Mumbai, SEO services Mumbai, social media marketing, web development Mumbai";
$canonicalURL = "https://digitallyvocal.com/";
$ogImage = "https://digitallyvocal.com/assets/img/logo.png";
$ogType = "website";

include __DIR__ . '/includes/head.php';
?>


<body>


    <?php
    $activePage = 'home';
    include __DIR__ . '/includes/header.php';
    ?>

    <!-- Header -->
    <div class="container-fluid bg-primary py-5 px-0" style="margin-bottom: 90px;">
        <div class="row mx-0 align-items-center">
            <div class="col-lg-6 px-md-5 text-center text-lg-left">
                <h1 class="display-2 text-uppercase mb-3" style="font-size:60px;">Top Digital Marketing & Content
                    Writing Agency</h1>
                <p class="text-dark mb-4">
                    Digitally Vocal is a leading digital marketing & content writing agency in Mumbai, delivering
                    end-to-end solutions for brands across India and worldwide. From SEO-driven website content and
                    creative social media campaigns to performance marketing, responsive web development, and mobile app
                    solutions, we help your business succeed online.
                </p>
                <a href="/contact-us" class="btn btn-dark text-uppercase mt-1 py-3 px-5">Contact Us</a>
            </div>
            <div class="col-lg-6 px-0 text-right d-none d-lg-block">
                <img class="img-fluid mt-5 mt-lg-0" src="./assets/img/header.png" alt="Digitally Vocal services header"
                    loading="lazy">
            </div>
        </div>
    </div>

    <!-- About -->
    <main>
        <section class="container py-5" style="margin-top:-120px;">
            <div class="container py-5">
                <div class="row align-items-center text-center text-lg-start">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img class="img-fluid" src="./assets/img/core.png"
                            alt="Core values illustration for content solutions" loading="lazy">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="display-4 text-uppercase mb-4">Who We Are</h2>
                        <p class="mb-4" style="text-align:left">
                            We believe strong values build lasting partnerships. Digitally Vocal is Mumbai's expert team
                            for digital marketing and content writing, combining strategic thinking with innovative
                            technology. Our professionals are skilled in SEO, SEM, social media, and content creation,
                            serving clients in real estate, technology, construction, retail, and more. We are
                            passionate about helping brands thrive in Mumbai's dynamic market and beyond.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section class="container py-5" style="margin-top:-120px;">
            <div class="container pt-5 pb-3">
                <h2 class="display-4 text-uppercase text-center mb-5">What We Offer</h2>
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div class="service-item rounded p-5 h-100">
                            <i class="fa fa-3x fa-bullhorn text-primary mb-4"></i>
                            <h4 class="text-uppercase mb-3">Digital Marketing <span class="d-block text-body">in
                                    Mumbai</span></h4>
                            <p class="m-0">Powerful SEO, SEM, paid ads, influencer marketing, and email campaigns
                                crafted for Mumbai's competitive business landscape.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="service-item rounded p-5 h-100">
                            <i class="fa fa-3x fa-pen-nib text-primary mb-4"></i>
                            <h4 class="text-uppercase mb-3">Content Writing <span class="d-block text-body">Agency in
                                    Mumbai</span></h4>
                            <p class="m-0">Keyword-rich blogs, website copy, product descriptions, LinkedIn articles,
                                and engaging social media posts tailored for Mumbai audiences and global reach.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="service-item rounded p-5 h-100">
                            <i class="fa fa-3x fa-code text-primary mb-4"></i>
                            <h4 class="text-uppercase mb-3">Web & <span class="d-block text-body">App Development in
                                    Mumbai</span></h4>
                            <p class="m-0">Custom websites and mobile apps built for local businesses and international
                                enterprises.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="service-item rounded p-5 h-100">
                            <i class="fa fa-3x fa-chart-line text-primary mb-4"></i>
                            <h4 class="text-uppercase mb-3">Performance Marketing</h4>
                            <p class="m-0">Data-driven strategies and ad campaigns for optimised ROI and proven growth.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="service-item rounded p-5 h-100">
                            <i class="fa fa-3x fa-lightbulb text-primary mb-4"></i>
                            <h4 class="text-uppercase mb-3">Creative Content Solutions</h4>
                            <p class="m-0">Branding, design, pitch decks, and video creation to enhance visibility and
                                drive engagement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- NEW SECTION: Insights & Latest Blogs -->
        <section class="container py-5" style="margin-top:-120px;">
            <div class="container pt-5 pb-3">
                <h2 class="display-4 text-uppercase text-center mb-5">Insights & Latest Blogs</h2>
                <p class="text-center mb-5">Stay updated with our latest insights on digital marketing trends, content
                    strategies, and industry best practices.</p>

                <div class="row">
                    <?php if (!empty($latestBlogs)): ?>
                        <?php foreach ($latestBlogs as $blog): ?>
                            <div class="col-lg-4 mb-4">
                                <div class="blog-item h-100 rounded overflow-hidden shadow-sm">
                                    <?php if ($blog['image']): ?>
                                        <div class="blog-img" style="height: 200px; overflow: hidden;">
                                            <img class="img-fluid w-100 h-100"
                                                src="uploads/blog/<?= htmlspecialchars($blog['image']) ?>"
                                                alt="<?= htmlspecialchars($blog['title']) ?>" style="object-fit: cover;"
                                                onerror="this.style.display='none'; this.parentNode.style.height='0';">
                                        </div>
                                    <?php else: ?>
                                        <div class="blog-img bg-light d-flex align-items-center justify-content-center"
                                            style="height: 200px;">
                                            <i class="fa fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div class="p-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <span
                                                class="badge badge-primary mr-2"><?= htmlspecialchars($blog['category']) ?></span>
                                            <small class="text-muted">
                                                <?php
                                                // Format date properly
                                                $date = new DateTime($blog['created_at']);
                                                echo $date->format('M j, Y');
                                                ?>
                                            </small>
                                        </div>

                                        <h5 class="mb-3">
                                            <a href="/post/<?= htmlspecialchars($blog['slug']) ?>"
                                                class="text-dark text-decoration-none">
                                                <?= htmlspecialchars($blog['title']) ?>
                                            </a>
                                        </h5>

                                        <p class="text-muted mb-3">
                                            <?php
                                            $excerpt = $blog['excerpt'] ?: $blog['content'];
                                            $cleanExcerpt = strip_tags($excerpt);
                                            echo htmlspecialchars(substr($cleanExcerpt, 0, 100)) . (strlen($cleanExcerpt) > 100 ? '...' : '');
                                            ?>
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="/post/<?= htmlspecialchars($blog['slug']) ?>"
                                                class="btn btn-outline-primary btn-sm">
                                                Read More <i class="fa fa-arrow-right ml-1"></i>
                                            </a>
                                            <small class="text-muted">
                                                <i class="fa fa-eye"></i> <?= number_format($blog['views']) ?> views
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <p class="text-muted">No blog posts available at the moment. Check back soon for fresh insights!
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4">
                    <a href="blog.php" class="btn btn-primary text-uppercase py-3 px-5">
                        View All Blog Posts
                    </a>
                </div>
            </div>
        </section>
        <!-- END: Insights & Latest Blogs Section -->

        <!-- Why Choose -->
        <section class="container pt-5" style="margin-top:-120px;">
            <div class="container py-5">
                <h2 class="display-4 text-uppercase text-center mb-5">Why choose us</h2>
                <div class="owl-carousel testimonial-carousel">
                    <div class="testimonial-item position-relative text-center rounded p-4">
                        <h5 class="text-uppercase">Global Clientele</h5>
                        <p class="text-secondary">Serving businesses in every city, state, and country with locally
                            adapted, globally proven strategies.</p>
                    </div>
                    <div class="testimonial-item position-relative text-center rounded p-4">
                        <h5 class="text-uppercase">Comprehensive Services</h5>
                        <p class="text-secondary">Digital marketing, content writing, web and app development—all under
                            one roof.</p>
                    </div>
                    <div class="testimonial-item position-relative text-center rounded p-4">
                        <h5 class="text-uppercase">Proven Results</h5>
                        <p class="text-secondary">Trusted by startups and enterprises for traffic growth, lead
                            generation, and rankings.</p>
                    </div>
                    <div class="testimonial-item position-relative text-center rounded p-4">
                        <h5 class="text-uppercase">Client-Centric Approach</h5>
                        <p class="text-secondary">Personalized solutions aligned to unique goals and market dynamics.
                        </p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-auto">
                <p>Ready to see results with Mumbai's top digital marketing & content writing agency? Partner with
                    Digitally Vocal and grow your brand online—locally and globally.</p>
                <a href="/contact-us">
                    <button class="btn btn-warning text-uppercase py-3 px-5 mb-5" type="button"
                        style="color:black;background-color:#FFAA17!important;">Get Started</button>
                </a>
            </div>
        </section>

        <!-- Map + Contact Form -->
        <section class="container-fluid pb-5 px-0">
            <div class="row mt-5 mx-0">
                <div class="col-12 px-0" style="height:500px;">
                    <div class="position-relative h-100">
                        <iframe class="position-relative w-100 h-100"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.9329951342024!2d73.0174732!3d19.1105952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c1d368a0a953%3A0x84d55cfceaea13ce!2sDigitally%20Vocal%20-%20Digital%20Marketing%20-%20Content%20Agency!5e0!3m2!1sen!2sin!4v1763471604982!5m2!1sen!2sin"
                            frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false"
                            tabindex="0" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            <div class="row mx-0 justify-content-center" style="margin-top:-200px;">
                <div class="col-lg-6 col-md-8 col-sm-10 px-0">
                    <div class="contact-form bg-white rounded p-5">
                        <div id="contactFormStatus" class="my-3"></div>
                        <!-- Alert container -->
                        <div class="alert-container"></div>

                        <!-- Contact Form -->
                        <form id="contactForm" method="POST" data-form-type="contact" novalidate>
                            <div class="form-row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control bg-light border-0 p-4" name="name"
                                        placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control bg-light border-0 p-4" name="email"
                                        placeholder="Your Email" required>
                                </div>
                            </div>
                            <input type="tel" class="form-control bg-light border-0 p-4" name="phone"
                                placeholder="Mobile Number" required>
                            <input type="text" class="form-control bg-light border-0 p-4 mt-3" name="subject"
                                placeholder="Subject" required>
                            <textarea class="form-control bg-light border-0 py-3 px-4 mt-3" rows="5" name="message"
                                placeholder="Message" required></textarea>

                            <div class="text-center mt-3">
                                <button class="btn btn-primary text-uppercase py-3 px-5" type="submit"
                                    id="sendMessageButton">Send Message</button>
                            </div>
                        </form>
                        <!-- End Contact Form -->
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>



    <!--<div id="cookie-popup" style="-->
    <!--    position: fixed;-->
    <!--    bottom: 0;-->
    <!--    left: 0;-->
    <!--    right: 0;-->
    <!--    background: #222;-->
    <!--    color: white;-->
    <!--    padding: 15px;-->
    <!--    text-align: center;-->
    <!--    display: none;-->
    <!--    z-index: 1000;-->
    <!--">-->
    <!--    <p style="margin: 0; padding: 5px 0;">-->
    <!--        This website uses cookies to collect your location and the pages you visit to improve our services.-->
    <!--        You can choose to accept or reject this tracking.-->
    <!--    </p>-->
    <!--    <button onclick="acceptCookies()" style="-->
    <!--        margin: 10px;-->
    <!--        padding: 10px 20px;-->
    <!--        background: #ff9800;-->
    <!--        color: white;-->
    <!--        border: none;-->
    <!--        cursor: pointer;-->
    <!--    ">Accept</button>-->
    <!--    <button onclick="rejectCookies()" style="-->
    <!--        margin: 10px;-->
    <!--        padding: 10px 20px;-->
    <!--        background: #000000; -->
    <!--        color: white;-->
    <!--        border: none;-->
    <!--        cursor: pointer;-->
    <!--    ">Reject</button>-->
    <!--</div>-->

    <!--<script>-->
    <!--    function setCookie(name, value, days) {-->
    <!--        const d = new Date();-->
    <!--        d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));-->
    <!--        document.cookie = name + "=" + value + ";expires=" + d.toUTCString() + ";path=/";-->
    <!--    }-->

    <!--    function sendConsentToServer(choice) {-->
    <!--        fetch("forms/save_consent.php", {-->
    <!--            method: "POST",-->
    <!--            headers: { "Content-Type": "application/x-www-form-urlencoded" },-->
    <!--            body: "consent=" + choice-->
    <!--        });-->
    <!--    }-->

    <!--    function acceptCookies() {-->
    <!--        setCookie("cookie_consent", "accepted", 365);-->
    <!--        sendConsentToServer("accepted");-->
    <!--        document.getElementById("cookie-popup").style.display = "none";-->
    <!--        trackUserVisit();-->
    <!--    }-->

    <!--    function rejectCookies() {-->
    <!--        setCookie("cookie_consent", "rejected", 365);-->
    <!--        sendConsentToServer("rejected");-->
    <!--        document.getElementById("cookie-popup").style.display = "none";-->
    <!--    }-->

    <!--    function getCookie(name) {-->
    <!--        const value = "; " + document.cookie;-->
    <!--        const parts = value.split("; " + name + "=");-->
    <!--        if (parts.length === 2) return parts.pop().split(";").shift();-->
    <!--    }-->

    <!--    function trackUserVisit() {-->
    <!--        const currentPage = window.location.pathname.split("/").pop();-->
    <!--        fetch("forms/visit.php?page=" + encodeURIComponent(currentPage))-->
    <!--            .then(response => console.log("Tracked visit:", currentPage))-->
    <!--            .catch(error => console.error("Visit log error:", error));-->
    <!--    }-->

    <!--    window.onload = function () {-->
    <!--        const consent = getCookie("cookie_consent");-->
    <!--        if (!consent) {-->
    <!--            document.getElementById("cookie-popup").style.display = "block";-->
    <!--        } else if (consent === "accepted") {-->
    <!--            trackUserVisit();-->
    <!--        }-->
    <!--    };-->
    <!--</script>-->

    <!-- JSON-LD Structured Data for Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Digitally Vocal",
        "url": "https://digitallyvocal.com",
        "logo": "https://digitallyvocal.com/assets/img/logo.png",
        "description": "Premier Digital Marketing and Content Writing Agency in Mumbai",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 203, Sector 1, Millenium Business Park, Mahape",
            "addressLocality": "Navi Mumbai",
            "addressRegion": "Maharashtra",
            "addressCountry": "IN"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+91-9594950200",
            "contactType": "Customer Service",
            "email": "digital@techtrueview.com",
            "areaServed": "IN",
            "availableLanguage": ["English", "Hindi"]
        },
        "sameAs": [
            "https://www.facebook.com/profile.php?id=61577944681194",
            "https://www.linkedin.com/showcase/digitally-vocal/",
            "https://www.instagram.com/digitallyvocal_official"
        ]
    }
    </script>

    <!-- JSON-LD Structured Data for WebSite -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Digitally Vocal",
        "url": "https://digitallyvocal.com",
        "description": "Digital Marketing & Content Writing Agency in Mumbai",
        "publisher": {
            "@type": "Organization",
            "name": "Digitally Vocal"
        },
        "potentialAction": {
            "@type": "SearchAction",
            "target": "https://digitallyvocal.com/blog?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>

    <!-- JSON-LD Structured Data for LocalBusiness -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Digitally Vocal",
        "image": "https://digitallyvocal.com/assets/img/logo.png",
        "@id": "https://digitallyvocal.com",
        "url": "https://digitallyvocal.com",
        "telephone": "+91-9594950200",
        "priceRange": "$$",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 203, Sector 1, Millenium Business Park, Mahape",
            "addressLocality": "Navi Mumbai",
            "addressRegion": "Maharashtra",
            "postalCode": "400710",
            "addressCountry": "IN"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 19.1136,
            "longitude": 73.0180
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday"
            ],
            "opens": "09:00",
            "closes": "18:00"
        },
        "sameAs": [
            "https://www.facebook.com/profile.php?id=61577944681194",
            "https://www.linkedin.com/showcase/digitally-vocal/",
            "https://www.instagram.com/digitallyvocal_official"
        ]
    }
    </script>

</body>

</html>