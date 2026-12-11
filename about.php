<?php
/**
 * about.php — About Us Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'About Us';
$pageDescription = 'Learn about Psalm 873 Charities Inc. — Our mission, vision, mandate, team, and the story behind raising lives toward the glory God has declared.';
$root            = '';

include 'includes/header.php';

// ─────────────────────────────────────────────────────────────────────────────
// SVG ICON LIBRARY (Consistent with index.php)
// All icons use currentColor — they inherit whatever colour the parent sets.
// ─────────────────────────────────────────────────────────────────────────────

// Checkmark tick for lists
$svg_check = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

// Our Vision — crown with rays
$svg_vision = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.4 7.2-6-4.8-6 4.8 2.4-7.2-6-4.8h7.6z"/><path d="M12 2v4"/><path d="M12 16v6"/><path d="M2 12h4"/><path d="M18 12h4"/></svg>';

// Our Mission — hands holding heart
$svg_mission = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08v0c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.18 0l2.68 2.68"/></svg>';

// Our Mandate — shield with cross
$svg_mandate = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>';

// Values icons
$svg_compassion = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>';
$svg_integrity = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>';
$svg_dignity = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20v-1a8 8 0 0 1 16 0v1"/></svg>';
$svg_faith = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20"/><path d="M5 9h14"/><path d="M2 15h20"/></svg>';
$svg_service = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
$svg_excellence = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';

// Impact stat icons
$svg_lives = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
$svg_volunteers = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>';
$svg_communities = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>';
$svg_programmes = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER — BREADCRUMB
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">About Us</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>About Us</li>
                </ul>
            </div>
        </section><!-- /.page-header -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 1 — HERO / WHO WE ARE
        █████████████████████████████████████████████████████████████ -->
        <section class="about-four section-space" aria-label="Who we are">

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

                            <a href="<?= $root ?>partner.php" class="cleenhearts-btn-two">Partner with Us</a>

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
             SECTION 2 — OUR STORY / JOURNEY
        █████████████████████████████████████████████████████████████ -->
        <section class="story-one section-space" aria-label="Our story">
            <div class="container">
                <div class="row gutter-y-50 align-items-center">

                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="story-one__image">
                            <img width="571" height="446" style="max-width:100%;height:auto" src="assets/images/story/story-leader.jpg"
                                 alt="Psalm 873 speaker sharing the founding vision">
                        </div>
                    </div>

                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="story-one__content">

                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our story">
                                    <h6 class="sec-title__tagline">Our Story</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    From Scripture to Service: <br>
                                    A Journey of Faith in Action
                                </h3>
                            </div>

                            <p class="story-one__text story-one__text--one">
                                Psalm 873 Charities Inc. began with a simple yet profound question: 
                                <em>"If God has already spoken glorious things over every life, 
                                how do we help people hear, believe, and live into that declaration?"</em>
                            </p>

                            <p class="story-one__text">
                                Founded by a coalition of faith leaders, community developers, and 
                                social entrepreneurs, our organisation was established to bridge the 
                                gap between spiritual truth and tangible transformation. We believe 
                                that faith without works is dead and that works without faith lack 
                                eternal purpose.
                            </p>

                            <div class="story-one__divider"></div>

                            <p class="story-one__text">
                                Today, we operate across multiple communities, delivering seven 
                                integrated programmes that address the whole person: spirit, soul, 
                                and body. Every initiative is rooted in Psalm 87:3 and driven by 
                                the conviction that every human being carries inherent dignity 
                                and divine purpose.
                            </p>

                            <div class="volunteer-profile">
                                <div class="volunteer-profile__inner">
                                   <!-- <img src="assets/images/resources/volunteer-profile-1-1.jpg" 
                                         alt="Founder" 
                                         class="volunteer-profile__image"> -->
                                    <div> 
                                        <h4 class="volunteer-profile__name">Pastor Gbenga Cogi</h4>
                                        <p class="volunteer-profile__designation">Founder &amp; Executive Director</p>
                                    </div>
                                </div>
                               <!-- <div class="volunteer-profile__signature">
                                    <img src="assets/images/resources/signature-1.png" 
                                         alt="Signature" 
                                         style="max-width: 120px;">
                                </div> -->
                            </div>

                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.story-one -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 3 — CORE PILLARS (Vision, Mission, Mandate)
        █████████████████████████████████████████████████████████████ -->
        <section class="service-two section-space" aria-label="Our core pillars">
            <div class="container">
                <div class="service-two__inner">

                    <div class="service-two__bg"
                         style="background-image: url(assets/images/shapes/service-shape-2-1.png);">
                    </div>

                    <div class="sec-title sec-title--two sec-title--center" style="margin-bottom: 50px;">
                        <div class="sec-title__top">
                            <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our pillars">
                            <h6 class="sec-title__tagline sec-title--center">Our Foundation</h6>
                        </div>
                        <h3 class="sec-title__title">
                            Vision, Mission &amp; Mandate <br>
                            Guiding Every Decision We Make
                        </h3>
                    </div>

                    <div class="row gutter-y-50">

                        <!-- Pillar 1: Our Vision -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp"
                             data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="service-two__item">
                                <div class="service-two__icon">
                                    <?= $svg_vision?>
                                </div>
                                <h3 class="service-two__title">Our Vision</h3>
                                <p class="service-two__text">
                                    To see lives and communities transformed by God's Glory, 
                                    where dignity is restored, hope is renewed, and every life reflects
                                    the glorious purposes spoken over them. 
                                </p>
                            </div>
                        </div>

                        <!-- Pillar 2: Our Mission -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp"
                             data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="service-two__item">
                                <div class="service-two__icon">
                                    <?= $svg_mission ?>
                                </div>
                                <h3 class="service-two__title">Our Mission</h3>
                                <p class="service-two__text">
                                    To make God's glory visible through love in action, 
                                    uplifting individuals, strengthening communities, and meeting real needs
                                    with compassion and lasting care.
                                </p>
                            </div>
                        </div>

                        <!-- Pillar 3: Our Mandate -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp"
                             data-wow-duration="1500ms" data-wow-delay="400ms">
                            <div class="service-two__item">
                                <div class="service-two__icon">
                                    <?= $svg_mandate ?>
                                </div>
                                <h3 class="service-two__title">Our Mandate</h3>
                                <p class="service-two__text">
                                    To serve with compassion and integrity,
                                    restoring dignity, nurturing hope, and building inclusive communities
                                    where faith is expressed through meaningful service.
                                </p>
                            </div>
                        </div>

                    </div><!-- /.row -->
                </div><!-- /.service-two__inner -->
            </div><!-- /.container -->
        </section><!-- /.service-two -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 4 — OUR VALUES
        █████████████████████████████████████████████████████████████ -->
        <section class="about-info-three section-space" aria-label="Our values">
            <div class="container">
                <div class="about-info-three__inner">

                    <div class="about-info-three__inner__bg"
                         style="background-image: url(assets/images/shapes/about-info-shape-bg-3-1.png);">
                    </div>

                    <div class="about-info-three__inner__top">
                        <div class="sec-title sec-title--two sec-title--center">
                            <div class="sec-title__top">
                                <img src="assets/images/shapes/sec-title-s-1-2.png" alt="our values">
                                <h6 class="sec-title__tagline sec-title--center">Our Values</h6>
                            </div>
                            <h3 class="sec-title__title">
                                The Principles That <br>
                                Shape Our Culture &amp; Work
                            </h3>
                        </div>
                    </div>

                    <div class="about-info-three__inner__inner">
                        <div class="row gutter-y-30">

                            <!-- Value 1: Compassion -->
                            <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="about-info-three__funfact about-info-three__funfact--1">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_compassion ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title">Compassion</h3>
                                    <p class="about-info-three__funfact__text">We see people as God sees them — worthy of love, dignity, and investment.</p>
                                </div>
                            </div>

                            <!-- Value 2: Integrity -->
                            <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-info-three__funfact about-info-three__funfact--2">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_integrity ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title">Integrity</h3>
                                    <p class="about-info-three__funfact__text">We operate with transparency, accountability, and unwavering ethical standards.</p>
                                </div>
                            </div>

                            <!-- Value 3: Dignity -->
                            <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-info-three__funfact about-info-three__funfact--3">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_dignity ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title">Dignity</h3>
                                    <p class="about-info-three__funfact__text">We honour the inherent worth of every person, regardless of circumstance.</p>
                                </div>
                            </div>

                            <!-- Value 4: Faith -->
                            <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="about-info-three__funfact about-info-three__funfact--4">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_faith ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title">Faith</h3>
                                    <p class="about-info-three__funfact__text">We trust God's promises and act in confidence that He completes what He begins.</p>
                                </div>
                            </div>

                            <!-- Value 5: Service -->
                            <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-info-three__funfact about-info-three__funfact--5">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_service ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title">Service</h3>
                                    <p class="about-info-three__funfact__text">We lead by serving, putting the needs of others before our own ambitions.</p>
                                </div>
                            </div>

                            <!-- Value 6: Excellence -->
                            <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-info-three__funfact about-info-three__funfact--6">
                                    <div class="about-info-three__funfact__icon">
                                        <?= $svg_excellence ?>
                                    </div>
                                    <h3 class="about-info-three__funfact__title">Excellence</h3>
                                    <p class="about-info-three__funfact__text">We pursue excellence in all we do, offering our best as worship to God.</p>
                                </div>
                            </div>

                        </div><!-- /.row -->
                    </div>

                </div><!-- /.about-info-three__inner -->
            </div><!-- /.container -->
        </section><!-- /.about-info-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 5 — PROGRESS STATISTICS
        █████████████████████████████████████████████████████████████ -->
        <section class="about-info-three section-space" aria-label="Our progress in numbers" style="background-color: var(--cleenhearts-white, #fff);">
            <div class="container">
                <div class="about-info-three__inner" style="background-color: var(--cleenhearts-orange, #E76100);">

                    <div class="about-info-three__inner__bg"
                         style="background-image: url(assets/images/shapes/about-info-shape-bg-3-1.png);">
                    </div>

                    <div class="about-info-three__inner__top">
                        <div class="row gutter-y-40">
                            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                                <div class="sec-title sec-title--two">
                                    <div class="sec-title__top">
                                        <img src="assets/images/shapes/sec-title-s-1-2.png" alt="our impact">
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
                                    <img width="516" height="254" style="max-width:100%;height:auto" src="assets/images/resources/our-progress-about.jpg"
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
             SECTION 6 — OUR TEAM / LEADERSHIP
        █████████████████████████████████████████████████████████████ -->
       <!---- <section class="team-two section-space" aria-label="Our leadership team">
            <div class="container">

                <div class="sec-title sec-title--two sec-title--center">
                    <div class="sec-title__top">
                        <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our team">
                        <h6 class="sec-title__tagline sec-title--center">Our Team</h6>
                    </div>
                    <h3 class="sec-title__title">
                        Leaders Who Serve With <br>
                        Heart, Wisdom &amp; Integrity
                    </h3>
                </div>

                <div class="row gutter-y-40">

                    <!-- Team Member 1 
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="team-two__card">
                            <div class="team-two__card__image">
                                <img src="assets/images/team/team-2-1.jpg" alt="Dr. Elizabeth Adebayo">
                                <div class="team-two__card__shape"></div>
                            </div>
                            <div class="team-two__card__info">
                                <div class="team-two__card__social">
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                </div>
                                <h4 class="team-two__card__name">Dr. Elizabeth Adebayo</h4>
                                <p class="team-two__card__designation">Founder &amp; Executive Director</p>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 2 
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="team-two__card">
                            <div class="team-two__card__image">
                                <img src="assets/images/team/team-2-2.jpg" alt="Rev. Michael Okonkwo">
                                <div class="team-two__card__shape"></div>
                            </div>
                            <div class="team-two__card__info">
                                <div class="team-two__card__social">
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                </div>
                                <h4 class="team-two__card__name">Rev. Michael Okonkwo</h4>
                                <p class="team-two__card__designation">Director of Programmes</p>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 3 
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="team-two__card">
                            <div class="team-two__card__image">
                                <img src="assets/images/team/team-2-3.jpg" alt="Grace Nwosu">
                                <div class="team-two__card__shape"></div>
                            </div>
                            <div class="team-two__card__info">
                                <div class="team-two__card__social">
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                </div>
                                <h4 class="team-two__card__name">Grace Nwosu</h4>
                                <p class="team-two__card__designation">Head of Community Development</p>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 4 
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="team-two__card">
                            <div class="team-two__card__image">
                                <img src="assets/images/team/team-2-4.jpg" alt="David Chukwu">
                                <div class="team-two__card__shape"></div>
                            </div>
                            <div class="team-two__card__info">
                                <div class="team-two__card__social">
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                </div>
                                <h4 class="team-two__card__name">David Chukwu</h4>
                                <p class="team-two__card__designation">Finance &amp; Operations Lead</p>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 5 
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="team-two__card">
                            <div class="team-two__card__image">
                                <img src="assets/images/team/team-2-5.jpg" alt="Sarah Ibrahim">
                                <div class="team-two__card__shape"></div>
                            </div>
                            <div class="team-two__card__info">
                                <div class="team-two__card__social">
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                </div>
                                <h4 class="team-two__card__name">Sarah Ibrahim</h4>
                                <p class="team-two__card__designation">Head of Discipleship</p>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 6 
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="team-two__card">
                            <div class="team-two__card__image">
                                <img src="assets/images/team/team-2-6.jpg" alt="James Okafor">
                                <div class="team-two__card__shape"></div>
                            </div>
                            <div class="team-two__card__info">
                                <div class="team-two__card__social">
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                </div>
                                <h4 class="team-two__card__name">James Okafor</h4>
                                <p class="team-two__card__designation">Volunteer Coordinator</p>
                            </div>
                        </div>
                    </div>

                </div><!-- /.row 

                <div style="text-align: center; margin-top: 40px;">
                    <a href="<?= $root ?>team.php" class="cleenhearts-btn-two">View Full Team</a>
                </div>

            </div><!-- /.container -->
        </section><!-- /.team-two --> 


        <!-- ████████████████████████████████████████████████████████
             SECTION 7 — TESTIMONIALS
        █████████████████████████████████████████████████████████████ 
        <section class="testimonials-three testimonials-three--home-4 section-space"
                 aria-label="Testimonials about us">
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
                                    What People Say <br>
                                    About Walking <br>
                                    With Us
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

                                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="400ms">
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
                                            <p class="testimonials-card__text">As a volunteer, I've seen firsthand how Psalm 873 Charities transforms not just communities, but the volunteers themselves. We grow as we give.</p>
                                            <div class="testimonials-card__info">
                                                <div class="testimonials-card__info__left">
                                                    <h4 class="testimonials-card__name">Community Volunteer</h4>
                                                    <span class="testimonials-card__designation">3 Years of Service</span>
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
             SECTION 8 — CTA / GET INVOLVED
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Get involved">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">

                        <div class="col-lg-7">
                            <h2 class="join-one__title">
                                Ready to Be Part of <br>
                                Something Glorious?
                            </h2>
                        </div>

                        <div class="col-lg-5">
                            <div class="join-one__box">
                              <!--  <div class="volunteer-group">
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                        <img src="assets/images/resources/volunteer-1-1.jpg" 
                                             alt="Volunteer" 
                                             class="volunteer-group__image">
                                    </a>
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                        <img src="assets/images/resources/volunteer-1-2.jpg" 
                                             alt="Volunteer" 
                                             class="volunteer-group__image">
                                    </a>
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                        <img src="assets/images/resources/volunteer-1-3.jpg" 
                                             alt="Volunteer" 
                                             class="volunteer-group__image">
                                    </a>
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__total">+500</a>
                                </div> -->
                                <span class="volunteer-group__title">Join Our Volunteers</span>
                                <a href="<?= $root ?>volunteer.php" class="cleenhearts-btn-two">Apply Now</a>
                            </div>
                        </div>

                    </div><!-- /.row -->
                </div><!-- /.join-one__inner -->
            </div><!-- /.container -->
        </section><!-- /.join-one -->

<?php include 'includes/footer.php'; ?>