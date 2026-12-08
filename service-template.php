<?php

/**
 * Complete SEO-Optimized Service Template
 * Fixed version that renders ALL sections from the JSON configuration
 */

// Get service key from URL or parameter
$service_key = $_GET['service'] ?? 'seo'; // Default to SEO if no service specified

// Load service configuration
$services_config = json_decode(file_get_contents(__DIR__ . '/services_config.json'), true);

// Check if service exists
if (!isset($services_config['services'][$service_key])) {
    // Redirect to 404 or show error
    header("HTTP/1.0 404 Not Found");
    include('404.php');
    exit;
}

$service_data = $services_config['services'][$service_key];

// Set page meta data
$pageTitle = $service_data['meta']['title'];
$pageDescription = $service_data['meta']['description'];
$canonicalURL = $service_data['meta']['canonical'];
$ogImage = $service_data['meta']['og_image'];

// Ensure full HTML document structure for service pages
echo "<!DOCTYPE html>\n";
echo "<html lang=\"en\">\n";
include __DIR__ . '/includes/head.php';
?>

<body itemscope itemtype="https://schema.org/WebPage">
    <?php
    $activePage = '';
    include __DIR__ . '/includes/header.php';
    ?>

    <main id="main-content" role="main">
        <!-- Hero Section with Schema Markup -->
        <header
            class="page-header container-fluid bg-primary d-flex flex-column align-items-center justify-content-center"
            itemscope itemtype="https://schema.org/Service"><meta charset="utf-8">
            <h1 class="display-3 text-uppercase mb-3 text-center" itemprop="name"
                title="<?php echo htmlspecialchars($service_data['hero']['subtitle']); ?>">
                <?php echo htmlspecialchars($service_data['hero']['title']); ?>
            </h1>
            <meta itemprop="description"
                content="<?php echo htmlspecialchars($service_data['hero']['description']); ?>">
            <meta itemprop="provider" content="Digitally Vocal">
            <meta itemprop="serviceType" content="Digital Marketing">
        </header>

        <!-- Intro + Contact Form Section -->
        <section class="container-fluid" itemscope itemtype="https://schema.org/AboutPage">
            <div class="container pt-5">
                <div class="row align-items-stretch d-flex">
                    <!-- Left: Service Description -->
                    <article class="col-lg-6 order-lg-1 order-1 d-flex flex-column justify-content-center"
                        itemprop="mainContentOfPage">
                        <h2 class="text-uppercase mb-4" style="font-size: 35px;" itemprop="headline">
                            <?php echo htmlspecialchars($service_data['hero']['subtitle']); ?>
                        </h2>
                        <h3 class="text-uppercase text-primary mb-3" itemprop="alternativeHeadline">
                            <?php echo htmlspecialchars($service_data['hero']['description']); ?>
                        </h3>
                        <div class="mb-4" itemprop="articleBody">
                            <?php echo $service_data['hero']['content']; ?>
                        </div>
                        <a href="<?php echo htmlspecialchars($service_data['hero']['cta_link']); ?>"
                            class="btn btn-primary text-uppercase py-3 px-5 align-self-start" itemprop="potentialAction"
                            itemscope itemtype="https://schema.org/ViewAction"
                            aria-label="<?php echo htmlspecialchars($service_data['hero']['cta_text']) . ' - Contact us for ' . htmlspecialchars($service_data['hero']['title']); ?>">
                            <?php echo htmlspecialchars($service_data['hero']['cta_text']); ?>
                        </a>
                    </article>


                    <!-- Right: Contact Form -->
                    <aside class="col-lg-6 order-lg-2 order-2 d-flex flex-column justify-content-center"
                        role="complementary" aria-label="Contact Form">
                        <?php 
                        $form_id = 'contactForm1'; 
                        $success_div_id = 'successMessage1'; 
                        include __DIR__ . '/includes/contact-form.php'; 
                        ?>
                    </aside>
                </div>
            </div>
        </section>

        <?php
        // Render dynamic sections with proper semantic structure
        if (isset($service_data['sections'])) {
            foreach ($service_data['sections'] as $index => $section) {
                switch ($section['type']) {
                    case 'content_with_image':
                        renderContentWithImageSection($section, $index);
                        break;
                    case 'benefits_grid':
                        renderBenefitsGridSection($section);
                        break;
                    case 'approach_grid':
                        renderApproachGridSection($section);
                        break;
                    case 'reports_grid':
                        renderReportsGridSection($section);
                        break;
                    default:
                        break;
                }
            }
        }

        // Render specialized SEO sections
        if (isset($service_data['onpage_seo'])) {
            renderOnPageSEOSection($service_data['onpage_seo']);
        }

        // renderMonthlySEOReports();

        if (isset($service_data['offpage_seo'])) {
            renderOffPageSEOSection($service_data['offpage_seo']);
        }

        if (isset($service_data['local_seo'])) {
            renderLocalSEOSection($service_data['local_seo']);
        }
        ?>

        <!-- FAQ Section with Schema Markup -->
        <section class="faq-section container-fluid" itemscope itemtype="https://schema.org/FAQPage">
            <div class="container pt-5">
                <div class="row mb-5">
                    <div class="col-12 text-center">
                        <h2 class="faq-title text-uppercase">Frequently Asked Questions</h2>
                    </div>
                </div>
                <div class="row justify-content-center align-items-start">
                    <div class="col-lg-6 mb-5">
                        <div class="faq-wrapper">
                            <div class="faq-list">
                                <div class="accordion" id="faqAccordion">
                                    <?php foreach ($service_data['faqs'] as $faq_index => $faq): ?>
                                        <div class="accordion-item mb-3" itemscope itemprop="mainEntity"
                                            itemtype="https://schema.org/Question">
                                            <h3 class="accordion-header" id="heading<?php echo $faq_index; ?>">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-toggle="collapse" data-target="#collapse<?php echo $faq_index; ?>"
                                                    aria-expanded="false" aria-controls="collapse<?php echo $faq_index; ?>"
                                                    itemprop="name">
                                                    <span><?php echo htmlspecialchars($faq['question']); ?></span>
                                                    <span class="ms-auto ps-3" aria-hidden="true"><i
                                                            class="fas fa-chevron-down"></i></span>
                                                </button>
                                            </h3>
                                            <div id="collapse<?php echo $faq_index; ?>" class="accordion-collapse collapse"
                                                aria-labelledby="heading<?php echo $faq_index; ?>"
                                                data-bs-parent="#faqAccordion" itemscope itemprop="acceptedAnswer"
                                                itemtype="https://schema.org/Answer">
                                                <div class="accordion-body" itemprop="text">
                                                    <?php echo $faq['answer']; // Allow HTML in FAQ answers 
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Right: Contact form -->
                    <aside class="col-lg-6 order-lg-2 order-2 d-flex flex-column justify-content-center"
                        role="complementary" aria-label="Contact Form Secondary">
                        <?php 
                        $form_id = 'contactForm2'; 
                        $success_div_id = 'successMessage2'; 
                        include __DIR__ . '/includes/contact-form.php'; 
                        ?>
                    </aside>
                </div>
            </div>
        </section>
        <!-- Contact Us Button -->
        <section class="container text-center pt-3 pb-5">
            <a href="/contact-us">
                <button class="btn btn-warning text-uppercase py-3 px-5"
                    style="color:black; background-color:#FFAA17 !important;">
                    Contact Us
                </button>
            </a>
        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <?php
    // Close HTML document
    echo "</body>\n</html>\n";
    ?>

    <!-- JSON-LD Schema for Service -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "<?php echo addslashes($service_data['hero']['title']); ?>",
            "description": "<?php echo addslashes($service_data['hero']['description']); ?>",
            "provider": {
                "@type": "Organization",
                "name": "Digitally Vocal",
                "url": "https://digitallyvocal.com",
                "logo": "https://digitallyvocal.com/assets/img/logo.png",
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Mumbai",
                    "addressCountry": "IN"
                }
            },
            "serviceType": "Digital Marketing",
            "areaServed": "Mumbai",
            "offers": {
                "@type": "Offer",
                "description": "<?php echo addslashes($service_data['hero']['content']); ?>"
            }
        }
    </script>

    <!-- JSON-LD Schema for FAQPage -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                <?php foreach ($service_data['faqs'] as $index => $faq): ?> {
                        "@type": "Question",
                        "name": "<?php echo addslashes($faq['question']); ?>",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "<?php echo addslashes(strip_tags($faq['answer'])); ?>"
                        }
                    }
                    <?php echo ($index < count($service_data['faqs']) - 1) ? ',' : ''; ?>
                <?php endforeach; ?>
            ]
        }
    </script>

    <script>
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formId = this.id;
        const successDivId = this.querySelector('.alert-success').id;
        const btn = this.querySelector('button[type="submit"]');
        const formData = new FormData(this);

        if (btn) btn.disabled = true;
        if (successDivId) document.getElementById(successDivId).style.display = 'none';

        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            if (btn) btn.disabled = false;
            if (successDivId) {
                document.getElementById(successDivId).style.display = 'block';
                setTimeout(() => {
                    document.getElementById(successDivId).style.display = 'none';
                }, 5000);
            }
            this.reset();
        })
        .catch(err => {
            if (btn) btn.disabled = false;
            alert('Error sending form! Please try again.');
            console.error('Error:', err);
        });
    });
});
</script>
</body>

