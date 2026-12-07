<?php
/**
 * programs-relief.php — Relief & Humanitarian Aid Programme
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Relief & Humanitarian Aid';
$pageDescription = 'When crisis strikes, love shows up. Our Relief programme delivers practical help with dignity to individuals and families facing hardship.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Relief & Humanitarian Aid</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Relief</li>
                </ul>
            </div>
        </section>

        <!-- HERO -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Love in Action</h6>
                            <h3 class="sec-title__title">
                                In hard times, practical <br> help
                                speaks louder than words.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Crisis does not wait for perfect plans. When people face loss, displacement, or sudden need, we respond with what matters most: food, clothing, shelter, and hope.
                        </p>
                        <p class="about-four__text">
                            Our Relief programme is built on a simple belief: everyone deserves to be treated with dignity, especially when life is hardest. We do not just give aid. We walk alongside.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=relief" class="cleenhearts-btn-two">Support Relief Efforts</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/programs/relief.jpg" alt="Relief distribution">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHAT WE PROVIDE -->
        <section class="service-three section-space-top" aria-label="What we provide">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">Practical help, delivered with care</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Essential Supplies</h4>
                                <p class="service-three__text">
                                    Food packages, clean water, hygiene kits, and clothing distributed with respect and care.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Emergency Response</h4>
                                <p class="service-three__text">
                                    Rapid support for families affected by disaster, displacement, or sudden loss.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Community Partnerships</h4>
                                <p class="service-three__text">
                                    Working with local leaders to ensure help reaches those who need it most, in ways that honor their dignity.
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
                                Want to help bring hope in hard times?<br>
                                We would love to partner with you.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=relief" class="cleenhearts-btn-two">Get Involved</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>