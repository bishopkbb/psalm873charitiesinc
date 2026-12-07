<?php
/**
 * programs-sponsorship.php — Sponsorship Programme
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Sponsorship';
$pageDescription = 'Your generosity opens doors. Our Sponsorship programme connects compassionate partners with individuals ready to grow through education, training, and development.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Sponsorship</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Sponsorship</li>
                </ul>
            </div>
        </section>

        <!-- HERO -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Invest in Potential</h6>
                            <h3 class="sec-title__title">
                                Sometimes all someone needs<br>
                                is someone who believes.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Talent is everywhere. Opportunity is not. Sponsorship bridges that gap.
                        </p>
                        <p class="about-four__text">
                            When you sponsor someone through Psalm 873 Charities, you are not just funding a course or covering fees. You are saying, I see your potential, and I am willing to walk with you as you grow.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=sponsorship" class="cleenhearts-btn-two">Become a Sponsor</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/sponsorship-team.jpg" alt="Sponsorship impact">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHAT SPONSORSHIP COVERS -->
        <section class="service-three section-space-top" aria-label="What sponsorship covers">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">Your support makes this possible</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Education & Training</h4>
                                <p class="service-three__text">
                                    Tuition, materials, and access to courses that build real skills for real life.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Personal Development</h4>
                                <p class="service-three__text">
                                    Coaching, resources, and opportunities that help people grow in confidence and character.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Ongoing Support</h4>
                                <p class="service-three__text">
                                    Check-ins, encouragement, and connection to a community that celebrates progress.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="join-one" aria-label="Take the next step">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Ready to invest in someone's future?<br>
                                Let us show you how.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=sponsorship" class="cleenhearts-btn-two">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>