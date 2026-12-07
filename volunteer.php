<?php
/**
 * volunteer.php — Become a Volunteer Page
 * Psalm 873 Charities Inc.
 */




$pageTitle       = 'Become a Volunteer';
$pageDescription = 'Serve with purpose. Join our volunteer team and help restore dignity, build leaders, and meet community needs through hands-on faith in action.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Become a Volunteer</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>get-involved.php">Get Involved</a></li>
                    <li>Become a Volunteer</li>
                </ul>
            </div>
        </section>

        <!-- INTRO -->
        <section class="about-four section-space" aria-label="Why volunteer">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Serve Where You Are Gifted</h6>
                            <h3 class="sec-title__title">
                                Volunteering is not about<br>
                                filling hours. It is about<br>
                                filling needs.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            We match your skills and availability with real community needs. Whether you can give two hours a week or join us for a major outreach event, your presence makes a tangible difference.
                        </p>
                        <a href="#volunteer-form" class="cleenhearts-btn-two">Start Your Application</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/volunteers-serving.jpg" alt="Volunteers serving">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ROLES -->
        <section class="service-three section-space-top" aria-label="Volunteer roles">
            <div class="container">
                <div class="sec-title sec-title--two sec-title--center">
                    <h6 class="sec-title__tagline sec-title--center">Where You Can Serve</h6>
                    <h3 class="sec-title__title">Find your fit</h3>
                </div>
                <div class="row gutter-y-40">
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Program Mentors</h4>
                                <p class="service-three__text">Walk alongside youth and emerging leaders. Provide guidance, accountability, and encouragement through structured mentoring relationships.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Event & Logistics Team</h4>
                                <p class="service-three__text">Help coordinate outreach events, relief distributions, and community gatherings. We need setup crews, registration staff, and transportation coordinators.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Prayer & Support Network</h4>
                                <p class="service-three__text">Commit to regular prayer for our programs, staff, and beneficiaries. Intercession is the foundation that holds our work together.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Professional Services</h4>
                                <p class="service-three__text">Offer pro-bono expertise in counseling, legal aid, marketing, accounting, or web development. Your professional skills are ministry tools.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- APPLICATION FORM -->
        <section class="contact-page section-space" id="volunteer-form" aria-label="Volunteer application">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center">Join the Team</h6>
                            <h3 class="sec-title__title">Volunteer Application</h3>
                        </div>
<form action="mail-handler.php" method="post" class="contact-one__form" id="volunteerForm" novalidate>
    <!-- Hidden Fields for PHPMailer & Security -->
    <input type="hidden" name="form_type" value="Volunteer Application">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32)); ?>">
    
    <div class="contact-one__form__inner">
        <div class="row">
            <div class="col-md-6">
                <div class="form-one__control">
                    <input type="text" name="full_name" placeholder="Full Name *" required class="form-one__control__input">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-one__control">
                    <input type="email" name="email" placeholder="Email Address *" required class="form-one__control__input">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-one__control">
                    <input type="tel" name="phone" placeholder="Phone Number" class="form-one__control__input">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-one__control">
                    <select name="availability" class="form-one__control__input" required>
                        <option value="">Weekly Availability *</option>
                        <option value="weekdays">Weekdays</option>
                        <option value="weekends">Weekends</option>
                        <option value="flexible">Flexible / Event-Based</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-one__control">
                    <select name="role_interest" class="form-one__control__input" required>
                        <option value="">Area of Interest *</option>
                        <option value="mentoring">Mentoring</option>
                        <option value="events">Events & Logistics</option>
                        <option value="prayer">Prayer & Support</option>
                        <option value="professional">Professional Services</option>
                        <option value="other">Other / Open to Guidance</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-one__control">
                    <input type="text" name="skills" placeholder="Relevant Skills or Experience" class="form-one__control__input">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-one__control form-one__control__message">
                    <textarea name="message" placeholder="Tell us why you want to serve with us *" required class="form-one__control__input" rows="5"></textarea>
                </div>
            </div>
            <div class="col-lg-12">
                <button type="submit" class="cleenhearts-btn-two" style="width: 100%; text-align: center; padding: 16px;" id="volunteerSubmitBtn">
                    <span class="btn-text">Submit Application</span>
                    <span class="btn-spinner" style="display:none;">Sending…</span>
                </button>
            </div>

            <!-- Success/Error Message Container -->
            <div class="col-lg-12">
                <div id="volunteerFormResponse" style="margin-top: 15px; display: none; padding: 14px 18px; border-radius: 8px; font-size: 15px; font-weight: 500; text-align: center;"></div>
            </div>
        </div>
    </div>
</form>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="join-one" aria-label="Call to action">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Prefer to start with a conversation?<br>
                                We will gladly walk you through the process.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Speak With Our Coordinator</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- AJAX FORM HANDLER -->
        <script>
        (function () {
            const form       = document.getElementById('volunteerForm');
            const submitBtn  = document.getElementById('volunteerSubmitBtn');
            const responseEl = document.getElementById('volunteerFormResponse');

            if (!form) return;

            // Remove action so jquery.ajaxchimp has no URL to bind to.
            form.removeAttribute('action');

            // Guard flag — prevents double submission from jQuery plugin interference.
            let isSubmitting = false;

            // Capture phase fires before jQuery bubble-phase listeners,
            // blocking jquery-validate / ajaxchimp from intercepting.
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                if (isSubmitting) return;
                isSubmitting = true;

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
                    isSubmitting = false;
                    submitBtn.disabled = false;
                    submitBtn.querySelector('.btn-text').style.display   = 'inline';
                    submitBtn.querySelector('.btn-spinner').style.display = 'none';
                }
            }, true); // capture phase
        })();
        </script>

<?php include 'includes/footer.php'; ?>