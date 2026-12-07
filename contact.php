<?php
/**
 * contact.php — Contact Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 2.0 — AJAX form submission via mail-handler.php
 */

$pageTitle       = 'Contact Us';
$pageDescription = 'Get in touch with Psalm 873 Charities Inc. — Reach our team for programme inquiries, partnership opportunities, volunteer applications, or general support.';
$root            = '';

include 'includes/header.php';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Get in Touch</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Contact</li>
                </ul>
            </div>
        </section><!-- /.page-header -->


        <!-- ████████████████████████████████████████████████████████
             CONTACT INFO + FORM
        █████████████████████████████████████████████████████████████ -->
        <section class="contact-page section-space" aria-label="Contact information and form">
            <div class="container">
                <div class="row gutter-y-50">
                    
                    <!-- LEFT: Info & Quick Links -->
                    <div class="col-lg-4 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Reach Out</h6>
                            <h3 class="sec-title__title">We would love to hear from you</h3>
                        </div>
                        <p class="about-four__text">
                            Whether you have a question about our programmes, want to volunteer, or are looking to partner with us, our team is ready to help. We typically respond within 24 to 48 hours.
                        </p>

                        <!-- Address -->
                        <div class="contact-information" style="margin-top: 30px;">
                            <div class="contact-information__phone">
                                <div class="contact-information__phone__icon">
                                    <span class="icon-location"></span>
                                </div>
                                <div class="contact-information__phone__text">
                                    <span>Visit Us</span>
                                    <h5><a href="https://maps.google.com/?q=26790+E+Arbor+Dr+Aurora+CO+80016" target="_blank" rel="noopener">26790 E Arbor Dr, Aurora CO 80016</a></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="contact-information" style="margin-top: 20px;">
                            <div class="contact-information__phone">
                                <div class="contact-information__phone__icon">
                                    <span class="icon-phone"></span>
                                </div>
                                <div class="contact-information__phone__text">
                                    <span>Call Us</span>
                                    <h5><a href="tel:+17209847561">+1 720 984 7561</a></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-information" style="margin-top: 20px;">
                            <div class="contact-information__phone">
                                <div class="contact-information__phone__icon">
                                    <span class="icon-envelope"></span>
                                </div>
                                <div class="contact-information__phone__text">
                                    <span>Email Us</span>
                                    <h5><a href="mailto:info@psalm873charitiesinc.org">info@psalm873charitiesinc.org</a></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Social Quick Links -->
                        <div style="margin-top: 35px;">
                            <h4 class="sec-title__title" style="font-size: 20px; margin-bottom: 15px;">Follow Our Work</h4>
                            <div class="social-link-two">
                                <a href="https://www.facebook.com/share/197Jb1spKN/?mibextid=wwXIfr" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.tiktok.com/@psalm873charities?_r=1&amp;_t=ZS-9A0DL438AmS" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                <a href="https://www.instagram.com/psalm873charities?stkn=MTJ5Y2R5YTcxZjZlMA==" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: Contact Form -->
                    <div class="col-lg-8 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="contact-one__form">
                            <div class="contact-one__form__bg" style="background-image: url(assets/images/shapes/contact-form-bg-1-1.png);"></div>
                            <div class="contact-one__form__inner">
                                <h3 class="contact-one__title">Send us a message</h3>
                                <form action="mail-handler.php" method="post" class="contact-one__form__contact-form form-one" id="contactForm" novalidate>
                                    <!-- Security & Identification Fields -->
                                    <input type="hidden" name="form_type" value="Contact Page">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32)); ?>">
                                    
                                    <div class="row">
                                        <!-- Name Field -->
                                        <div class="col-md-6">
                                            <div class="form-one__control">
                                                <input type="text" name="name" placeholder="Your Name *" required class="form-one__control__input" autocomplete="name">
                                            </div>
                                        </div>
                                        
                                        <!-- Email Field -->
                                        <div class="col-md-6">
                                            <div class="form-one__control">
                                                <input type="email" name="email" placeholder="Email Address *" required class="form-one__control__input" autocomplete="email">
                                            </div>
                                        </div>
                                        
                                        <!-- Phone Field -->
                                        <div class="col-md-6">
                                            <div class="form-one__control">
                                                <input type="tel" name="phone" placeholder="Phone Number" class="form-one__control__input" autocomplete="tel">
                                            </div>
                                        </div>
                                        
                                        <!-- Programme Dropdown -->
                                        <div class="col-md-6">
                                            <div class="form-one__control">
                                                <select name="programme" class="form-one__control__input" style="cursor: pointer;" required>
                                                    <option value="">Select a Programme *</option>
                                                    <option value="leadership">Leadership & Development</option>
                                                    <option value="empowerment">Empowerment</option>
                                                    <option value="career">Career</option>
                                                    <option value="mentorship">Mentorship</option>
                                                    <option value="sponsorship">Sponsorship</option>
                                                    <option value="relief">Relief Material</option>
                                                    <option value="discipleship">Discipleship</option>
                                                    <option value="other">Other / General Inquiry</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <!-- Message Field -->
                                        <div class="col-lg-12">
                                            <div class="form-one__control form-one__control__message">
                                                <textarea name="message" placeholder="Your Message *" required class="form-one__control__input" rows="5"></textarea>
                                            </div>
                                        </div>
                                        
                                        <!-- Submit Button -->
                                        <div class="col-lg-12">
                                            <button type="submit" class="cleenhearts-btn-two" style="width: 100%; text-align: center; padding: 16px;" id="contactSubmitBtn">
                                                <span class="btn-text">Send Message</span>
                                                <span class="btn-spinner" style="display:none;">Sending…</span>
                                            </button>
                                        </div>
                                        
                                        <!-- Response Message Container -->
                                        <div class="col-lg-12">
                                            <div id="contactFormResponse" style="margin-top: 15px; display: none; padding: 14px 18px; border-radius: 8px; font-size: 15px; font-weight: 500;"></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.contact-page -->


        <!-- ████████████████████████████████████████████████████████
             MAP SECTION
        █████████████████████████████████████████████████████████████ -->
        <section class="contact-one__map" aria-label="Our location">
            <div class="container-fluid">
                <div class="contact-one__google__map">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3069.876543210987!2d-104.75678901234567!3d39.61234567890123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x876b1234567890ab%3A0x1234567890abcdef!2s26790%20E%20Arbor%20Dr%2C%20Aurora%2C%20CO%2080016!5e0!3m2!1sen!2sus!4v1698765432100!5m2!1sen!2sus" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Psalm 873 Charities Location">
                    </iframe>
                </div>
            </div>
        </section><!-- /.contact-one__map -->


        <!-- ████████████████████████████████████████████████████████
             AJAX FORM HANDLER
        █████████████████████████████████████████████████████████████ -->
        <script>
        (function () {
            const form       = document.getElementById('contactForm');
            const submitBtn  = document.getElementById('contactSubmitBtn');
            const responseEl = document.getElementById('contactFormResponse');

            if (!form) return;

            // Capture phase (true) fires before jQuery bubble-phase listeners,
            // preventing jquery-validate / ajaxchimp from intercepting the event.
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                e.stopImmediatePropagation();

                // Toggle button state
                submitBtn.disabled = true;
                submitBtn.querySelector('.btn-text').style.display   = 'none';
                submitBtn.querySelector('.btn-spinner').style.display = 'inline';
                responseEl.style.display = 'none';

                try {
                    const res  = await fetch('mail-handler.php', {
                        method: 'POST',
                        body:   new FormData(form)
                    });
                    const data = await res.json();

                    responseEl.style.display    = 'block';
                    responseEl.style.background = data.success ? '#e6f4ea' : '#fdecea';
                    responseEl.style.color      = data.success ? '#1e6e39' : '#b71c1c';
                    responseEl.style.border     = data.success ? '1px solid #a8d5b5' : '1px solid #f4b8b8';
                    responseEl.textContent      = data.message;

                    if (data.success) form.reset();

                } catch (err) {
                    responseEl.style.display    = 'block';
                    responseEl.style.background = '#fdecea';
                    responseEl.style.color      = '#b71c1c';
                    responseEl.style.border     = '1px solid #f4b8b8';
                    responseEl.textContent      = 'A network error occurred. Please try again.';
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.querySelector('.btn-text').style.display   = 'inline';
                    submitBtn.querySelector('.btn-spinner').style.display = 'none';
                }
            }, true); // capture phase
        })();
        </script>

<?php include 'includes/footer.php'; ?>