</html>

<?php

function renderContentWithImageSection($section, $index)
{
    // Determine column order
    $image_order = ($index % 2 === 0) ? 'order-lg-2 order-2' : 'order-lg-1 order-2';
    $text_order  = ($index % 2 === 0) ? 'order-lg-1 order-1' : 'order-lg-2 order-1';

    // Content logic
    $content_short = $section['content_short'] ?? ($section['content'] ?? '');
    $content_full  = $section['content_full'] ?? '';
    $has_read_more = !empty($content_full);

    // Image defaults
    $image_src = $section['image'] ?? '/assets/img/default-image.jpg';
    $image_alt = $section['image_alt'] ?? 'Image';
    $title     = $section['title'] ?? '';
?>
<section class="container-fluid" itemscope itemtype="https://schema.org/Article">
    <div class="container pt-5">
        <div class="row align-items-center">

            <!-- Text Content -->
            <article class="col-lg-6 <?php echo $text_order; ?>" itemprop="articleBody">
                <?php if (!empty($title)): ?>
                    <h2 class="text-uppercase mb-4" style="font-size: 35px;" itemprop="headline">
                        <?php echo htmlspecialchars($title); ?>
                    </h2>
                <?php endif; ?>

                <?php if (!empty($content_short)): ?>
                    <div class="mb-4" itemprop="text" style="font-size: 1.1rem; line-height: 1.7;">
                        <?php echo $content_short; ?>
                        <?php if ($has_read_more): ?>
                            <span class="more-content d-none"><?php echo $content_full; ?></span>
                            <button class="btn btn-sm mt-3 read-more-btn btn-primary">Read More</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </article>

            <!-- Image -->
            <figure class="col-lg-6 <?php echo $image_order; ?>" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                <img src="<?php echo htmlspecialchars($image_src); ?>"
                     alt="<?php echo htmlspecialchars($image_alt); ?>"
                     class="img-fluid rounded" loading="lazy"
                     itemprop="contentUrl" width="600" height="400">
                <meta itemprop="caption" content="<?php echo htmlspecialchars($image_alt); ?>">
            </figure>

        </div>
    </div>
</section>

<?php
// Add Read More JS once (avoid duplicating if multiple sections)
static $read_more_script_included = false;
if (!$read_more_script_included):
    $read_more_script_included = true;
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".read-more-btn").forEach(function(btn) {
        btn.addEventListener("click", function() {
            const moreContent = this.previousElementSibling;
            moreContent.classList.toggle("d-none");
            this.textContent = moreContent.classList.contains("d-none") ? "Read More" : "Read Less";
        });
    });
});
</script>
<?php
endif;
}

