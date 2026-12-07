<?php
/**
 * programs-career.php — Career & Livelihood Programme
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Career & Livelihood';
$pageDescription = 'Build skills, find opportunity, and create a sustainable future. Our Career programme helps you turn potential into purpose—and purpose into provision.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Career & Livelihood</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Career</li>
                </ul>
            </div>
        </section>

        <!-- HERO -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Work with Purpose</h6>
                            <h3 class="sec-title__title">
                                Your skills matter.<br>
                                Your work can change lives.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Whether you're starting out, switching paths, or building something new your career is more than a paycheck. It's a platform for impact.
                        </p>
                        <p class="about-four__text">
                            We help you develop real world skills, connect with opportunities, and align your work with your values. Because when you thrive, your community thrives too.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=career" class="cleenhearts-btn-two">Explore Opportunities</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/about/career-training-team.jpg" alt="Career training session">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHAT WE OFFER -->
        <section class="service-three section-space-top" aria-label="What we offer">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">Practical support for your journey</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Skills Training</h4>
                                <p class="service-three__text">
                                    From digital literacy to vocational trades learn in-demand skills that open doors and build confidence.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Career Guidance</h4>
                                <p class="service-three__text">
                                    Resume help, interview prep, and personalized coaching to help you present your best self.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Opportunity Connections</h4>
                                <p class="service-three__text">
                                    We partner with employers and entrepreneurs to create pathways to meaningful work and sustainable income.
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
                                Ready to build your future?<br>
                                Let's get to work.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=career" class="cleenhearts-btn-two">Get Started</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>