<?php
/**
 * programs-discipleship.php — Discipleship Programme
 * Psalm 873 Charities Inc.
 */

$pageTitle       = 'Discipleship';
$pageDescription = 'Grow in faith, purpose, and community. Our Discipleship programme nurtures the whole person through spiritual formation, scripture, and authentic relationship.';
$root            = '';

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Discipleship</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Discipleship</li>
                </ul>
            </div>
        </section>

        <!-- HERO -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Grow in Faith</h6>
                            <h3 class="sec-title__title">
                                Faith is not a solo journey.<br>
                                It is lived in community.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            Discipleship is more than learning about faith. It is living it out together, asking honest questions, and growing in love for God and others.
                        </p>
                        <p class="about-four__text">
                            Our Discipleship programme creates space for scripture, prayer, and real conversation. No perfect answers required. Just open hearts and a willingness to grow.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=discipleship" class="cleenhearts-btn-two">Join a Group</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/programs/discipleship-group.jpg" alt="Discipleship group gathering">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHAT TO EXPECT -->
        <section class="service-three section-space-top" aria-label="What to expect">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">What to expect</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Small Group Community</h4>
                                <p class="service-three__text">
                                    Meet regularly with a small group for study, prayer, and authentic connection.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Scripture & Reflection</h4>
                                <p class="service-three__text">
                                    Explore the Bible together with space to ask questions and apply truth to daily life.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">Practical Faith</h4>
                                <p class="service-three__text">
                                    Discover how faith shapes how we live, serve, and love others in tangible ways.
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
                                Ready to grow in faith with others?<br>
                                We have a place for you.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=discipleship" class="cleenhearts-btn-two">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>