function renderBenefitsGridSection($section)
{
?>
    <section class="container" itemscope itemtype="https://schema.org/ItemList">
        <div class="container pt-5 pb-3">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="text-uppercase fw-bold" itemprop="name">
                        <?php echo htmlspecialchars($section['title']); ?>
                    </h2>
                </div>
            </div>

            <div class="row justify-content-center text-center">
                <?php foreach ($section['items'] as $index => $item): ?>
                    <div class="col-lg-4 col-md-6 mb-4 d-flex justify-content-center">
                        <div class="service-item rounded p-4 mb-4 text-center d-flex flex-column justify-content-center align-items-center"
                            style="min-height: 300px;" itemscope itemtype="https://schema.org/Service"
                            itemprop="itemListElement">

                            <i class="<?php echo htmlspecialchars($item['icon']); ?> mb-3" aria-hidden="true"
                                role="presentation" style="font-size: 2rem;"></i>
                            <h3 class="text-uppercase mb-3" style="font-size:1.25rem;" itemprop="name">
                                <?php echo htmlspecialchars($item['title']); ?>
                            </h3>
                            <p class="m-0" itemprop="description">
                                <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                            </p>
                            <meta itemprop="position" content="<?php echo $index + 1; ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php
}

function renderApproachGridSection($section)
{
?>
    <section class="container" itemscope itemtype="https://schema.org/HowTo">
        <div class="container pb-3">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="text-uppercase" style="font-weight: 700;" itemprop="name">
                        <?php echo htmlspecialchars($section['title']); ?>
                    </h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <?php foreach ($section['items'] as $index => $item): ?>
                    <div class="col-12 col-md-6 col-lg-3 mb-4 d-flex justify-content-center">
                        <div class="service-item rounded p-4 text-center h-100">
                            <?php if (isset($item['icon'])): ?>
                                <i class="<?php echo htmlspecialchars($item['icon']); ?> mb-3" aria-hidden="true"
                                    role="presentation"></i>
                            <?php endif; ?>
                            <h3 class="text-uppercase mb-3" style="font-size:1.1rem;" itemprop="name">
                                <?php echo htmlspecialchars($item['title']); ?>
                            </h3>
                            <p class="m-0" itemprop="text">
                                <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                            </p>
                            <meta itemprop="position" content="<?php echo $index + 1; ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php
}

