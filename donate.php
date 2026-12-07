<?php
/**
 * donate.php — Give a Donation Page
 * Psalm 873 Charities Inc.
 *
 * @version 2.0 — AJAX form submission via mail-handler.php
 */

$pageTitle       = 'Give a Donation';
$pageDescription = 'Support Psalm 873 Charities Inc. through secure, transparent giving. Your donation funds leadership, relief, mentorship, and discipleship programs.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Give a Donation</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>get-involved.php">Get Involved</a></li>
                    <li>Give a Donation</li>
                </ul>
            </div>
        </section>

        <!-- INTRO -->
        <section class="about-four section-space" aria-label="Why donate">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Your Gift Changes Lives</h6>
                            <h3 class="sec-title__title">
                                Transparency is not optional.<br>
                                It is our standard.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Every dollar you give goes directly into programs that restore dignity, build leaders, and meet urgent needs. We publish annual financial reports and program outcomes so you can see exactly where your generosity lands.
                        </p>
                        <ul class="about-four__list">
                            <li><span class="about-four__list-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8"><polyline points="20 6 9 17 4 12"/></svg></span>98% of funds go directly to programs</li>
                            <li><span class="about-four__list-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8"><polyline points="20 6 9 17 4 12"/></svg></span>Independent annual audits</li>
                            <li><span class="about-four__list-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8"><polyline points="20 6 9 17 4 12"/></svg></span>Real-time impact reporting</li>
                        </ul>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/donate-impact.jpg" alt="Donation impact">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- DONATION FORM -->
        <section class="service-three section-space-top" aria-label="Donation form">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center">Choose Your Impact</h6>
                            <h3 class="sec-title__title">Want to donate? Send us a message.</h3>
                        </div>

                        <form action="mail-handler.php" method="post" class="contact-one__form" id="donateForm" novalidate style="background-color: #ffffff;">
                            <input type="hidden" name="form_type" value="Donation Inquiry">
                            <div class="contact-one__form__inner">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <input type="text" name="amount" placeholder="Donation Amount ($) *" required class="form-one__control__input" style="color: var(--p873-navy);">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <select name="frequency" class="form-one__control__input" style="color: var(--p873-navy);">
                                                <option value="one-time">One-Time Gift</option>
                                                <option value="monthly">Monthly Giving</option>
                                                <option value="quarterly">Quarterly Giving</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <input type="text" name="name" placeholder="Your Full Name *" required class="form-one__control__input" style="color: var(--p873-navy);">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-one__control">
                                            <input type="email" name="email" placeholder="Email Address *" required class="form-one__control__input" style="color: var(--p873-navy);">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-one__control">
                                            <select name="program" class="form-one__control__input" style="color: var(--p873-navy);">
                                                <option value="general">Where Most Needed</option>
                                                <option value="leadership">Leadership & Development</option>
                                                <option value="relief">Relief Material</option>
                                                <option value="mentorship">Mentorship</option>
                                                <option value="discipleship">Discipleship</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="cleenhearts-btn-two" id="donateSubmitBtn" style="width: 100%; text-align: center; padding: 16px;">
                                            <span class="btn-text">Send Message</span>
                                            <span class="btn-spinner" style="display:none;">Sending…</span>
                                        </button>
                                        <p style="text-align: center; margin-top: 15px; font-size: 13px; color: var(--p873-navy);">
                                            All transactions are encrypted. You will receive a tax-deductible receipt immediately.
                                        </p>
                                    </div>
                                    <div class="col-lg-12">
                                        <div id="donateFormResponse" style="margin-top: 15px; display: none; padding: 14px 18px; border-radius: 8px; font-size: 15px; font-weight: 500;"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="faq-two section-space" aria-label="Donation FAQ">
            <div class="container">
                <div class="sec-title sec-title--two sec-title--center">
                    <h6 class="sec-title__tagline sec-title--center">Common Questions</h6>
                    <h3 class="sec-title__title">Giving with confidence</h3>
                </div>
                <div class="row gutter-y-60 align-items-center">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="faq-two__image">
                            <div class="faq-two__image__inner">
                                <img width="273" height="498" style="max-width:100%;height:auto" src="assets/images/faq/faq-giving.jpg" alt="Giving questions">
                            </div>
                            <div class="faq-two__image__inner">
                                <img width="273" height="498" style="max-width:100%;height:auto" src="assets/images/faq/faq-secure.jpg" alt="Secure donations">
                            </div>
                            <div class="faq-two__image__border"></div>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="cleenhearts-accordion" data-grp-name="cleenhearts-accordion">
                            <div class="accordion active">
                                <div class="accordion-title"><h4>Is my donation tax-deductible?</h4><div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div></div>
                                <div class="accordion-content"><div class="inner"><p>Yes. Psalm 873 Charities Inc. is a registered 501(c)(3) organization. You will receive an official receipt for every gift that can be used for tax purposes.</p></div></div>
                            </div>
                            <div class="accordion">
                                <div class="accordion-title"><h4>Can I designate my gift to a specific program?</h4><div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div></div>
                                <div class="accordion-content"><div class="inner"><p>Absolutely. You can direct your support to leadership training, relief supplies, mentorship, or any of our seven program areas.</p></div></div>
                            </div>
                            <div class="accordion">
                                <div class="accordion-title"><h4>How do I update or cancel recurring giving?</h4><div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div></div>
                                <div class="accordion-content"><div class="inner"><p>Log into your donor portal or email our finance team. Changes take effect immediately, and you will receive confirmation within 24 hours.</p></div></div>
                            </div>
                        </div>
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
                                Have questions about giving?<br>
                                Our team is here to help.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Contact Finance Team</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- AJAX FORM HANDLER -->
        <script>
        (function () {
            const form       = document.getElementById('donateForm');
            const submitBtn  = document.getElementById('donateSubmitBtn');
            const responseEl = document.getElementById('donateFormResponse');

            if (!form) return;

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                e.stopImmediatePropagation();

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
            }, true); // capture phase — fires before jquery-validate / ajaxchimp
        })();
        </script>

<?php include 'includes/footer.php'; ?>