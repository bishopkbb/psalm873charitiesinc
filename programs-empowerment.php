<?php
/**
 * programs-empowerment.php — Empowerment Programme
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Empowerment';
$pageDescription = 'Rediscover your worth, reclaim your voice, and step into the life you were meant to live. Our Empowerment programme walks with you toward freedom, confidence, and purpose.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Empowerment</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Empowerment</li>
                </ul>
            </div>
        </section>

        <!-- HERO -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Your Story Matters</h6>
                            <h3 class="sec-title__title">
                                You are not broken.<br>
                                You are becoming.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Life can leave marks on our confidence, our dreams, our sense of worth. But those marks don't define your future.
                        </p>
                        <p class="about-four__text">
                            Our Empowerment programme is a safe space to heal, grow, and rediscover the strength you've always had. No judgment. Just grace, truth, and practical steps forward.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=empowerment" class="cleenhearts-btn-two">Begin Your Journey</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/programs/empowerment.jpg" alt="Empowerment session">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KEY AREAS -->
        <section class="service-three section-space-top" aria-label="What we focus on">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">Where growth happens</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Self-Worth & Identity</h4>
                                <p class="service-three__text">
                                    Unpack the stories you've believed about yourself and replace them with truth that sets you free.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Life Skills</h4>
                                <p class="service-three__text">
                                    Practical tools for communication, boundaries, decision-making, and resilience so you can navigate life with confidence.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Community & Belonging</h4>
                                <p class="service-three__text">
                                    You don't have to walk alone. Connect with others who understand, encourage, and celebrate your progress.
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
                                Your voice matters.<br>
                                Your future is waiting.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=empowerment" class="cleenhearts-btn-two">Let's Talk</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>