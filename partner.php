<?php
/**
 * partner.php — Partner With Us Page
 * Psalm 873 Charities Inc.
 *
 * @version 2.0 — AJAX form submission via mail-handler.php
 */

$pageTitle       = 'Partner With Us';
$pageDescription = 'Align your organization with Psalm 873 Charities Inc. Through corporate sponsorships, church collaborations, and community partnerships, we multiply impact together.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Partner With Us</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>get-involved.php">Get Involved</a></li>
                    <li>Partner With Us</li>
                </ul>
            </div>
        </section>

        <!-- INTRO -->
        <section class="about-four section-space" aria-label="Why partner">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Shared Mission, Multiplied Impact</h6>
                            <h3 class="sec-title__title">
                                We do not believe in<br>
                                competition. We believe in<br>
                                collaboration.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            When churches, businesses, and community organizations align with our work, we remove duplication, pool resources, and serve more effectively. Partnerships are built on transparency, shared values, and measurable outcomes.
                        </p>
                        <a href="#partner-form" class="cleenhearts-btn-two">Start a Partnership</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/partner-orgs.jpg" alt="Organizational partnerships">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PARTNERSHIP TYPES -->
        <section class="service-three section-space-top" aria-label="Partnership types">
            <div class="container">
                <div class="sec-title sec-title--two sec-title--center">
                    <h6 class="sec-title__tagline sec-title--center">How We Work Together</h6>
                    <h3 class="sec-title__title">Partnership pathways</h3>
                </div>
                <div class="row gutter-y-40">
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Corporate Sponsorships</h4>
                                <p class="service-three__text">Fund specific programs or events in exchange for brand visibility, employee engagement opportunities, and aligned social impact reporting.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Church & Ministry Collaborations</h4>
                                <p class="service-three__text">Co-host outreach events, share facility resources, and run joint discipleship or leadership cohorts that strengthen both congregations.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">In-Kind Donations</h4>
                                <p class="service-three__text">Provide goods, services, or professional expertise. We accept relief supplies, printing services, venue space, and technical support.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Community Coalitions</h4>
                                <p class="service-three__text">Join local networks addressing housing, education, or crisis response. We bring program infrastructure while you bring community trust and reach.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PARTNER FORM -->
        <section class="contact-page section-space" id="partner-form" aria-label="Partner application">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center">Let Us Connect</h6>
                            <h3 class="sec-title__title">Partnership Inquiry</h3>
                        </div>

                        <form action="mail-handler.php" method="post" class="contact-one__form" id="partnerForm" novalidate>
                            <input type="hidden" name="form_type" value="Partnership Inquiry">
                            <div class="contact-one__form__inner">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <input type="text" name="org_name" placeholder="Organization Name *" required class="form-one__control__input">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <input type="text" name="contact_name" placeholder="Contact Person *" required class="form-one__control__input">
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
                                            <select name="partnership_type" class="form-one__control__input">
                                                <option value="">Type of Partnership</option>
                                                <option value="corporate">Corporate Sponsorship</option>
                                                <option value="church">Church / Ministry</option>
                                                <option value="in-kind">In-Kind Donation</option>
                                                <option value="coalition">Community Coalition</option>
                                                <option value="other">Other / Custom</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <input type="text" name="website" placeholder="Website (Optional)" class="form-one__control__input">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-one__control form-one__control__message">
                                            <textarea name="message" placeholder="Tell us about your organization and how you envision partnering with us" class="form-one__control__input"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="cleenhearts-btn-two" style="width: 100%; text-align: center; padding: 16px;" id="partnerSubmitBtn">
                                            <span class="btn-text">Submit Inquiry</span>
                                            <span class="btn-spinner" style="display:none;">Sending…</span>
                                        </button>
                                    </div>
                                    <div class="col-lg-12">
                                        <div id="partnerFormResponse" style="margin-top: 15px; display: none; padding: 14px 18px; border-radius: 8px; font-size: 15px; font-weight: 500;"></div>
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
                                Want to discuss a custom partnership?<br>
                                Our leadership team is ready to listen.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Schedule a Meeting</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- AJAX FORM HANDLER -->
        <script>
        (function () {
            const form       = document.getElementById('partnerForm');
            const submitBtn  = document.getElementById('partnerSubmitBtn');
            const responseEl = document.getElementById('partnerFormResponse');

            if (!form) return;

            // Remove the action attribute so jQuery/ajaxchimp have no fallback
            // URL to POST to — eliminates the second submission entirely.
            form.removeAttribute('action');

            // Guard flag — ensures only one fetch fires per click no matter
            // how many listeners (ajaxchimp, jquery-validate, etc.) trigger.
            let isSubmitting = false;

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                if (isSubmitting) return; // hard block on double-fire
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
            }, true); // capture phase — fires before jquery-validate / ajaxchimp
        })();
        </script>

<?php include 'includes/footer.php'; ?>