function renderReportsGridSection($section)
{
?>
    <section class="container" itemscope itemtype="https://schema.org/Service">
        <div class="container pt-5 pb-3">
            <div class="row justify-content-center mb-5 text-center">
                <div class="col-lg-10" style="max-width: 1100px;">
                    <h2 class="text-uppercase fw-bold" itemprop="name">
                        <?php echo htmlspecialchars($section['title']); ?>
                    </h2>
                    <?php if (isset($section['subtitle'])): ?>
                        <h3 class="text-uppercase text-primary mb-3 fw-semibold" itemprop="alternateName">
                            <?php echo htmlspecialchars($section['subtitle']); ?>
                        </h3>
                    <?php endif; ?>
                    <?php if (isset($section['description'])): ?>
                        <p class="text-muted fw-medium" itemprop="description">
                            <?php echo htmlspecialchars($section['description']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row justify-content-center text-center">
                <?php foreach ($section['items'] as $index => $item): ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4 d-flex justify-content-center">
                        <div class="service-item rounded p-4 text-center h-100 w-100">
                            <i class="<?php echo htmlspecialchars($item['icon']); ?> mb-3"
                                style="font-size: 2.5rem; color: #0d6efd;" aria-hidden="true" role="presentation"></i>
                            <h4 class="text-uppercase mb-3 fw-semibold" itemprop="name">
                                <?php echo htmlspecialchars($item['title']); ?>
                            </h4>
                            <p class="m-0 text-muted" itemprop="description">
                                <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php
}
function renderOnPageSEOSection($onpage_data)
{
?>
    <section class="container-fluid" itemscope itemtype="https://schema.org/Service">
        <div class="container pt-5">
            <div class="row justify-content-center mb-5 text-center">
                <div class="col-lg-10">
                    <h2 class="text-uppercase fw-bold" itemprop="name">
                        <?php echo htmlspecialchars($onpage_data['title']); ?>
                    </h2>
                    <h3 class="text-uppercase text-primary mb-3 fw-semibold" itemprop="alternateName">
                        <?php echo htmlspecialchars($onpage_data['subtitle']); ?>
                    </h3>
                    <p class="text-muted fw-medium mb-0" style="max-width: 800px; margin: 0 auto;" itemprop="description">
                        <?php echo htmlspecialchars($onpage_data['description']); ?>
                    </p>
                </div>
            </div>

            <div class="row justify-content-center text-center">
                <?php foreach ($onpage_data['services'] as $index => $service): ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="service-item rounded p-4 w-100 text-center h-100 shadow-sm">
                            <div class="mb-3">
                                <i class="<?php echo htmlspecialchars($service['icon']); ?>"
                                    style="color: #0d6efd; font-size: 2.5rem;" aria-hidden="true" role="presentation"></i>
                            </div>
                            <h4 class="text-uppercase mb-3 fw-semibold" itemprop="name" style="font-size: 1.1rem;">
                                <?php echo htmlspecialchars($service['title']); ?>
                            </h4>
                            <p class="text-muted mb-0" itemprop="description" style="line-height: 1.6;">
                                <?php echo nl2br(htmlspecialchars($service['description'])); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php
}

function renderMonthlySEOReports()
{
?>
    <section class="container" itemscope itemtype="https://schema.org/Service">
        <div class="container pt-5 pb-3">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="text-uppercase" style="font-weight: 700;" itemprop="name">Monthly SEO Reports</h2>
                    <p style="color: #686A6F !important;" itemprop="description">
                        A thorough month-long audit creates a strategic plan to improve SEO performance.
                        This plan is broken into clear tasks assigned to the SEO executive, writers and the
                        marketing team to ensure smooth and effective content creation.
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 mb-4" itemprop="hasOfferCatalog" itemscope
                    itemtype="https://schema.org/OfferCatalog">
                    <div class="service-item rounded p-4 mb-4 text-center h-100">
                        <i class="fas fa-link fa-3x mb-3" aria-hidden="true" role="presentation"></i>
                        <h4 class="text-uppercase mb-3" itemprop="name">Link Building Analysis</h4>
                        <p class="m-0" itemprop="description">
                            Continuously monitor and develop strategies for your backlinks and those of your competitors,
                            emphasizing both quality and quantity.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-4" itemprop="hasOfferCatalog" itemscope
                    itemtype="https://schema.org/OfferCatalog">
                    <div class="service-item rounded p-4 mb-4 text-center h-100">
                        <i class="fas fa-users fa-3x mb-3" aria-hidden="true" role="presentation"></i>
                        <h4 class="text-uppercase mb-3" itemprop="name">Competitor Analysis</h4>
                        <p class="m-0" itemprop="description">
                            Gain valuable insights into successful industry tactics through a thorough SEO competitor
                            analysis.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-4" itemprop="hasOfferCatalog" itemscope
                    itemtype="https://schema.org/OfferCatalog">
                    <div class="service-item rounded p-4 mb-4 text-center h-100">
                        <i class="fas fa-key fa-3x mb-3" aria-hidden="true" role="presentation"></i>
                        <h4 class="text-uppercase mb-3" itemprop="name">Keyword Analysis</h4>
                        <p class="m-0" itemprop="description">
                            Discover high-value keywords that attract relevant and targeted traffic to your website.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
}

function renderOffPageSEOSection($offpage_data)
{
?>
    <section class="container-fluid" itemscope itemtype="https://schema.org/Service">
        <div class="container pt-5">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 text-center">
                    <h2 class="text-uppercase" style="font-weight: 700;" itemprop="name">
                        <?php echo htmlspecialchars($offpage_data['title']); ?>
                    </h2>
                    <p style="color: #686A6F !important; font-weight: 500;" itemprop="description">
                        <?php echo htmlspecialchars($offpage_data['description']); ?>
                    </p>
                </div>
            </div>
            <div class="row">
                <?php foreach ($offpage_data['initiatives'] as $index => $initiative): ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4" itemprop="hasOfferCatalog" itemscope
                        itemtype="https://schema.org/OfferCatalog">
                        <div class="service-item rounded p-4 mb-4 text-center h-100">
                            <i class="<?php echo htmlspecialchars($initiative['icon']); ?> mb-3" aria-hidden="true"
                                role="presentation"></i>
                            <h4 class="text-uppercase mb-3" itemprop="name">
                                <?php echo htmlspecialchars($initiative['title']); ?>
                            </h4>
                            <p class="m-0" itemprop="description">
                                <?php echo nl2br(htmlspecialchars($initiative['description'])); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php
}

function renderLocalSEOSection($local_data)
{
?>
    <!-- Local SEO Hero Section -->
    <section class="container-fluid" itemscope itemtype="https://schema.org/LocalBusiness">
        <div class="container pt-5 pb-5">
            <div class="row align-items-center">
                <article class="col-lg-6" itemprop="description">
                    <h2 class="text-uppercase mb-4" style="font-size: 40px;" itemprop="name">
                        <?php echo htmlspecialchars($local_data['title']); ?>
                    </h2>
                    <h3 class="text-uppercase text-primary mb-3" itemprop="alternateName">
                        <?php echo htmlspecialchars($local_data['subtitle']); ?>
                    </h3>
                    <div class="mb-4">
                        <?php echo nl2br(htmlspecialchars($local_data['description'])); ?>
                    </div>
                </article>
                <figure class="col-lg-6" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                    <img src="<?php echo htmlspecialchars($local_data['image']); ?>"
                        alt="<?php echo htmlspecialchars($local_data['image_alt']); ?>" class="img-fluid rounded"
                        loading="lazy" itemprop="contentUrl" width="600" height="400">
                    <meta itemprop="caption" content="<?php echo htmlspecialchars($local_data['image_alt']); ?>">
                </figure>
            </div>
        </div>
    </section>

    <!-- Ranking Factors Section -->
    <section class="container" itemscope itemtype="https://schema.org/ItemList">
        <div class="container pt-5">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 text-center">
                    <h2 class="text-uppercase" style="font-weight: 700;" itemprop="name">
                        <?php echo htmlspecialchars($local_data['ranking_factors']['title']); ?>
                    </h2>
                    <p style="color: #686A6F !important;" itemprop="description">
                        <?php echo htmlspecialchars($local_data['ranking_factors']['description']); ?>
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <?php foreach ($local_data['ranking_factors']['factors'] as $index => $factor): ?>
                    <div class="col-12 col-md-6 col-lg-3 mb-4" itemprop="itemListElement" itemscope
                        itemtype="https://schema.org/ListItem">
                        <div class="service-item rounded p-4 mb-4 text-center h-100">
                            <?php if (isset($factor['icon'])): ?>
                                <i class="<?php echo htmlspecialchars($factor['icon']); ?> fa-3x mb-3 text-primary"
                                    aria-hidden="true"></i>
                            <?php endif; ?>
                            <h5 class="text-uppercase mb-3" itemprop="name">
                                <?php echo htmlspecialchars($factor['title']); ?>
                            </h5>
                            <p class="m-0" itemprop="description">
                                <?php echo nl2br(htmlspecialchars($factor['description'])); ?>
                            </p>
                            <meta itemprop="position" content="<?php echo $index + 1; ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Optimization Strategies -->
    <section class="container-fluid" itemscope itemtype="https://schema.org/HowTo">
        <div class="container pt-5">
            <div class="row align-items-center">
                <article class="col-lg-6" itemprop="description">
                    <h2 class="text-uppercase mb-4" style="font-size: 35px;" itemprop="name">
                        <?php echo htmlspecialchars($local_data['optimization_strategies']['title']); ?>
                    </h2>
                    <p class="mb-4">
                        <?php echo htmlspecialchars($local_data['optimization_strategies']['description']); ?>
                    </p>
                    <div class="strategies-list">
                        <?php foreach ($local_data['optimization_strategies']['strategies'] as $index => $strategy): ?>
                            <div class="mb-3" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                                <h5 class="text-primary mb-2" itemprop="name">
                                    <?php echo htmlspecialchars($strategy['title']); ?>
                                </h5>
                                <p class="mb-0" itemprop="text">
                                    <?php echo htmlspecialchars($strategy['description']); ?>
                                </p>
                                <meta itemprop="position" content="<?php echo $index + 1; ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>
                <figure class="col-lg-6" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                    <img src="<?php echo htmlspecialchars($local_data['optimization_strategies']['image']); ?>"
                        alt="<?php echo htmlspecialchars($local_data['optimization_strategies']['image_alt']); ?>"
                        class="img-fluid rounded" loading="lazy" itemprop="contentUrl" width="600" height="400">
                    <meta itemprop="caption"
                        content="<?php echo htmlspecialchars($local_data['optimization_strategies']['image_alt']); ?>">
                </figure>
            </div>
        </div>
    </section>

    <!-- Potential Section -->
    <?php if (isset($local_data['potential_section'])): ?>
        <section class="container" itemscope itemtype="https://schema.org/Article">
            <div class="container pt-5">
                <div class="row align-items-center">
                    <figure class="col-lg-6 order-lg-1 order-2" itemprop="image" itemscope
                        itemtype="https://schema.org/ImageObject">
                        <img src="<?php echo htmlspecialchars($local_data['potential_section']['image']); ?>"
                            alt="<?php echo htmlspecialchars($local_data['potential_section']['image_alt']); ?>"
                            class="img-fluid rounded" loading="lazy" itemprop="contentUrl" width="600" height="400">
                        <meta itemprop="caption"
                            content="<?php echo htmlspecialchars($local_data['potential_section']['image_alt']); ?>">
                    </figure>
                    <article class="col-lg-6 order-lg-2 order-1" itemprop="articleBody">
                        <h2 class="text-uppercase mb-4" style="font-size: 35px;" itemprop="headline">
                            <?php echo htmlspecialchars($local_data['potential_section']['title']); ?>
                        </h2>
                        <div class="mb-4" itemprop="text">
                            <?php echo nl2br(htmlspecialchars($local_data['potential_section']['content'])); ?>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Why Need Local SEO -->
    <?php if (isset($local_data['why_need'])): ?>
        <section class="container">
            <div class="container pt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 class="text-uppercase mb-4" style="font-weight: 700;">
                            <?php echo htmlspecialchars($local_data['why_need']['title']); ?>
                        </h2>
                        <p>
                            <?php echo htmlspecialchars($local_data['why_need']['content']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Google Business Profile -->
    <?php if (isset($local_data['google_business_profile'])): ?>
        <section class="container-fluid">
            <div class="container pt-5">
                <div class="row align-items-center">
                    <article class="col-lg-6">
                        <h2 class="text-uppercase mb-4" style="font-size: 35px;">
                            <?php echo htmlspecialchars($local_data['google_business_profile']['title']); ?>
                        </h2>
                        <p class="mb-4">
                            <?php echo htmlspecialchars($local_data['google_business_profile']['content']); ?>
                        </p>
                    </article>
                    <figure class="col-lg-6">
                        <img src="<?php echo htmlspecialchars($local_data['google_business_profile']['image']); ?>"
                            alt="<?php echo htmlspecialchars($local_data['google_business_profile']['image_alt']); ?>"
                            class="img-fluid rounded" loading="lazy" width="600" height="400">
                    </figure>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Lead Generation Section -->
    <?php if (isset($local_data['lead_generation'])): ?>
        <section class="container">
            <div class="container pt-5">
                <div class="row align-items-center">
                    <figure class="col-lg-6 order-lg-1 order-2">
                        <img src="<?php echo htmlspecialchars($local_data['lead_generation']['image']); ?>"
                            alt="<?php echo htmlspecialchars($local_data['lead_generation']['image_alt']); ?>"
                            class="img-fluid rounded" loading="lazy" width="600" height="400">
                    </figure>
                    <article class="col-lg-6 order-lg-2 order-1">
                        <h2 class="text-uppercase mb-4" style="font-size: 35px;">
                            <?php echo htmlspecialchars($local_data['lead_generation']['title']); ?>
                        </h2>
                        <div class="mb-4">
                            <?php echo nl2br(htmlspecialchars($local_data['lead_generation']['content'])); ?>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Lead Tips Section -->
    <?php if (isset($local_data['lead_tips'])): ?>
        <section class="container-fluid">
            <div class="container pt-5">
                <div class="row align-items-center">

                    <!-- Text Section -->
                    <article class="col-lg-6">
                        <h2 class="text-uppercase mb-4" style="font-size: 35px;">
                            <?php echo htmlspecialchars($local_data['lead_tips']['title']); ?>
                        </h2>

                        <p class="mb-4">
                            <?php echo htmlspecialchars($local_data['lead_tips']['description']); ?>
                        </p>

                        <?php if (!empty($local_data['lead_tips']['tips'])): ?>
                            <ul class="list-unstyled">
                                <?php foreach ($local_data['lead_tips']['tips'] as $tip):
                                    // Split tip into heading and description at first colon
                                    $parts = explode(":", $tip, 2);
                                    $heading = htmlspecialchars($parts[0]);
                                    $text = isset($parts[1]) ? htmlspecialchars(trim($parts[1])) : '';
                                ?>
                                    <ul>
                                        <li class="mb-2">
                                            <strong><?php echo $heading; ?>:</strong> <?php echo $text; ?>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </article>

                    <!-- Image Section -->
                    <figure class="col-lg-6">
                        <img src="<?php echo htmlspecialchars($local_data['lead_tips']['image']); ?>"
                            alt="<?php echo htmlspecialchars($local_data['lead_tips']['image_alt']); ?>"
                            class="img-fluid rounded" loading="lazy" width="600" height="400">
                    </figure>

                </div>
            </div>
        </section>
    <?php endif; ?>


    <!-- Local SEO Services -->
    <?php if (isset($local_data['services'])): ?>
        <section class="container">
            <div class="container pt-5 pb-3">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 text-center">
                        <h2 class="text-uppercase" style="font-weight: 700;">
                            <?php echo htmlspecialchars($local_data['services']['title']); ?>
                        </h2>
                        <p style="color: #686A6F !important;">
                            <?php echo htmlspecialchars($local_data['services']['description']); ?>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <?php foreach ($local_data['services']['service_list'] as $service): ?>
                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="service-item rounded p-4 mb-4 text-center h-100">
                                <i class="<?php echo htmlspecialchars($service['icon']); ?> mb-3" aria-hidden="true"></i>
                                <h4 class="text-uppercase mb-3">
                                    <?php echo htmlspecialchars($service['title']); ?>
                                </h4>
                                <p class="m-0">
                                    <?php echo nl2br(htmlspecialchars($service['description'])); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php


}
?>