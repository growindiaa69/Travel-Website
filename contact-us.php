<!DOCTYPE html>
<html lang="en">
<?php
$pageTitle = "Contact Digitally Vocal | Digital Marketing & Content Writing Agency in Mumbai";
$pageDescription = "Contact Digitally Vocal, a digital marketing & content writing agency in Mumbai. Let's craft strategies and content that drive measurable conversions.";
$pageKeywords = "contact digital marketing agency, hire content writers Mumbai, digital marketing consultation";
$canonicalURL = "https://digitallyvocal.com/contact-us";
$ogImage = "https://digitallyvocal.com/assets/img/logo.png";
$ogType = "website";

include __DIR__ . '/includes/head.php';
?>

<body>
  <?php
  $activePage = 'contact';
  include __DIR__ . '/includes/header.php';
  ?>

  <!-- Main -->
  <main>
    <div class="page-header container-fluid bg-primary d-flex flex-column align-items-center justify-content-center">
      <h1 class="display-3 text-uppercase mb-3">Contact Us</h1>
      <p class="text-white mb-0">Let's build digital strategies and content that convert.</p>
    </div>

    <!-- Contact Section -->
    <section class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="row">
            <!-- Form -->
            <div class="col-lg-7 mb-4 mb-lg-0">
              <div class="bg-white rounded p-5">
                <!-- Alert container -->
                <div class="alert-container"></div>
                
                <form id="contactForm" method="POST" data-form-type="contact" novalidate>
                  <div class="form-row">
                    <div class="col-md-6 mb-3">
                      <label for="name" class="sr-only">Your Name</label>
                      <input id="name" type="text" class="form-control bg-light border-0 p-4" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="email" class="sr-only">Email</label>
                      <input id="email" type="email" class="form-control bg-light border-0 p-4" name="email" placeholder="Your Email" required>
                    </div>
                  </div>
                  <label for="phone" class="sr-only">Mobile</label>
                  <input id="phone" type="tel" class="form-control bg-light border-0 p-4" name="phone" placeholder="Mobile Number" required>
                  <label for="subject" class="sr-only">Subject</label>
                  <input id="subject" type="text" class="form-control bg-light border-0 p-4 mt-3" name="subject" placeholder="Subject" required>
                  <label for="message" class="sr-only">Message</label>
                  <textarea id="message" class="form-control bg-light border-0 py-3 px-4 mt-3" rows="5" name="message" placeholder="Message" required></textarea>

                  <div class="text-center mt-3">
                    <button class="btn btn-primary text-uppercase py-3 px-5" type="submit">Send Message</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5">
              <div class="bg-warning text-dark rounded p-5 h-100">
                <h2 class="h4 mb-4">Get in Touch</h2>
                
                <!-- Mumbai Office -->
                <div class="mb-3">
                  <p class="mb-1"><strong><i class="fas fa-map-marker-alt me-2 pr-1"></i>Mumbai:</strong></p>
                  <p class="mb-2">Office 203, Sector 1, Millenium Business Park, Mahape, Navi Mumbai, Maharashtra 400710</p>
                  <a href="https://maps.app.goo.gl/F5f89XZYhNEhjjVVA"
                     target="_blank" 
                     class="btn btn-sm btn-dark">
                    <i class="fas fa-directions me-1 pr-1"></i>Get Directions
                  </a>
                </div>

                <hr class="my-3">

                <!-- Chennai Office -->
                <div class="mb-3">
                  <p class="mb-1"><strong><i class="fas fa-map-marker-alt me-2 pr-1"></i>Chennai:</strong></p>
                  <p class="mb-2">47/8, Second Floor, APR Complex, Venkatesan Street, Chengalpattu, Tamil Nadu, 600045</p>
                  <!-- <a href="https://www.google.com/maps/search/?api=1&query=47/8+Second+Floor+APR+Complex+Venkatesan+Street+Chengalpattu+Tamil+Nadu+600045" 
                     target="_blank" 
                     class="btn btn-sm btn-dark">
                    <i class="fas fa-directions me-1"></i>Get Directions
                  </a> -->
                </div>

                <hr class="my-3">

                <!-- Greater Noida Office -->
                <div class="mb-3">
                  <p class="mb-1"><strong><i class="fas fa-map-marker-alt me-2 pr-1"></i>Greater Noida:</strong></p>
                  <p class="mb-2">Office 7 & 8, PLOT NO LS-01, 4th Floor, F Block, KB Complex, Alpha 2, 201308</p>
                  <!-- <a href="https://www.google.com/maps/search/?api=1&query=Office+7+8+PLOT+NO+LS-01+4th+Floor+F+Block+KB+Complex+Alpha+2+Greater+Noida+201308" 
                     target="_blank" 
                     class="btn btn-sm btn-dark">
                    <i class="fas fa-directions me-1"></i>Get Directions
                  </a> -->
                </div>

                <hr class="my-3">

                <!-- Contact Details -->
                <div>
                  <p class="mb-2">
                    <strong><i class="fas fa-envelope me-2"></i>Email:</strong> 
                    <a href="mailto:digital@techtrueview.com" class="text-dark text-decoration-none">digital@techtrueview.com</a>
                  </p>
                  <p class="mb-0">
                    <strong><i class="fas fa-phone-alt me-2"></i>Phone:</strong> 
                    <a href="tel:+919594950200" class="text-dark text-decoration-none">+91 9594950200</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--<img src="./assets/img/contact-banner.jpg" alt="Digitally Vocal contact banner" loading="lazy" width="1" height="1" style="position:absolute;left:-9999px;top:-9999px;">-->
  </main>

  <!-- Footer -->
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
