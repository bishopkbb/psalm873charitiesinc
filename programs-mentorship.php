<?php
/**
 * programs-mentorship.php — Mentorship Programme
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Mentorship';
$pageDescription = 'Walk alongside someone who believes in your potential. Our Mentorship programme connects emerging leaders with experienced guides for growth that lasts.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Mentorship</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Mentorship</li>
                </ul>
            </div>
        </section>

        <!-- HERO -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Walk Together</h6>
                            <h3 class="sec-title__title">
                                Great leaders are not made alone.<br>
                                They are walked with.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Sometimes the difference between potential and purpose is someone who sees you clearly and speaks truth into your journey.
                        </p>
                        <p class="about-four__text">
                            Our Mentorship programme pairs you with experienced leaders who have navigated similar paths. This is not about having all the answers. It is about asking better questions together.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=mentorship" class="cleenhearts-btn-two">Find a Mentor</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/programs/mentorship-team.jpg" alt="Mentor and mentee in conversation">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section class="service-three section-space-top" aria-label="How mentorship works">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">How it works</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">We listen first</h4>
                                <p class="service-three__text">
                                    Before matching, we take time to understand your goals, your story, and what you hope to gain from a mentoring relationship.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Thoughtful pairing</h4>
                                <p class="service-three__text">
                                    We match based on values, experience, and personality not just credentials. Chemistry matters.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Structure with flexibility</h4>
                                <p class="service-three__text">
                                    Monthly meetings, guided conversations, and room for your relationship to grow in its own way.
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
                                Ready to be walked with?<br>
                                Or to walk with someone else?
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=mentorship" class="cleenhearts-btn-two">Start the Conversation</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>