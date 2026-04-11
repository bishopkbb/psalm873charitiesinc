<?php
/**
 * get-involved.php — Get Involved Landing Page
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Get Involved';
$pageDescription = 'Join us in raising lives toward glory. Discover how you can give, serve, or partner with Psalm 873 Charities Inc.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Get Involved</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Get Involved</li>
                </ul>
            </div>
        </section>

        <!-- INTRO -->
        <section class="about-four section-space" aria-label="Introduction">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center wow fadeInUp" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center">Your Role Matters</h6>
                            <h3 class="sec-title__title">
                                There are many ways<br>
                                to stand with us
                            </h3>
                        </div>
                        <p class="about-four__text" style="max-width: 700px; margin: 0 auto;">
                            Whether you give financially, offer your time, or bring your organization alongside ours, every action moves us closer to the glorious things God has already declared over our communities.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- THREE PATHWAYS -->
        <section class="service-three section-space-top" aria-label="Ways to get involved">
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>donate.php">Give a Donation</a></h3>
                                <p class="service-three__text">
                                    Your financial support funds leadership training, relief supplies, mentorship, and discipleship. Every dollar is tracked, reported, and put directly to work.
                                </p>
                                <a href="<?= $root ?>donate.php" class="cleenhearts-btn-two">Donate Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>volunteer.php">Become a Volunteer</a></h3>
                                <p class="service-three__text">
                                    Serve on the ground or behind the scenes. We need mentors, event coordinators, logistics helpers, and prayer partners who believe in hands and feet faith.
                                </p>
                                <a href="<?= $root ?>volunteer.php" class="cleenhearts-btn-two">Apply to Serve</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>partner.php">Partner With Us</a></h3>
                                <p class="service-three__text">
                                    Churches, businesses, and community groups can align with our mission through sponsorships, in-kind donations, and collaborative outreach programs.
                                </p>
                                <a href="<?= $root ?>partner.php" class="cleenhearts-btn-two">Explore Partnerships</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- IMPACT NUMBERS -->
        <section class="about-info-three section-space" aria-label="Impact statistics" style="background-color: var(--cleenhearts-white, #fff);">
            <div class="container">
                <div class="about-info-three__inner" style="background-color: var(--cleenhearts-purple, #965995);">
                    <div class="about-info-three__inner__top">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center" style="color: white;">Together We Move Mountains</h6>
                            <h3 class="sec-title__title" style="color: white;">
                                Real people. Real change.<br>
                                Powered by you.
                            </h3>
                        </div>
                    </div>
                 <!--   <div class="about-info-three__inner__inner">
                        <div class="row gutter-y-30">
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms">
                                <div class="about-info-three__funfact about-info-three__funfact--1">
                                    <div class="about-info-three__funfact__icon" style="background-color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box" style="color: white;">
                                        <span class="count-text" data-stop="10" data-speed="1500">00</span><span>K+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text" style="color: rgba(255,255,255,0.85);">Lives Impacted</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-info-three__funfact about-info-three__funfact--2">
                                    <div class="about-info-three__funfact__icon" style="background-color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box" style="color: white;">
                                        <span class="count-text" data-stop="500" data-speed="1500">00</span><span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text" style="color: rgba(255,255,255,0.85);">Active Volunteers</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-info-three__funfact about-info-three__funfact--3">
                                    <div class="about-info-three__funfact__icon" style="background-color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box" style="color: white;">
                                        <span class="count-text" data-stop="45" data-speed="1500">0</span><span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text" style="color: rgba(255,255,255,0.85);">Partner Organizations</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <div class="about-info-three__funfact about-info-three__funfact--4">
                                    <div class="about-info-three__funfact__icon" style="background-color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box" style="color: white;">
                                        <span class="count-text" data-stop="98" data-speed="1500">0</span><span>%</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text" style="color: rgba(255,255,255,0.85);">Funds to Programs</p>
                                </div>
                            </div>
                        </div> -->                    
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
                                Ready to take the next step?<br>
                                We will walk with you.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Contact Our Team</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>