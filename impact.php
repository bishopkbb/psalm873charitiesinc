<?php
/**
 * impacts.php — Impacts Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Our Impacts';
$pageDescription = 'See the transformative impact of Psalm 873 Charities Inc. — Real stories of lives changed, communities strengthened, and hope restored through our programmes.';
$root            = '';

include 'includes/header.php';

// SVG Icons
$svg_arrow = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>';
$svg_heart = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>';
$svg_people = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
$svg_community = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>';
$svg_programme = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER — BREADCRUMB
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Our Impacts</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Impacts</li>
                </ul>
            </div>
        </section><!-- /.page-header -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 1 — IMPACTS INTRO
        █████████████████████████████████████████████████████████████ -->
        <section class="about-four section-space" aria-label="Our impact overview">
            <div class="about-four__bg" style="background-image: url(assets/images/shapes/about-bg-shape-4-1.png);"></div>
            <div class="about-four__inner-bg"></div>

            <div class="container">
                <div class="row gutter-y-50">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/impact-gathering.jpg" alt="Psalm 873 community gathered together">
                            <div class="about-four__experience">
                                <h3 class="about-four__experience__year">10K+</h3>
                                <p class="about-four__experience__text">Lives<br>Transformed</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__content">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="our impact">
                                    <h6 class="sec-title__tagline">Our Impact</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Glorious Things <br>
                                    Made Visible <br>
                                    Through Action
                                </h3>
                            </div>

                            <p class="about-four__text">
                                At Psalm 873 Charities Inc., we believe that glorious things are not just spoken
                                they are lived. Our impact is measured not only in numbers but in transformed lives, 
                                strengthened families, and empowered communities.
                            </p>

                            <p class="about-four__text">
                                Through our seven integrated programmes, we have witnessed the power of faith in action 
                                to restore dignity, ignite hope, and create lasting change. These stories represent 
                                real people, real struggles, and real victories all rooted in the truth that God 
                                has already declared glorious things over them.
                            </p>

                            <div class="volunteer-profile">
                                <div class="volunteer-profile__inner">
                                    <img src="assets/images/resources/volunteer-profile-1-1.jpg" alt="Impact Director" class="volunteer-profile__image">
                                    <div>
                                        <h4 class="volunteer-profile__name">Gbenga Cogi </h4>
                                        <p class="volunteer-profile__designation">Executive Director</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /.about-four -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 2 — IMPACT STATISTICS
        █████████████████████████████████████████████████████████████ -->
        <section class="about-info-three section-space" aria-label="Impact statistics" style="background-color: var(--cleenhearts-white, #fff);">
            <div class="container">
                <div class="about-info-three__inner" style="background-color: var(--cleenhearts-orange, #E76100);">
                    <div class="about-info-three__inner__bg" style="background-image: url(assets/images/shapes/about-info-shape-bg-3-1.png);"></div>

                    <div class="about-info-three__inner__top">
                        <div class="sec-title sec-title--two sec-title--center">
                            <div class="sec-title__top">
                                <img src="assets/images/shapes/sec-title-s-1-2.png" alt="impact stats">
                                <h6 class="sec-title__tagline sec-title--center" style="color: white;">By the Numbers</h6>
                            </div>
                            <h3 class="sec-title__title" style="color: white;">
                                Measuring Change <br>
                                That Lasts
                            </h3>
                        </div>
                    </div>

                    <div class="about-info-three__inner__inner">
                        <div class="row gutter-y-30">
                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="about-info-three__funfact about-info-three__funfact--1">
                                    <div class="about-info-three__funfact__icon"><?= $svg_people ?></div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="10" data-speed="1500">00</span><span>K+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Lives Impacted</p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-info-three__funfact about-info-three__funfact--2">
                                    <div class="about-info-three__funfact__icon"><?= $svg_community ?></div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="25" data-speed="1500">0</span><span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Communities Served</p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-info-three__funfact about-info-three__funfact--3">
                                    <div class="about-info-three__funfact__icon"><?= $svg_programme ?></div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="7" data-speed="1500">0</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Active Programmes</p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <div class="about-info-three__funfact about-info-three__funfact--4">
                                    <div class="about-info-three__funfact__icon"><?= $svg_heart ?></div>
                                    <h3 class="about-info-three__funfact__title count-box">
                                        <span class="count-text" data-stop="850" data-speed="1500">00</span><span>+</span>
                                    </h3>
                                    <p class="about-info-three__funfact__text">Success Stories</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /.about-info-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 3 — IMPACT CATEGORIES
        █████████████████████████████████████████████████████████████ -->
        <section class="service-three section-space" aria-label="Impact categories">
            <div class="container">
                <div class="service-three__top">
                    <div class="row gutter-y-40">
                        <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="impact areas">
                                    <h6 class="sec-title__tagline">Impact Areas</h6>
                                </div>
                                <h3 class="sec-title__title">
                                    Where We See <br>
                                    Glory Manifested
                                </h3>
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                            <div class="service-three__image">
                                <img width="571" height="196" style="max-width:100%;height:auto" src="assets/images/services/service-impact-areas.jpg" alt="Impact areas">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row gutter-y-40">
                    <!-- Category 1: Leadership -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="service-three__item service-three__item--1">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-leadership.php">Leadership Development</a></h3>
                                <p class="service-three__text">
                                    Raising leaders of character who serve with integrity, vision and compassion 
                                    — transforming families, workplaces and communities.
                                </p>
                                <a href="<?= $root ?>programs-leadership.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Category 2: Empowerment -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item service-three__item--2">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="4" r="2"/><path d="M12 8v6"/><path d="M8 10l-2 4"/><path d="M16 10l2 4"/><path d="M10 14l-1.5 5"/><path d="M14 14l1.5 5"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-empowerment.php">Empowerment</a></h3>
                                <p class="service-three__text">
                                    Restoring dignity and self-worth to individuals who have faced systemic 
                                    disadvantage — equipping them with tools and renewed identity.
                                </p>
                                <a href="<?= $root ?>programs-empowerment.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Category 3: Career -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12" y2="12"/><path d="M2 12h20"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-career.php">Career & Livelihood</a></h3>
                                <p class="service-three__text">
                                    Creating sustainable livelihoods through vocational training, career guidance 
                                    and employment support — building economic independence.
                                </p>
                                <a href="<?= $root ?>programs-career.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Category 4: Mentorship -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="service-three__item">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-mentorship.php">Mentorship</a></h3>
                                <p class="service-three__text">
                                    Connecting emerging leaders with experienced guides who speak into their lives, 
                                    model integrity and walk with them through growth.
                                </p>
                                <a href="<?= $root ?>programs-mentorship.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Category 5: Sponsorship -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="service-three__item">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-sponsorship.php">Sponsorship</a></h3>
                                <p class="service-three__text">
                                    Mobilising resources to fund education, training and development — 
                                    making transformation accessible to all regardless of means.
                                </p>
                                <a href="<?= $root ?>programs-sponsorship.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Category 6: Relief -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-relief.php">Relief & Humanitarian Aid</a></h3>
                                <p class="service-three__text">
                                    Delivering tangible aid to individuals and families in crisis — 
                                    expressing love and honour through practical care.
                                </p>
                                <a href="<?= $root ?>programs-relief.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Category 7: Discipleship -->
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><line x1="12" y1="6" x2="12" y2="16"/><path d="M8 10h8"/></svg>
                            </div>
                            <div class="service-three__content">
                                <h3 class="service-three__title"><a href="<?= $root ?>programs-discipleship.php">Discipleship</a></h3>
                                <p class="service-three__text">
                                    Faith formation and spiritual mentoring — nurturing the whole person 
                                    (spirit, soul and body) for the glory of God.
                                </p>
                                <a href="<?= $root ?>programs-discipleship.php" class="cleenhearts-btn-two">View Impact <?= $svg_arrow ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /.service-three -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 4 — FEATURED IMPACT STORIES
        █████████████████████████████████████████████████████████████ -->
        <section class="blog-four section-space-top" aria-label="Featured impact stories">
            <div class="container">
                <div class="blog-four__top">
                    <div class="row gutter-y-40 align-items-center">
                        <div class="col-md-9">
                            <div class="sec-title sec-title--two">
                                <div class="sec-title__top">
                                    <img src="assets/images/shapes/sec-title-s-1-1.png" alt="impact stories">
                                    <h6 class="sec-title__tagline">Impact Stories</h6>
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

                    <!-- Story 1 -->
                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="371" height="238" style="max-width:100%;height:auto" src="assets/images/donations/leadership-story.png" alt="Leadership transformation story">
                                <a href="<?= $root ?>programs-leadership.php" class="blog-card-five__image__link"><span class="sr-only">Read story</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">Leadership</a></li>
                                    <li><a href="#">Transformation</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="<?= $root ?>programs-leadership.php">From Unemployed to Community Leader</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="<?= $root ?>programs-leadership.php" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">15</span>
                                        <span class="blog-card-five__date__month">Mar</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Story 2 -->
                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="371" height="238" style="max-width:100%;height:auto" src="assets/images/donations/mentorship-story.png" alt="Mentorship success story">
                                <a href="<?= $root ?>programs-mentorship.php" class="blog-card-five__image__link"><span class="sr-only">Read story</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">Mentorship</a></li>
                                    <li><a href="#">Youth</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="<?= $root ?>programs-mentorship.php">Mentorship Changed My Life Direction</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="<?= $root ?>programs-mentorship.php" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">02</span>
                                        <span class="blog-card-five__date__month">Apr</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Story 3 -->
                    <div class="item">
                        <div class="blog-card-five">
                            <div class="blog-card-five__image">
                                <img width="371" height="238" style="max-width:100%;height:auto" src="assets/images/donations/donation-relief-supplies.jpg" alt="Relief aid impact">
                                <a href="<?= $root ?>programs-relief.php" class="blog-card-five__image__link"><span class="sr-only">Read story</span></a>
                            </div>
                            <div class="blog-card-five__content">
                                <ul class="blog-card-five__meta list-unstyled">
                                    <li><a href="#">Relief</a></li>
                                    <li><a href="#">Community</a></li>
                                </ul>
                                <h3 class="blog-card-five__title"><a href="<?= $root ?>programs-relief.php">Relief Drive Restored Hope to 500 Families</a></h3>
                                <div class="blog-card-five__inner">
                                    <a href="<?= $root ?>programs-relief.php" class="blog-card-five__btn" aria-label="Read more"><span class="icon-duble-arrow"></span></a>
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">07</span>
                                        <span class="blog-card-five__date__month">Apr</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /.blog-four__carousel -->
            </div><!-- /.container -->
        </section><!-- /.blog-four -->


        <!-- ████████████████████████████████████████████████████████
             SECTION 5 — TESTIMONIALS
        █████████████████████████████████████████████████████████████ -->
        <section class="testimonials-three testimonials-three--home-4 section-space" aria-label="Impact testimonials">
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
                                            <a href="#" class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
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
                                            <a href="#" class="testimonials-card__video video-button video-popup" aria-label="Watch video testimonial">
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
             SECTION 6 — CTA
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Get involved">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Ready to Be Part of <br>
                                Something Glorious?
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <div class="volunteer-group">
                                    <!--  <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                        <img src="assets/images/resources/volunteer-1-1.jpg" alt="Volunteer" class="volunteer-group__image">
                                    </a>
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                        <img src="assets/images/resources/volunteer-1-2.jpg" alt="Volunteer" class="volunteer-group__image">
                                    </a>
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__link">
                                        <img src="assets/images/resources/volunteer-1-3.jpg" alt="Volunteer" class="volunteer-group__image">
                                    </a> -->
                                    <a href="<?= $root ?>volunteer.php" class="volunteer-group__total">+500</a>
                                </div>
                                <span class="volunteer-group__title" style="color: white;">Join Our Volunteers</span>
                                <a href="<?= $root ?>volunteer.php" class="cleenhearts-btn-two">Apply Now</a>
                            </div>
                        </div>
                    </div><!-- /.row -->
                </div><!-- /.join-one__inner -->
            </div><!-- /.container -->
        </section><!-- /.join-one -->

<?php include 'includes/footer.php'; ?>