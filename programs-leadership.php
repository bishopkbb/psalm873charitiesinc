<?php
/**
 * programs-leadership.php — Leadership & Development Programme
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Leadership & Development';
$pageDescription = 'Grow into a leader of character and conviction. Our Leadership & Development programme equips you with the wisdom, skills, and heart to serve your community with integrity.';
$root            = '';

include 'includes/header.php';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Leadership & Development</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>programs.php">Programmes</a></li>
                    <li>Leadership</li>
                </ul>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             HERO — Human-centered intro
        █████████████████████████████████████████████████████████████ -->
        <section class="about-four section-space" aria-label="Programme introduction">
            <div class="container">
                <div class="row align-items-center gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two">
                            <h6 class="sec-title__tagline">Grow Your Influence</h6>
                            <h3 class="sec-title__title">
                                Leaders aren't born.<br>
                                They're built with purpose.
                            </h3>
                        </div>
                        <p class="about-four__text">
                            You have a voice. You have vision. What if you had the confidence, clarity, and character to lead with both?
                        </p>
                        <p class="about-four__text">
                            Our Leadership & Development programme isn't about titles it's about transformation. We walk alongside emerging leaders to strengthen their character, sharpen their skills, and deepen their commitment to serving others.
                        </p>
                        <a href="<?= $root ?>contact.php?programme=leadership" class="cleenhearts-btn-two">Start Your Journey</a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="about-four__image">
                            <img width="541" height="640" style="max-width:100%;height:auto" src="assets/images/programs/leadership-team.jpg" alt="Leaders developing together">
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             WHO IT'S FOR — Clear, relatable audience
        █████████████████████████████████████████████████████████████ -->
        <section class="service-three section-space-top" aria-label="Who this programme is for">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">This is for you if…</h3>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">You're early in your journey</h4>
                                <p class="service-three__text">
                                    Whether you're a student, young professional, or community volunteer you sense a calling to lead but aren't sure where to start.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">You lead but want to grow deeper</h4>
                                <p class="service-three__text">
                                    You're already in a leadership role church, workplace, or community—and you want to lead with more wisdom, humility, and impact.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">You believe leadership is service</h4>
                                <p class="service-three__text">
                                    You don't want power for power's sake. You want to lift others up, create space for voices that matter, and leave things better than you found them.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             WHAT YOU'LL GAIN — Benefit-focused, not feature-focused
        █████████████████████████████████████████████████████████████ -->
        <section class="about-info-three section-space" aria-label="What you'll gain" style="background-color: var(--cleenhearts-white, #fff);">
            <div class="container">
                <div class="about-info-three__inner" style="background-color: var(--cleenhearts-purple, #965995);">
                    <div class="sec-title sec-title--two sec-title--center">
                        <h6 class="sec-title__tagline" style="color: white;">What You'll Gain</h6>
                        <h3 class="sec-title__title" style="color: white;">
                            Tools for the journey,<br>
                            not just a certificate.
                        </h3>
                    </div>

                    <div class="row gutter-y-30">
                        <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms">
                            <div class="about-info-three__funfact">
                                <h4 class="about-info-three__funfact__title">Clarity of Purpose</h4>
                                <p class="about-info-three__funfact__text" style="color: white;">
                                    Discover your unique strengths and how they fit into the bigger picture of serving your community.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="about-info-three__funfact">
                                <h4 class="about-info-three__funfact__title">Practical Skills</h4>
                                <p class="about-info-three__funfact__text" style="color: white;">
                                    Learn communication, decision making, and team building skills you can use immediately in any context.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="about-info-three__funfact">
                                <h4 class="about-info-three__funfact__title">A Supportive Community</h4>
                                <p class="about-info-three__funfact__text" style="color: white;">
                                    Connect with peers and mentors who challenge you, cheer for you, and walk with you long after the programme ends.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                            <div class="about-info-three__funfact">
                                <h4 class="about-info-three__funfact__title">Rooted in Values</h4>
                                <p class="about-info-three__funfact__text" style="color: white;">
                                    Ground your leadership in integrity, compassion, and faith so your influence lasts and lifts others up.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             HOW IT WORKS — Simple, transparent, no jargon
        █████████████████████████████████████████████████████████████ -->
        <section class="service-three section-space" aria-label="How the programme works">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h3 class="sec-title__title" style="margin-bottom: 40px;">How it works</h3>
                        <p class="about-four__text">
                            We keep it simple, practical, and personal. No overwhelming theory just real growth, step by step.
                        </p>
                    </div>
                </div>

                <div class="row gutter-y-40">
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">1. Start with a conversation</h4>
                                <p class="service-three__text">
                                    We'll chat about your goals, your story, and what leadership means to you. No pressure just listening.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">2. Learn by doing</h4>
                                <p class="service-three__text">
                                    Through workshops, real-world projects, and guided reflection, you'll practice leadership in safe, supportive spaces.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">3. Grow with mentors</h4>
                                <p class="service-three__text">
                                    You'll be paired with experienced leaders who've walked this path people who ask good questions and celebrate your wins.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="service-three__item">
                            <div class="service-three__content">
                                <h4 class="service-three__title">4. Step into your next chapter</h4>
                                <p class="service-three__text">
                                    Whether that's leading a team, starting an initiative, or simply showing up with more confidence you'll be ready.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 50px;">
                    <a href="<?= $root ?>contact.php?programme=leadership" class="cleenhearts-btn-two">Apply Now</a>
                    <p style="margin-top: 15px; font-size: 14px; color: var(--cleenhearts-text);">
                        Questions? <a href="mailto:info@psalm873charitiesinc.org" style="color: var(--cleenhearts-purple);">We're here to help.</a>
                    </p>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             FINAL CTA — Warm invitation, not a hard sell
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Take the next step">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Ready to lead with purpose?<br>
                                Let's talk.
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php?programme=leadership" class="cleenhearts-btn-two">Start the Conversation</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>