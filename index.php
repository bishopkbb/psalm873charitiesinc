<?php
/**
 * index.php — Home / Landing Page
 * Psalm 873 Charities Inc.
 *
 * v1.2 — Broken cleenhearts icon font glyphs replaced with inline SVGs:
 *  - Hero play button (circle-text__logo)
 *  - Hero CTA button icons (paper-plane, message)
 *  - How-we-work play button
 *  - Service-two pillar icons (Leadership, Empowerment, Discipleship) + arrow btns
 *  - Service-three programme icons (all 7)
 *  - About list checkmark icons
 *  - About-info funfact icons (all 4 stat counters)
 *
 * All other structure, classes, IDs and content are unchanged.
 *
 * @author  Senior Frontend Developer
 * @version 1.2
 */

$pageTitle       = 'Home';
$pageDescription = 'Psalm 873 Charities Inc. — Leading with Compassion, Serving in Love & Honor. Raising communities through development, education, healthcare and faith, rooted in Psalm 87:3.';
$root            = '';

include 'includes/header.php';

// ─────────────────────────────────────────────────────────────────────────────
// SVG ICON LIBRARY
// All icons use currentColor — they inherit whatever colour the parent sets.
// viewBox is 24×24 throughout for consistent sizing with the template scale.
// ─────────────────────────────────────────────────────────────────────────────

// Hero play triangle
$svg_play = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M8 5.14v14l11-7-11-7z"/></svg>';

// Up-right arrow for service-two CTA buttons
$svg_arrow_ur = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>';

// Checkmark tick for about list
$svg_check = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

// Paper plane (hero CTA buttons)
$svg_send = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>';

// Message bubble (contact CTA)
$svg_message = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';

// Leadership — crown / star above person
$svg_leadership = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';

// Empowerment — person with arms raised
$svg_empowerment = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="4" r="2"/><path d="M12 8v6"/><path d="M8 10l-2 4"/><path d="M16 10l2 4"/><path d="M10 14l-1.5 5"/><path d="M14 14l1.5 5"/></svg>';

// Discipleship — open book with cross
$svg_discipleship = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><line x1="12" y1="7" x2="12" y2="13"/><line x1="9" y1="10" x2="15" y2="10"/></svg>';

// Our Vision — crown with rays (glory, transformation, dignity)
$svg_vision = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.4 7.2-6-4.8-6 4.8 2.4-7.2-6-4.8h7.6z"/><path d="M12 2v4"/><path d="M12 16v6"/><path d="M2 12h4"/><path d="M18 12h4"/></svg>';

// Our Mission — hands holding heart (love in action, compassion, uplifting)
$svg_mission = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08v0c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.18 0l2.68 2.68"/></svg>';

// Our Mandate — shield with cross (integrity, service, faith)
$svg_mandate = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>';

// Career — briefcase
$svg_career = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12" y2="12"/><path d="M2 12h20"/></svg>';

// Mentorship — two people
$svg_mentorship = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

// Sponsorship — gift box
$svg_sponsorship = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>';

// Relief material — package / box
$svg_relief = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>';

// Lives impacted — group / users
$svg_lives = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

// Dedicated volunteers — helping hand / heart in hand
$svg_volunteers = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>';

// Communities served — house / home
$svg_communities = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>';

