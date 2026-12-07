<?php
/**
 * programs.php — All Programmes Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Our Programmes';
$pageDescription = 'Explore our seven integrated programmes at Psalm 873 Charities Inc. — Leadership, Empowerment, Career, Mentorship, Sponsorship, Relief Material & Discipleship.';
$root            = '';

include 'includes/header.php';

// ─────────────────────────────────────────────────────────────────────────────
// SVG ICON LIBRARY (Consistent with index.php & about.php)
// All icons use currentColor — they inherit whatever colour the parent sets.
// ─────────────────────────────────────────────────────────────────────────────

// Programme Icons (38×38px, stroke 1.5, currentColor)
$svg_leadership = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';

$svg_empowerment = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="4" r="2"/><path d="M12 8v6"/><path d="M8 10l-2 4"/><path d="M16 10l2 4"/><path d="M10 14l-1.5 5"/><path d="M14 14l1.5 5"/></svg>';

$svg_career = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12" y2="12"/><path d="M2 12h20"/></svg>';

$svg_mentorship = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

$svg_sponsorship = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>';

$svg_relief = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>';

$svg_discipleship = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><line x1="12" y1="6" x2="12" y2="16"/><path d="M8 10h8"/></svg>';

// Supporting icons
$svg_check = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
$svg_arrow = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>';
$svg_heart = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER — BREADCRUMB
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Our Programmes</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Programmes</li>
                </ul>
            </div>
        </section><!-- /.page-header -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 1 — PROGRAMMES INTRO / HERO
        █████████████████████████████████████████████████████████████ -->
        <section class="service-three section-space" aria-label="Programmes overview">
            <div class="container">

                <div class="service-three__top">
                    <div class="row gutter-y-40">
                        <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our programs">
                                    <h6 class="sec-title__tagline">Seven Pathways</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Raising Every <br>
                                    Dimension of Life
                                </h3>
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                            <div class="service-three__image">
                                <img width="571" height="196" style="max-width:100%;height:auto" src="assets/images/services/service-programs.jpg"
                                     alt="Psalm 873 programme in action">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <p class="about-four__text" style="text-align: center; max-width: 800px; margin: 0 auto 40px;">
                            Every programme at Psalm 873 Charities is designed to address the whole person — 
                            spirit, soul, and body. Rooted in Psalm 87:3, we believe that glorious things are 
                            spoken over every life, and our programmes exist to help people hear, believe, 
                            and live into that declaration.
                        </p>
                    </div>
                </div>

                <div class="row gutter-y-40">

                    <!-- Programme 1: Leadership Development -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="service-three__item service-three__item--1" id="leadership-development">
                            <div class="service-three__icon"><?= $svg_leadership ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Leadership Development</h3>
                                <p class="service-three__text">
                                    Structured programmes that build leaders of character and conviction — 
                                    men and women equipped to serve their communities, their families and 
                                    the next generation with wisdom and integrity.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Character Formation Workshops</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Public Speaking &amp; Communication</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Strategic Thinking &amp; Decision-Making</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Ethical Leadership Training</li>
                                </ul>
                                <a href="#leadership-development" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Programme 2: Empowerment -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item service-three__item--2" id="empowerment">
                            <div class="service-three__icon"><?= $svg_empowerment ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Empowerment</h3>
                                <p class="service-three__text">
                                    Restoring confidence, dignity and capability to individuals who have 
                                    faced systemic disadvantage — equipping them with practical tools and 
                                    a renewed sense of God-given identity.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Self-Worth &amp; Identity Sessions</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Life Skills Training</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Financial Literacy Workshops</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Advocacy &amp; Rights Awareness</li>
                                </ul>
                                <a href="#empowerment" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Programme 3: Career -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item" id="career">
                            <div class="service-three__icon"><?= $svg_career ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Career</h3>
                                <p class="service-three__text">
                                    Vocational guidance, skills training, CV workshops and employment 
                                    pathway support that help individuals build sustainable livelihoods 
                                    aligned with their calling.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Career Assessment &amp; Counselling</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>CV Writing &amp; Interview Prep</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Vocational Skills Training</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Job Placement Support</li>
                                </ul>
                                <a href="#career" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Programme 4: Mentorship -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="service-three__item" id="mentorship">
                            <div class="service-three__icon"><?= $svg_mentorship ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Mentorship</h3>
                                <p class="service-three__text">
                                    Connecting emerging leaders and young people with experienced guides 
                                    who speak into their lives, model integrity and walk with them through 
                                    seasons of growth and transition.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>One-on-One Mentoring Pairs</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Group Mentoring Circles</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Life Coaching Sessions</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Goal-Setting &amp; Accountability</li>
                                </ul>
                                <a href="#mentorship" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Programme 5: Sponsorship -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="service-three__item" id="sponsorship">
                            <div class="service-three__icon"><?= $svg_sponsorship ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Sponsorship</h3>
                                <p class="service-three__text">
                                    Mobilising financial and material resources from individuals, 
                                    organisations and institutions to fund the education, training 
                                    and development of beneficiaries across all our programmes.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Child &amp; Youth Sponsorship</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Scholarship Programmes</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Project-Based Funding</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Transparent Impact Reporting</li>
                                </ul>
                                <a href="#sponsorship" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Programme 6: Relief Material -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item" id="relief-material">
                            <div class="service-three__icon"><?= $svg_relief ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Relief Material</h3>
                                <p class="service-three__text">
                                    Delivering tangible aid — food, clothing, hygiene supplies and 
                                    essential goods — to individuals and families in crisis, as a 
                                    direct expression of love and honour in action.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Emergency Food Distribution</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Clothing &amp; Bedding Drives</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Hygiene &amp; Health Kits</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Disaster Response Support</li>
                                </ul>
                                <a href="#relief-material" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Programme 7: Discipleship -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item" id="discipleship">
                            <div class="service-three__icon"><?= $svg_discipleship ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Discipleship</h3>
                                <p class="service-three__text">
                                    Faith formation, spiritual mentoring and community of practice 
                                    grounded in the belief that the whole person — spirit, soul 
                                    and body — is made for the glory of God.
                                </p>
                                <ul class="about-four__list" style="margin-bottom: 20px;">
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Bible Study &amp; Teaching</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Prayer &amp; Worship Gatherings</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Spiritual Gifts Discovery</li>
                                    <li><span class="about-four__list-icon"><?= $svg_check ?></span>Community Service Projects</li>
                                </ul>
                                <a href="#discipleship" class="cleenhearts-btn-two">Learn More <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                </div><!-- /.row -->

                <!-- CTA Banner -->
                <div class="row mt-60">
                    <div class="col-lg-12">
                        <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg); text-align: center;">
                            <h2 class="join-one__title" style="color: white; margin-bottom: 30px;">
                                Ready to Get Involved in a Programme?
                            </h2>
                            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                                <a href="<?= $root ?>partner.php" class="cleenhearts-btn-two" style="background-color: var(--cleenhearts-orange, #E76100); color: white;">Partner with Us</a>
                                <a href="<?= $root ?>volunteer.php" class="cleenhearts-btn-two" style="border-color: white; color: white;">Volunteer Today</a>
                            </div>
                            <div class="volunteer-group" style="justify-content: center; margin-top: 25px;">
                            <!--    <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                    <img src="assets/images/resources/volunteer-1-1.jpg" alt="Volunteer" class="volunteer-group__image">
                                </a>
                                <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                    <img src="assets/images/resources/volunteer-1-2.jpg" alt="Volunteer" class="volunteer-group__image">
                                </a>
                                <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                    <img src="assets/images/resources/volunteer-1-3.jpg" alt="Volunteer" class="volunteer-group__image">
                                </a> -->
                                <a href="<?= $root ?>volunteer.php" class="volunteer-group__total">+500</a>
                                <span class="volunteer-group__title" style="color: white; margin-left: 15px;">Active Volunteers</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /.container -->
        </section><!-- /.service-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 2 — PROGRAMME PROGRESS / STATS
        █████████████████████████████████████████████████████████████ -->
        <section class="about-info-three section-space" aria-label="Programme progress" style="background-color: var(--cleenhearts-white, #fff);">
            <div class="container">
                <div class="about-info-three__inner" style="background-color: var(--cleenhearts-orange, #E76100);">

                    <div class="about-info-three__inner__bg"
                         style="background-image: url(assets/images/shapes/about-info-shape-bg-3-1.png);">
                    </div>

                    <div class="about-info-three__inner__top">
                        <div class="sec-title sec-title--two sec-title--center">
                            <div class="sec-title__top">
                                <img src="assets/images/shapes/sec-title-s-1-2.png" alt="progress">
                                <h6 class="sec-title__tagline sec-title--center" style="color: white;">Progress</h6>
                            </div>
                            <h3 class="sec-title__title" style="color: white;">
                                Transforming Lives <br>
                                Through Integrated <br>
                                Programmes
                            </h3>
                        </div>
                    </div>

                    <div class="about-info-three__inner__inner">
                        <div class="row gutter-y-30">

                            <!-- Stat 1: Programme Participants -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="about-info-three__funfact about-info-three__funfact--1">
                                    <div class="about-info-three__funfact__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="2500" data-speed="1500">0</span>
                                        <span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Active Participants</p>
                                </div>
                            </div>

                            <!-- Stat 2: Communities Reached -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-info-three__funfact about-info-three__funfact--2">
                                    <div class="about-info-three__funfact__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="25" data-speed="1500">0</span>
                                        <span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Communities Reached</p>
                                </div>
                            </div>

                            <!-- Stat 3: Trained Facilitators -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-info-three__funfact about-info-three__funfact--3">
                                    <div class="about-info-three__funfact__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="120" data-speed="1500">0</span>
                                        <span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Trained Facilitators</p>
                                </div>
                            </div>

                            <!-- Stat 4: Success Stories -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <div class="about-info-three__funfact about-info-three__funfact--4">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_heart ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="850" data-speed="1500">0</span>
                                        <span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Success Stories</p>
                                </div>
                            </div>

                        </div><!-- /.row -->
                    </div>

                </div><!-- /.about-info-three__inner -->
            </div><!-- /.container -->
        </section><!-- /.about-info-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 3 — HOW TO JOIN / NEXT STEPS
        █████████████████████████████████████████████████████████████ -->
        <section class="faq-two section-space" aria-label="How to join our programmes">
            <div class="container">

                <div class="sec-title sec-title--two sec-title--center">
                    <div class="sec-title__top">
                        <img src="assets/images/shapes/sec-title-s-1-1.png" alt="get started">
                        <h6 class="sec-title__tagline sec-title--center">Get Started</h6>
                    </div>
                    <h3 class="sec-title__title">Your Journey Starts Here</h3>
                </div>

                <div class="row gutter-y-60 align-items-center">

                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="faq-two__image">
                            <div class="faq-two__image__inner">
                                <img width="273" height="498" style="max-width:100%;height:auto" src="assets/images/faq/faq-join.jpg" alt="Joining a programme">
                            </div>
                            <div class="faq-two__image__inner">
                                <img width="273" height="498" style="max-width:100%;height:auto" src="assets/images/faq/faq-orientation.jpg" alt="Programme orientation">
                            </div>
                            <div class="faq-two__image__border"></div>
                        </div>
                    </div>

                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="cleenhearts-accordion" data-grp-name="cleenhearts-accordion">

                            <div class="accordion active">
                                <div class="accordion-title">
                                    <h4>How do I apply for a programme?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Complete the application form on the specific programme page or contact our programmes team directly. We'll review your application and schedule an introductory call to discuss your goals and how we can best support you.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>Are there eligibility requirements?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Each programme has specific criteria based on its focus. Generally, we serve individuals and communities who demonstrate commitment to growth and a desire to contribute positively to society. Our team will guide you through the eligibility process.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>Is there a cost to participate?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Many of our programmes are offered free of charge thanks to generous donors and partners. Some specialised training may have nominal fees, but we offer scholarships and payment plans to ensure no one is excluded due to financial constraints.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>Can I participate in multiple programmes?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Absolutely! Our programmes are designed to complement each other. Many participants engage in 2-3 programmes simultaneously — for example, combining Career development with Mentorship, or Discipleship with Leadership training.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>What support is available during the programme?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Every participant is assigned a programme coordinator who provides ongoing support, guidance and accountability. You'll also have access to our community of peers, resource libraries, and post-programme follow-up to ensure lasting impact.</p></div></div>
                            </div>

                        </div><!-- /.cleenhearts-accordion -->
                    </div>

                </div><!-- /.row -->

                <div style="text-align: center; margin-top: 50px;">
                    <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Contact Our Programmes Team</a>
                </div>

            </div><!-- /.container -->
        </section><!-- /.faq-two -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 4 — TESTIMONIALS FROM PARTICIPANTS
        █████████████████████████████████████████████████████████████ -->
        <section class="testimonials-three testimonials-three--home-4 section-space"
                 aria-label="Programme testimonials">
            <div class="container">
                <div class="row">

                    <div class="col-xl-5">
                        <div class="testimonials-three__content">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="testimonials">
                                    <h6 class="sec-title__tagline">Success Stories</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Lives Transformed by <br>
                                    Our Integrated <br>
                                    Programmes
                                </h3>
                            </div>
                            <div class="testimonials-three__custome-navs"></div>
                        </div>
                    </div>

                    <div class="col-xl-7">
                        <div class="cleenhearts-stretch-element-inside-column">
                            <div class="testimonials-three__carousel cleenhearts-owl__carousel owl-theme owl-carousel"
                                 data-owl-options='{
                                     "items": 1, "margin": 30, "smartSpeed": 700, "loop": true,
                                     "autoplay": 6000, "stagePadding": 186, "nav": true,
                                     "navContainer": ".testimonials-three__custome-navs", "dots": false,
                                     "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"],
                                     "responsive": {
                                         "0":{"items":1,"stagePadding":0},"768":{"items":1,"stagePadding":120},
                                         "992":{"items":1,"stagePadding":186},"1200":{"items":1,"stagePadding":50},
                                         "1360":{"items":1,"stagePadding":80},"1400":{"items":1,"stagePadding":100},
                                         "1600":{"items":1,"stagePadding":233}
                                     }
                                 }'>

                                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                    <div class="testimonials-card">
                                        <div class="testimonials-card__bg" style="background-image: url('assets/images/backgrounds/testimonial-bg-2.png');"></div>
                                        <div class="testimonials-card__top">
                                            <div class="testimonials-card__quote"><span class="icon-quote-2"></span></div>
                                            <a href="#" class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
                                                <span class="icon-play"></span>
                                                <i class="video-button__ripple"></i>
                                            </a>
                                        </div>
                                        <div class="testimonials-card__content">
                                            <p class="testimonials-card__text">The Leadership Development programme gave me the confidence and skills to start my own community initiative. I'm now serving over 200 young people in my neighbourhood.</p>
                                            <div class="testimonials-card__info">
                                                <div class="testimonials-card__info__left">
                                                    <h4 class="testimonials-card__name">Chioma Adeyemi</h4>
                                                    <span class="testimonials-card__designation">Leadership Programme Graduate</span>
                                                </div>
                                                <div class="cleenhearts-ratings testimonials-card__rattings">
                                                    <span class="icon-star"></span><span class="icon-star"></span>
                                                    <span class="icon-star"></span><span class="icon-star"></span>
                                                    <span class="icon-star"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                    <div class="testimonials-card">
                                        <div class="testimonials-card__bg" style="background-image: url('assets/images/backgrounds/testimonial-bg-2.png');"></div>
                                        <div class="testimonials-card__top">
                                            <div class="testimonials-card__quote"><span class="icon-quote-2"></span></div>
                                            <a href="#" class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
                                                <span class="icon-play"></span>
                                                <i class="video-button__ripple"></i>
                                            </a>
                                        </div>
                                        <div class="testimonials-card__content">
                                            <p class="testimonials-card__text">Through the Career programme, I learned practical skills and landed my first professional job. The mentorship component was invaluable — my mentor still checks in on me today.</p>
                                            <div class="testimonials-card__info">
                                                <div class="testimonials-card__info__left">
                                                    <h4 class="testimonials-card__name">Emmanuel Okafor</h4>
                                                    <span class="testimonials-card__designation">Career &amp; Mentorship Participant</span>
                                                </div>
                                                <div class="cleenhearts-ratings testimonials-card__rattings">
                                                    <span class="icon-star"></span><span class="icon-star"></span>
                                                    <span class="icon-star"></span><span class="icon-star"></span>
                                                    <span class="icon-star"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="400ms">
                                    <div class="testimonials-card">
                                        <div class="testimonials-card__bg" style="background-image: url('assets/images/backgrounds/testimonial-bg-2.png');"></div>
                                        <div class="testimonials-card__top">
                                            <div class="testimonials-card__quote"><span class="icon-quote-2"></span></div>
                                            <a href="#" class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
                                                <span class="icon-play"></span>
                                                <i class="video-button__ripple"></i>
                                            </a>
                                        </div>
                                        <div class="testimonials-card__content">
                                            <p class="testimonials-card__text">The Relief Material programme didn't just give us supplies — it restored our dignity. The team treated us with honour, and that changed everything for our family.</p>
                                            <div class="testimonials-card__info">
                                                <div class="testimonials-card__info__left">
                                                    <h4 class="testimonials-card__name">Grace Ibrahim</h4>
                                                    <span class="testimonials-card__designation">Relief Programme Beneficiary</span>
                                                </div>
                                                <div class="cleenhearts-ratings testimonials-card__rattings">
                                                    <span class="icon-star"></span><span class="icon-star"></span>
                                                    <span class="icon-star"></span><span class="icon-star"></span>
                                                    <span class="icon-star"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div><!-- /.testimonials-three__carousel -->
                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.testimonials-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 5 — FINAL CTA
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Take the next step">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">

                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Which Programme Is Right <br>
                                For You Right Now?
                            </h2>
                        </div>

                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                    <a href="<?= $root ?>contact.php?programme=leadership" class="cleenhearts-btn-two">Leadership</a>
                                    <a href="<?= $root ?>contact.php?programme=empowerment" class="cleenhearts-btn-two">Empowerment</a>
                                    <a href="<?= $root ?>contact.php?programme=career" class="cleenhearts-btn-two">Career</a>
                                </div>
                                <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 15px;">
                                    <a href="<?= $root ?>contact.php?programme=mentorship" class="cleenhearts-btn-two">Mentorship</a>
                                    <a href="<?= $root ?>contact.php?programme=sponsorship" class="cleenhearts-btn-two">Sponsorship</a>
                                    <a href="<?= $root ?>contact.php?programme=relief" class="cleenhearts-btn-two">Relief</a>
                                    <a href="<?= $root ?>contact.php?programme=discipleship" class="cleenhearts-btn-two">Discipleship</a>
                                </div>
                            </div>
                        </div>

                    </div><!-- /.row -->
                </div><!-- /.join-one__inner -->
            </div><!-- /.container -->
        </section><!-- /.join-one -->

<?php include 'includes/footer.php'; ?>