// Active programmes — grid of four squares
$svg_programmes = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';
?>

        <!-- ████████████████████████████████████████████████████████
             SECTION 1 — HERO SLIDER
        █████████████████████████████████████████████████████████████ -->
        <section class="main-slider-four" aria-label="Hero banner">
            <div class="container-fluid">

                <div class="main-slider-four__carousel
                            cleenhearts-owl__carousel
                            cleenhearts-owl__carousel--basic-nav
                            owl-carousel owl-theme"
                     data-owl-options='{
                         "items": 1,
                         "margin": 15,
                         "loop": true,
                         "autoWidth": false,
                         "smartSpeed": 700,
                         "nav": false,
                         "dots": true,
                         "autoplay": true,
                         "responsive": {
                             "0":   { "items": 1, "autoWidth": false, "margin": 15, "dots": true, "autoHeight": true },
                             "992": { "items": 3, "autoWidth": true,  "margin": 30, "dots": false, "autoHeight": false }
                         }
                     }'>

                    <div class="item">
                        <div class="main-slider-four__image">
                            <a href="event-details.php?id=4" style="display:block" aria-label="Compassion Hits the Streets - 24 December 2026, 12 Noon">
                                <picture style="display:block">
                                    <source media="(max-width: 991px)" srcset="assets/images/main-slider/main-slider-christmas-mobile.jpg">
                                    <img width="1046" height="486" class="main-slider-four__image__el main-slider-four__image__el--wide" src="assets/images/main-slider/main-slider-christmas.jpg"
                                         alt="Compassion Hits the Streets - Downtown Denver, December 24th 2026, 12 Noon">
                                </picture>
                            </a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="main-slider-four__image">
                            <img width="371" height="486" class="main-slider-four__image__el" src="assets/images/main-slider/main-slider-4-2.jpg"
                                 alt="Psalm 873 education programme">
                        </div>
                    </div>
                    <div class="item">
                        <div class="main-slider-four__image">
                            <img width="371" height="486" class="main-slider-four__image__el" src="assets/images/main-slider/main-slider-4-3.jpg"
                                 alt="Psalm 873 healthcare and faith outreach">
                        </div>
                    </div>
                    <div class="item">
                        <div class="main-slider-four__image main-slider-four__image--panel">
                            <picture style="display:block">
                                <source media="(max-width: 991px)" srcset="assets/images/main-slider/main-slider-panel-mobile-2.jpg">
                                <img width="1046" height="486" class="main-slider-four__image__el main-slider-four__image__el--wide" src="assets/images/main-slider/main-slider-panel.jpg"
                                     alt="Psalm 873 community gathering">
                            </picture>
                        </div>
                    </div>
                    <div class="item">
                        <div class="main-slider-four__image">
                            <picture style="display:block">
                                <source media="(max-width: 991px)" srcset="assets/images/main-slider/main-slider-leader-mobile.jpg">
                                <img width="371" height="486" class="main-slider-four__image__el" src="assets/images/main-slider/main-slider-leader.jpg"
                                     alt="Psalm 873 speaker ministering on stage">
                            </picture>
                        </div>
                    </div>
                    <div class="item">
                        <div class="main-slider-four__image">
                            <picture style="display:block">
                                <source media="(max-width: 991px)" srcset="assets/images/main-slider/main-slider-mighty-mobile.jpg">
                                <img width="371" height="486" class="main-slider-four__image__el" src="assets/images/main-slider/main-slider-mighty.jpg"
                                     alt="Psalm 873 Mighty Manifestations ministry session">
                            </picture>
                        </div>
                    </div>

                </div><!-- /.main-slider-four__carousel -->
            </div><!-- /.container-fluid -->

            <!-- ─── Hero content overlay ───────────────────────────── -->
            <div class="container-fluid main-slider-four__container">
                <div class="main-slider-four__content">

                    <div class="main-slider-four__content__left">

                        <p class="main-slider-four__sub-title">
                            Leading with Compassion, Serving in Love &amp; Honor
                        </p>

                        <h2 class="main-slider-four__title">
                            Glorious Things Are Spoken <br> Over Every Life We Touch
                        </h2>

                        <div class="main-slider-four__content__inner">
                            <p class="main-slider-four__text">
                                "Glorious things are spoken of you, O city of God"  Psalm 87:3.
                                We exist to raise human lives toward the glory God has already declared
                                over them, through community development, education, healthcare and faith.
                            </p>

                            <div class="hero-cta">
                                <a href="<?= $root ?>partner.php" class="main-header__btn">
                                    <span class="main-header__btn__icon"><?= $svg_send ?></span>
                                    Partner with Us
                                </a>
                                <a href="<?= $root ?>contact.php" class="main-header__btn">
                                    <span class="main-header__btn__icon"><?= $svg_message ?></span>
                                    Contact Us
                                </a>
                            </div>

                        </div>

                    </div><!-- /.main-slider-four__content__left -->

                    <!-- Right: Circular rotating text with SVG play button -->
                    <a href="https://drive.google.com/file/d/1UHAj_i1-nLdy-nVOTN9VX2AyEECFvd1t/preview"
                       class="main-slider-four__circle-text circle-text video-popup"
                       aria-label="Watch our mission video">
                        <span class="circle-text__logo"><?= $svg_play ?></span>
                        <div class="circle-text__curved-circle curved-circle">
                            <div class="circle-text__curved-circle__item curved-circle__item"
                                 data-circle-text-options='{
                                     "radius": 98,
                                     "forceWidth": true,
                                     "forceHeight": true
                                 }'>
                                God declares glorious things
                            </div>
                        </div>
                    </a>

                </div><!-- /.main-slider-four__content -->
            </div><!-- /.container-fluid main-slider-four__container -->
        </section><!-- /.main-slider-four -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 2 — CORE PILLARS (3-card strip)
        █████████████████████████████████████████████████████████████ -->
        <section class="service-two section-space" aria-label="Our core pillars">
            <div class="container">
                <div class="service-two__inner">

                    <div class="service-two__bg"
                         style="background-image: url(assets/images/shapes/service-shape-2-1.png);">
                    </div>

                    <div class="row gutter-y-50">

                        <!-- Pillar 1: Our Vision -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp"
                             data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="service-two__item">
                                <div class="service-two__icon">
                                    <?= $svg_vision ?>
                                </div>
                                <h3 class="service-two__title">
                                    <a href="programs/leadership-development.php">
                                        Our Vision
                                    </a>
                                </h3>
                                <p class="service-two__text">
                                    To see lives and communities transformed by God's Glory, 
                                    where dignity is restored, hope is renewed, and every life reflects
                                    the glorious purposes spoken over them. 
                                </p>
                               <!-- <a href="programs/leadership-development.php" class="service-two__btn" aria-label="Learn about leadership development">
                                    <?= $svg_arrow_ur ?>
                                </a> -->
                            </div>
                        </div>

                        <!-- Pillar 2: Our Mission -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp"
                             data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="service-two__item">
                                <div class="service-two__icon">
                                    <?= $svg_mission ?>
                                </div>
                                <h3 class="service-two__title">
                                    <a href="programs/empowerment.php">
                                        Our Mission
                                    </a>
                                </h3>
                                <p class="service-two__text">
                                    To make God's glory visible through love in action, 
                                    uplifting individuals, strengthening communities, and meeting real needs
                                    with compassion and lasting care.
                                </p>
                                <!-- <a href="programs/empowerment.php" class="service-two__btn" aria-label="Learn about empowerment">
                                    <?= $svg_arrow_ur ?> 
                                </a> -->
                            </div>
                        </div>

                        <!-- Pillar 3: Our Mandate -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp"
                             data-wow-duration="1500ms" data-wow-delay="400ms">
                            <div class="service-two__item">
                                <div class="service-two__icon">
                                    <?= $svg_mandate ?>
                                </div>
                                <h3 class="service-two__title">
                                    <a href="programs/discipleship.php">
                                        Our Mandate
                                    </a>
                                </h3>
                                <p class="service-two__text">
                                    To serve with compassion and intergrity,
                                    restoring dignity, nurturing hope, and building inclusive communities
                                    where faith is expressed through meaningful service.
                                </p>
                                <!-- <a href="programs/discipleship.php" class="service-two__btn" aria-label="Learn about discipleship">
                                    <?= $svg_arrow_ur ?>
                                </a> -->
                            </div>
                        </div>

                    </div><!-- /.row -->
                </div><!-- /.service-two__inner -->
            </div><!-- /.container -->
        </section><!-- /.service-two -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 3 — ABOUT / WHO WE ARE
        █████████████████████████████████████████████████████████████ -->
        <section class="about-four section-space" id="about" aria-label="About Psalm 873 Charities">

            <div class="about-four__bg"
                 style="background-image: url(assets/images/shapes/about-bg-shape-4-1.png);">
            </div>
            <div class="about-four__inner-bg"></div>

            <div class="container">
                <div class="row gutter-y-50">

                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/about-leader.jpg"
                                 alt="Psalm 873 speaker addressing an audience">
                            <div class="about-four__experience">
                                <h3 class="about-four__experience__year">Psalm <br>87:3</h3>
                                <p class="about-four__experience__text">Our <br>Foundation</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__content">

                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="who we are">
                                    <h6 class="sec-title__tagline">Who We Are</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Raising Lives Toward <br>
                                    the Glory God Has <br>
                                    Already Declared
                                </h3>
                            </div>

                            <p class="about-four__text">
                                Psalm 873 Charities Inc. is born from a conviction that God himself
                                has declared glorious things over people, over communities and over
                                cities. The founding scripture, Psalm 87:3, is not a passive
                                observation — it is a proclamation: <em>glorious things are spoken.</em>
                                Present tense. Active voice. Ongoing.
                            </p>

                            <!-- SVG checkmarks replace broken cleenhearts-one-icon-right -->
                            <ul class="about-four__list">
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Leadership Development &amp; Character Formation</li>
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Empowerment &amp; Dignity Restoration</li>
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Career Guidance &amp; Professional Development</li>
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Mentorship &amp; Life Coaching</li>
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Sponsorship &amp; Resource Mobilisation</li>
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Relief Material &amp; Humanitarian Aid</li>
                                <li><span class="about-four__list-icon"><?= $svg_check ?></span>Discipleship &amp; Spiritual Formation</li>
                            </ul>

                            <a href="about.php" class="cleenhearts-btn-two">More About Us</a>

                            <h4 class="about-four__text-bottom">
                                We stand behind the people we serve with the authority of our
                                mandate and the warmth of our mission.
                            </h4>

                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.about-four -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 4 — OUR PROGRAMS (7-item grid)
        █████████████████████████████████████████████████████████████ -->
        <section class="service-three section-space" id="programs" aria-label="Our programmes">
            <div class="container">

                <div class="service-three__top">
                    <div class="row gutter-y-40">
                        <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our programs">
                                    <h6 class="sec-title__tagline">Our Programs</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Seven Pathways <br>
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

                <div class="row gutter-y-40">

                    <!-- Programme 1: Leadership Development -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="service-three__item service-three__item--1" id="leadership-development">
                            <div class="service-three__icon"><?= $svg_leadership ?></div>
                            <div class="service-three__content">
                                <h3 class="service-three__title">Leadership Development</h3>
                                <p class="service-three__text">
                                    Structured programmes that build leaders of character and
                                    conviction men and women equipped to serve their communities,
                                    their families and the next generation with wisdom and integrity.
                                </p>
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
                                    Restoring confidence, dignity and capability to individuals
                                    who have faced systemic disadvantage equipping them with
                                    practical tools and a renewed sense of God-given identity.
                                </p>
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
                                    Vocational guidance, skills training, CV workshops and
                                    employment pathway support that help individuals build
                                    sustainable livelihoods aligned with their calling.
                                </p>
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
                                    Connecting emerging leaders and young people with experienced
                                    guides who speak into their lives, model integrity and walk
                                    with them through seasons of growth and transition.
                                </p>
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
                                    Delivering tangible aid food, clothing, hygiene supplies
                                    and essential goods to individuals and families in crisis,
                                    as a direct expression of love and honour in action.
                                </p>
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
                                    Faith formation, spiritual mentoring and community of
                                    practice grounded in the belief that the whole person
                                    spirit, soul and body is made for the glory of God.
                                </p>
                            </div>
                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.service-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 5 — HOW WE WORK (parallax banner)
        █████████████████████████████████████████████████████████████ -->
        <section class="how-work-one section-space" id="how-we-work" aria-label="How we work">

            <div class="how-work-one__bg cleenhearts-jarallax"
                 data-jarallax data-speed="0.3"
                 style="background-image: url(assets/images/backgrounds/how-work-bg-1-1.jpg);">
            </div>

            <div class="container">

                <div class="how-work-one__content">
                    <a href="https://drive.google.com/file/d/1d8VqNsR69ZIuZPY7JbYByBhmGXie2h2A/preview"
                       class="how-work-one__play video-popup" aria-label="Watch how we work">
                        <!-- SVG replaces broken icon-play -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                        <span></span><span></span><span></span><span></span>
                    </a>

                    <div class="sec-title sec-title--two sec-title--center">
                        <div class="sec-title__top">
                            <img src="assets/images/shapes/sec-title-s-1-1.png" alt="how it works">
                            <h6 class="sec-title__tagline sec-title--center">How It Works</h6>
                        </div>
                        <h3 class="sec-title__title">
                            We Speak Glorious Things <br>
                            Over Every Life, Then Act <br>
                            To Make It So
                        </h3>
                    </div>
                </div>

                <div class="row gutter-y-30">

                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="how-work-one__item">
                            <div class="how-work-one__item__number"></div>
                            <h3 class="how-work-one__item__title">Identify &amp; <br> Assess Need</h3>
                            <p class="how-work-one__item__text">
                                We listen deeply before we act, ensuring every programme is
                                shaped by the real needs of the communities we serve.
                            </p>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="how-work-one__item">
                            <div class="how-work-one__item__number"></div>
                            <h3 class="how-work-one__item__title">Engage &amp; <br> Deploy Resources</h3>
                            <p class="how-work-one__item__text">
                                Trained volunteers, qualified professionals and strategic partners
                                are mobilised to deliver compassionate, high-quality care.
                            </p>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="how-work-one__item">
                            <div class="how-work-one__item__number"></div>
                            <h3 class="how-work-one__item__title">Sustain &amp; <br> Measure Impact</h3>
                            <p class="how-work-one__item__text">
                                We track outcomes rigorously, publishing transparent reports so
                                every donor and partner can see the glory their generosity produces.
                            </p>
                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->

            <div class="how-work-one__shape-box">
                <img src="assets/images/shapes/how-work-shape-1-1.png" alt="" class="how-work-one__shape-one" aria-hidden="true">
                <img src="assets/images/shapes/how-work-shape-1-2.png" alt="" class="how-work-one__shape-two" aria-hidden="true">
            </div>

        </section><!-- /.how-work-one -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 6 — PROGRESS STATISTICS
        █████████████████████████████████████████████████████████████ -->
        <section class="about-info-three section-space" aria-label="Our progress in numbers">
            <div class="container">
                <div class="about-info-three__inner">

                    <div class="about-info-three__inner__bg"
                         style="background-image: url(assets/images/shapes/about-info-shape-bg-3-1.png);">
                    </div>

                    <div class="about-info-three__inner__top">
                        <div class="row gutter-y-40">
                            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                                <div class="sec-title sec-title--two">
                                    <div class="sec-title__top">
                                        <img src="assets/images/shapes/sec-title-s-1-2.png" alt="our progress">
                                        <h6 class="sec-title__tagline">Our Progress</h6>
                                    </div>
                                    <h3 class="sec-title__title">
                                        Glorious Things <br>
                                        Spoken &amp; Lived <br>
                                        In Every Community
                                    </h3>
                                </div>
                            </div>
                            <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                                <div class="about-info-three__image">
                                    <img width="516" height="254" style="max-width:100%;height:auto" src="assets/images/resources/our-progress.jpg"
                                         alt="Psalm 873 impact story">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-info-three__inner__inner">
                        <div class="row gutter-y-30">

                            <!-- Stat 1: 10K+ Lives Impacted -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="about-info-three__funfact about-info-three__funfact--1">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_lives ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="10" data-speed="1500">00</span>
                                        <span>K+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Lives Impacted</p>
                                </div>
                            </div>

                            <!-- Stat 2: 500+ Dedicated Volunteers -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-info-three__funfact about-info-three__funfact--2">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_volunteers ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="500" data-speed="1500">00</span>
                                        <span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Dedicated Volunteers</p>
                                </div>
                            </div>

                            <!-- Stat 3: 25+ Communities Served -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-info-three__funfact about-info-three__funfact--3">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_communities ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="25" data-speed="1500">00</span>
                                        <span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Communities Served</p>
                                </div>
                            </div>

                            <!-- Stat 4: 7 Active Programmes -->
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <div class="about-info-three__funfact about-info-three__funfact--4">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_programmes ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="7" data-speed="1500">0</span>
                                        <span></span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Active Programmes</p>
                                </div>
                            </div>

                        </div><!-- /.row -->
                    </div>

                </div><!-- /.about-info-three__inner -->
            </div><!-- /.container -->
        </section><!-- /.about-info-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 7 — OUR IMPACT (campaign cards with progress bars)
        █████████████████████████████████████████████████████████████ -->
        <section class="donations-four section-space" id="causes" aria-label="Our Impact">

            <div class="donations-four__bg"
                 style="background-image: url(assets/images/donations/donation-bg-4-1.png);">
            </div>

            <div class="container">

                <div class="sec-title sec-title--two sec-title--center">
                    <div class="sec-title__top">
                        <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our impact">
                        <h6 class="sec-title__tagline sec-title--center">Our Impact</h6>
                    </div>
                    <h3 class="sec-title__title">
                        Your Generosity Raises Lives <br>
                        Toward the Glory They Deserve
                    </h3>
                </div>

                <div class="row gutter-y-30">

                    <!-- Cause 1 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="donation-card-four">
                            <a href="event-details.php?id=1" class="donation-card-four__image">
                                <img width="371" height="238" style="max-width:100%;height:auto" src="assets/images/donations/donation-4-1.png" alt="Bible Quiz &amp; Prize Presentation">
                                <div class="donation-card-four__category">Education</div>
                            </a>
                            <div class="donation-card-four__content">
                                <div class="donation-card-four__show">
                                    <h3 class="donation-card-four__title"><a href="event-details.php?id=1">Bible Quiz &amp; Prize Presentation</a></h3>
                                    <p class="donation-card-four__text">On 15 August 2026, we celebrated the winners of the WAMI TNN Bible Quiz Competition with cash prizes and Psalm 873 gift bags, encouraging young people to know and love God&rsquo;s Word.</p>
                                </div>
                                <div class="donation-card-four__hover">
                                    <h3 class="donation-card-four__title"><a href="event-details.php?id=1">Bible Quiz &amp; Prize Presentation</a></h3>
                                    <a href="event-details.php?id=1" class="donation-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cause 2 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="donation-card-four">
                            <a href="event-details.php?id=3" class="donation-card-four__image">
                                <img width="371" height="238" style="max-width:100%;height:auto" src="assets/images/donations/donation-mentorship.jpg" alt="Caring for Children at Jesus Christ Mission Orphanage">
                                <div class="donation-card-four__category">Outreach</div>
                            </a>
                            <div class="donation-card-four__content">
                                <div class="donation-card-four__show">
                                    <h3 class="donation-card-four__title"><a href="event-details.php?id=3">Caring for Children at the Orphanage</a></h3>
                                    <p class="donation-card-four__text">On 5 September 2026, our team spent the day with the children at Jesus Christ Mission Orphanage, sharing gifts, laughter and encouragement.</p>
                                </div>
                                <div class="donation-card-four__hover">
                                    <h3 class="donation-card-four__title"><a href="event-details.php?id=3">Caring for Children at the Orphanage</a></h3>
                                    <a href="event-details.php?id=3" class="donation-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cause 3 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="donation-card-four">
                            <a href="event-details.php?id=3" class="donation-card-four__image">
                                <img width="371" height="238" style="max-width:100%;height:auto" src="assets/images/donations/donation-relief.jpg" alt="Food &amp; Relief Item Distribution">
                                <div class="donation-card-four__category">Relief</div>
                            </a>
                            <div class="donation-card-four__content">
                                <div class="donation-card-four__show">
                                    <h3 class="donation-card-four__title"><a href="event-details.php?id=3">Food &amp; Relief Item Distribution</a></h3>
                                    <p class="donation-card-four__text">Alongside our September outreach, we delivered food and essential supplies to Jesus Christ Mission Orphanage, meeting everyday needs with practical, tangible support.</p>
                                </div>
                                <div class="donation-card-four__hover">
                                    <h3 class="donation-card-four__title"><a href="event-details.php?id=3">Food &amp; Relief Item Distribution</a></h3>
                                    <a href="event-details.php?id=3" class="donation-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.donations-four -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 8 — TESTIMONIALS
        █████████████████████████████████████████████████████████████ -->
        <section class="testimonials-three testimonials-three--home-4 section-space"
                 id="testimonials" aria-label="Testimonials">
            <div class="container">
                <div class="row">

                    <div class="col-xl-5">
                        <div class="testimonials-three__content">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="testimonials">
                                    <h6 class="sec-title__tagline">Testimonials</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Lives Transformed by <br>
                                    the Glory God <br>
                                    Declared Over Them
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
                                            <a href="https://www.youtube.com/watch?v=REPLACE_VIDEO"
                                               class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
                                                <span class="icon-play"></span>
                                                <i class="video-button__ripple"></i>
                                            </a>
                                        </div>
                                        <div class="testimonials-card__content">
                                            <p class="testimonials-card__text">The mentorship programme at Psalm 873 Charities changed the entire direction of my life. Someone believed in me before I believed in myself and that is everything.</p>
                                            <div class="testimonials-card__info">
                                                <div class="testimonials-card__info__left">
                                                    <h4 class="testimonials-card__name">Programme Beneficiary</h4>
                                                    <span class="testimonials-card__designation">Mentorship Programme Graduate</span>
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
                                            <a href="https://www.youtube.com/watch?v=REPLACE_VIDEO"
                                               class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
                                                <span class="icon-play"></span>
                                                <i class="video-button__ripple"></i>
                                            </a>
                                        </div>
                                        <div class="testimonials-card__content">
                                            <p class="testimonials-card__text">Partnering with Psalm 873 Charities has been one of the most impactful decisions our organisation has made. They operate with honour, transparency and genuine love for the people they serve.</p>
                                            <div class="testimonials-card__info">
                                                <div class="testimonials-card__info__left">
                                                    <h4 class="testimonials-card__name">Organisational Partner</h4>
                                                    <span class="testimonials-card__designation">Strategic Partner, Discipleship Division</span>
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
             SECTION 9 — FAQ ACCORDION
        █████████████████████████████████████████████████████████████ -->
        <section class="faq-two section-space" id="faq" aria-label="Frequently asked questions">

            <div class="faq-two__bg" style="background-image: url(assets/images/shapes/faq-shape-bg-2-1.png);"></div>

            <div class="container">

                <div class="sec-title sec-title--two sec-title--center">
                    <div class="sec-title__top">
                        <img src="assets/images/shapes/sec-title-s-1-1.png" alt="FAQ">
                        <h6 class="sec-title__tagline sec-title--center">FAQ</h6>
                    </div>
                    <h3 class="sec-title__title">Questions About How <br>We Serve &amp; How You Can Help</h3>
                </div>

                <div class="row gutter-y-60 align-items-center">

                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="faq-two__image">
                            <div class="faq-two__image__inner">
                                <img width="273" height="498" style="max-width:100%;height:auto" src="assets/images/faq/faq-outreach-1.jpg" alt="Psalm 873 community work">
                            </div>
                            <div class="faq-two__image__inner">
                                <img width="273" height="498" style="max-width:100%;height:auto" src="assets/images/faq/faq-outreach-2.jpg" alt="Psalm 873 outreach team">
                            </div>
                            <div class="faq-two__image__border"></div>
                        </div>
                    </div>

                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="cleenhearts-accordion" data-grp-name="cleenhearts-accordion">

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>What is Psalm 873 Charities Inc.?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Psalm 873 Charities Inc. is a faith-based non-profit organisation rooted in Psalm 87:3 the declaration that glorious things are spoken over every city and every life. We work through seven programme pillars; Leadership Development, Empowerment, Career, Mentorship, Sponsorship, Relief Material and Discipleship to raise lives toward the glory God has already declared over them.</p></div></div>
                            </div>

                            <div class="accordion active">
                                <div class="accordion-title">
                                    <h4>How can I donate or support the work?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>You can give a one-time or recurring donation through our secure donation page. Every gift however large or small directly funds our seven programme pillars. You can also sponsor a specific cause such as a mentorship cohort, a relief material drive or a leadership development retreat.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>How do I become a volunteer?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Complete the volunteer application on our website. We welcome people with skills in leadership training, career counselling, mentoring, discipleship facilitation, logistics and communications. All volunteers go through an orientation that aligns them with our brand values of compassion, authority and dignity.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>How are donations used and reported?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>We publish transparent annual impact reports detailing how every dollar is allocated across our seven programme areas. Accountability is a core expression of our Ruler archetype: we operate with institutional credibility and do not take the trust of our donors lightly.</p></div></div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>Can organisations partner with Psalm 873?</h4>
                                    <div class="accordion-title__icon"><span class="icon-up-right-arrow"></span></div>
                                </div>
                                <div class="accordion-content"><div class="inner"><p>Yes. We welcome strategic partnerships with churches, corporations, educational institutions, government bodies and community organisations. Contact us to discuss how our mandates can align for greater community impact across any of our seven programme pillars.</p></div></div>
                            </div>

                        </div><!-- /.cleenhearts-accordion -->
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.faq-two -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 10 — LATEST NEWS CAROUSEL
        █████████████████████████████████████████████████████████████ -->
        <section class="blog-four section-space-top" id="news" aria-label="Latest news and stories">
            <div class="container">

                <div class="blog-four__top">
                    <div class="row gutter-y-40 align-items-center">
                        <div class="col-md-9">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="latest news">
                                    <h6 class="sec-title__tagline">Events</h6>
                                </div>
                                <h3 class="sec-title__title">Stories of Glory <br>From the Field</h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="blog-four__custome-navs"></div>
                        </div>
                    </div>
                </div>

                <div class="blog-four__carousel cleenhearts-owl__carousel cleenhearts-owl__carousel--basic-nav owl-theme owl-carousel"
                     data-owl-options='{
                         "items": 1, "margin": 30, "smartSpeed": 700, "loop": true, "autoplay": 6000,
                         "nav": true, "navContainer": ".blog-four__custome-navs", "dots": false,
                         "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"],
                         "responsive": {"0":{"items":1,"margin":20},"575":{"items":1,"margin":30},"768":{"items":2,"margin":30},"992":{"items":3,"margin":30},"1200":{"items":3,"margin":30}}
                     }'>

                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="340" height="280" style="max-width:100%;height:auto" src="assets/images/events/event-christmas-streets.jpg" alt="Compassion Hits the Streets">
                                <a href="event-details.php?id=4" class="blog-card-five__image__link"><span class="sr-only">Compassion Hits the Streets</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">Upcoming Event</a></li>
                                    <li><a href="events-grid.php">Outreach</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="event-details.php?id=4">Compassion Hits the Streets</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="event-details.php?id=4" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">24</span>
                                        <span class="blog-card-five__date__month">Dec</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="340" height="280" style="max-width:100%;height:auto" src="assets/images/events/event-quiz.jpg" alt="Bible Quiz &amp; Prize Presentation">
                                <a href="event-details.php?id=1" class="blog-card-five__image__link"><span class="sr-only">Bible Quiz &amp; Prize Presentation</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">by Psalm 873 Team</a></li>
                                    <li><a href="events-grid.php">Education</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="event-details.php?id=1">Bible Quiz &amp; Prize Presentation</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="event-details.php?id=1" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">15</span>
                                        <span class="blog-card-five__date__month">Aug</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="340" height="280" style="max-width:100%;height:auto" src="assets/images/events/event-school.jpg" alt="Ronk New Age School Giveback">
                                <a href="event-details.php?id=2" class="blog-card-five__image__link"><span class="sr-only">Ronk New Age School Giveback</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">by Psalm 873 Team</a></li>
                                    <li><a href="events-grid.php">Outreach</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="event-details.php?id=2">Ronk New Age School Giveback</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="event-details.php?id=2" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">18</span>
                                        <span class="blog-card-five__date__month">Aug</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="340" height="280" style="max-width:100%;height:auto" src="assets/images/events/event-orphanage.jpg" alt="Jesus Christ Mission Orphanage Outreach">
                                <a href="event-details.php?id=3" class="blog-card-five__image__link"><span class="sr-only">Jesus Christ Mission Orphanage Outreach</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">by Psalm 873 Team</a></li>
                                    <li><a href="events-grid.php">Outreach</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="event-details.php?id=3">Jesus Christ Mission Orphanage Outreach</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="event-details.php?id=3" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">05</span>
                                        <span class="blog-card-five__date__month">Sep</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    </div><!-- /.blog-four__carousel -->
            </div><!-- /.container -->
        </section><!-- /.blog-four -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 11 — PARTNER / SPONSOR LOGOS
        █████████████████████████████████████████████████████████████ 
        <div class="client-carousel client-carousel--home-4" aria-label="Our partners and supporters">
            <div class="container">
                <div class="client-carousel__one cleenhearts-owl__carousel cleenhearts-owl__carousel--basic-nav owl-theme owl-carousel"
                     data-owl-options='{
                         "items": 5, "margin": 65, "smartSpeed": 700, "loop": true, "autoplay": 6000,
                         "nav": true, "dots": false,
                         "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"],
                         "responsive": {"0":{"items":2,"margin":50},"360":{"items":3,"margin":40},"575":{"items":4,"margin":40},"768":{"items":4,"margin":80},"992":{"items":5,"margin":100},"1200":{"items":6,"margin":134}}
                     }'>

                    <div class="client-carousel__item">
                        <img src="assets/images/resources/brand-1-1.png" alt="Partner" class="client-carousel__item__img">
                        <img src="assets/images/resources/brand-1-13.png" alt="Partner" class="client-carousel__item__hover-img">
                    </div>
                    <div class="client-carousel__item">
                        <img src="assets/images/resources/brand-1-2.png" alt="Partner" class="client-carousel__item__img">
                        <img src="assets/images/resources/brand-1-14.png" alt="Partner" class="client-carousel__item__hover-img">
                    </div>
                    <div class="client-carousel__item">
                        <img src="assets/images/resources/brand-1-3.png" alt="Partner" class="client-carousel__item__img">
                        <img src="assets/images/resources/brand-1-15.png" alt="Partner" class="client-carousel__item__hover-img">
                    </div>
                    <div class="client-carousel__item">
                        <img src="assets/images/resources/brand-1-4.png" alt="Partner" class="client-carousel__item__img">
                        <img src="assets/images/resources/brand-1-16.png" alt="Partner" class="client-carousel__item__hover-img">
                    </div>
                    <div class="client-carousel__item">
                        <img src="assets/images/resources/brand-1-5.png" alt="Partner" class="client-carousel__item__img">
                        <img src="assets/images/resources/brand-1-17.png" alt="Partner" class="client-carousel__item__hover-img">
                    </div>
                    <div class="client-carousel__item">
                        <img src="assets/images/resources/brand-1-6.png" alt="Partner" class="client-carousel__item__img">
                        <img src="assets/images/resources/brand-1-18.png" alt="Partner" class="client-carousel__item__hover-img">
                    </div> -->

                </div><!-- /.client-carousel__one -->
            </div><!-- /.container -->
        </div><!-- /.client-carousel -->

<?php include 'includes/footer.php'; ?>