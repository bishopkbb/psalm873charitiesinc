<?php
/**
 * header.php — Global Header Include
 * Psalm 873 Charities Inc.
 *
 * @version 1.2  — Fixed logo visibility: removed mobile-nav__logo
 *                 dual-class from desktop header div. The invert
 *                 filter in psalm873-brand.css §MOBILE only targets
 *                 .mobile-nav__content .mobile-nav__logo img so the
 *                 desktop logo is never affected.
 */

$pageTitle       = $pageTitle       ?? 'Home';
$pageDescription = $pageDescription ?? 'Psalm 873 Charities Inc. — Leading with Compassion, Serving in Love & Honor. Raising communities through development, education, healthcare and faith.';
$bodyClass       = $bodyClass       ?? 'custom-cursor';
$root            = $root            ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Page Title -->
    <title><?= htmlspecialchars($pageTitle) ?> | Psalm 873 Charities Inc.</title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>" />

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $root ?>assets/images/favicons/favicon.png" />
    <link rel="icon" type="image/png" sizes="32x32"  href="<?= $root ?>assets/images/favicons/favicon.png" />
    <link rel="icon" type="image/png" sizes="16x16"  href="<?= $root ?>assets/images/favicons/favicon.png" />
    <link rel="manifest" href="<?= $root ?>assets/images/favicons/site.webmanifest" />

    <!-- Google Fonts (unchanged from template) -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Castoro&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Schoolbell&display=swap" rel="stylesheet">

    <!-- Vendor CSS (paths preserved exactly from template) -->
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/bootstrap-select/bootstrap-select.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/animate/animate.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/jquery-ui/jquery-ui.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/jarallax/jarallax.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/nouislider/nouislider.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/nouislider/nouislider.pips.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/tiny-slider/tiny-slider.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/cleenhearts-icons/style.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/swiper/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/owl-carousel/css/owl.theme.default.min.css" />

    <!-- Template CSS (preserved exactly) -->
    <link rel="stylesheet" href="<?= $root ?>assets/css/cleenhearts.css" />
    <link rel="stylesheet" href="<?= $root ?>assets/vendors/cleenhearts-one-icons/style.css">
    <link rel="stylesheet" href="<?= $root ?>assets/css/color-1.css">

    <!-- Brand override — must load LAST so it wins the cascade -->
    <link rel="stylesheet" href="<?= $root ?>assets/css/psalm873-brand.css">

    <!-- ─────────────────────────────────────────────────────────────
         TOPBAR HEIGHT SYNC — ResizeObserver
         Measures .topbar-one on load and every resize/font-change,
         writes the exact pixel height to --p873-topbar-h on :root.
         body { padding-top: var(--p873-topbar-h) } in the CSS then
         keeps all content flush below the fixed topbar automatically.
         Runs inline so there is zero flash before first paint.
    ──────────────────────────────────────────────────────────────── -->
    <script>
    (function () {
        function syncTopbarHeight() {
            var topbar = document.querySelector('.topbar-one');
            if (!topbar) return;
            var h = topbar.getBoundingClientRect().height || topbar.offsetHeight;
            document.documentElement.style.setProperty('--p873-topbar-h', h + 'px');
        }
        document.addEventListener('DOMContentLoaded', function () {
            syncTopbarHeight();
            if (typeof ResizeObserver !== 'undefined') {
                var ro = new ResizeObserver(syncTopbarHeight);
                var topbar = document.querySelector('.topbar-one');
                if (topbar) ro.observe(topbar);
            } else {
                window.addEventListener('resize', syncTopbarHeight);
            }
        });
        window.addEventListener('load', syncTopbarHeight);
    })();
    </script>

</head>

<body class="<?= htmlspecialchars($bodyClass) ?>">

    <!-- Template cursor elements — required for custom-cursor JS -->
    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!-- Page preloader -->
    <div class="preloader">
        <div class="preloader__image"
             style="background-image: url(<?= $root ?>assets/images/loader.png);">
        </div>
    </div><!-- /.preloader -->

    <div class="page-wrapper">

        <!-- ══════════════════════════════════════════════════════════
             TOPBAR — Brand name + contact strip + social links
             Height is measured by ResizeObserver and written to
             --p873-topbar-h, which body padding-top consumes.
        ═══════════════════════════════════════════════════════════════ -->
        <div class="topbar-one topbar-four">
            <div class="container-fluid">
                <div class="topbar-one__inner">

                    <!-- Brand name — left anchor -->
                    <a href="<?= $root ?>index.php"
                       class="topbar-one__brand"
                       aria-label="Psalm 873 Charities Inc. — Home">
                        <span class="topbar-one__brand__psalm">PSALM</span>
                        <span class="topbar-one__brand__number">873</span>
                        <span class="topbar-one__brand__charities">Charities Inc.</span>
                    </a><!-- /.topbar-one__brand -->

                    <!-- Contact details -->
                    <ul class="list-unstyled topbar-one__info">
                        <li class="topbar-one__info__item">
                            <span class="topbar-one__info__icon icon-location"></span>
                            26790 E Arbor Dr Aurora CO 80016
                        </li>
                        <li class="topbar-one__info__item">
                            <span class="topbar-one__info__icon icon-phone"></span>
                            <a href="tel:+17209847561">+1 720 984 7561</a>
                        </li>
                        <li class="topbar-one__info__item">
                            <span class="topbar-one__info__icon icon-envelope"></span>
                            <a href="mailto:info@psalm873charities.org">info@psalm873charities.org</a>
                        </li>
                    </ul><!-- /.topbar-one__info -->

                    <!-- Social media links -->
                    <div class="topbar-one__right">
                        <div class="social-link topbar-one__social">
                            <a href="https://facebook.com/"
                               aria-label="Follow Psalm 873 Charities on Facebook">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="https://twitter.com/"
                               aria-label="Follow Psalm 873 Charities on Twitter">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                                <span class="sr-only">Twitter</span>
                            </a>
                            <a href="https://linkedin.com/"
                               aria-label="Connect with Psalm 873 Charities on LinkedIn">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                <span class="sr-only">LinkedIn</span>
                            </a>
                            <a href="https://youtube.com/"
                               aria-label="Psalm 873 Charities on YouTube">
                                <i class="fab fa-youtube" aria-hidden="true"></i>
                                <span class="sr-only">YouTube</span>
                            </a>
                        </div><!-- /.topbar-one__social -->
                    </div><!-- /.topbar-one__right -->

                </div><!-- /.topbar-one__inner -->
            </div><!-- /.container-fluid -->
        </div><!-- /.topbar-one -->

        <!-- ══════════════════════════════════════════════════════════
             MAIN HEADER — Sticky navigation
             ─────────────────────────────────────────────────────────
             KEY FIX: The logo div carries ONLY .main-header__logo.
             It must NOT also carry .mobile-nav__logo because
             psalm873-brand.css targets .mobile-nav__logo img with
             filter:brightness(0) invert(1) — a rule meant only for
             the dark slide-in panel. Adding it here made the logo
             white on the white header and invisible.

             The mobile slide-in panel's logo is rendered separately
             inside .mobile-nav__content below (in footer.php).
        ═══════════════════════════════════════════════════════════════ -->
        <header class="main-header main-header-four">
            <div class="container-fluid">
                <div class="main-header__inner">

                    <!-- ─── Logo — desktop header only ───────────────
                         Class: main-header__logo ONLY.
                         Do NOT add mobile-nav__logo here.
                    ──────────────────────────────────────────────── -->
                    <div class="main-header__logo">
                        <a href="<?= $root ?>index.php"
                           aria-label="Psalm 873 Charities Inc. — Home">
                            <img src="<?= $root ?>assets/images/logo-dark-2.png"
                                 alt="Psalm 873 Charities Inc."
                                 width="161">
                        </a>
                    </div><!-- /.main-header__logo -->

                    <!-- ─── Right side: Nav + action buttons ──────── -->
                    <div class="main-header__right">

                        <!-- Primary Navigation (hidden below 1200px by CSS) -->
                        <nav class="main-header__nav main-menu main-menu--four"
                             aria-label="Main Navigation">
                            <ul class="main-menu__list">

                                <li>
                                    <a href="<?= $root ?>index.php">Home</a>
                                </li>

                                <li>
                                    <a href="<?= $root ?>about.php">About Us</a>
                                </li>

                                <!-- Programs — 7-pillar dropdown -->
                                <li class="dropdown">
                                    <a href="<?= $root ?>our-programs.php">Programs</a>
                                    <ul>
                                        <li>
                                            <a href="<?= $root ?>programs-leadership.php#leadership-development">
                                                Leadership &amp; Development
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= $root ?>programs-empowerment.php#empowerment">
                                                Empowerment
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= $root ?>programs-career.php#career">
                                                Career
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= $root ?>programs-mentorship.php#mentorship">
                                                Mentorship
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= $root ?>programs-sponsorship.php#sponsorship">
                                                Sponsorship
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= $root ?>programs-relief.php#relief-material">
                                                Relief Material
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= $root ?>programs-discipleship.php#discipleship">
                                                Discipleship
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <a href="<?= $root ?>impact.php">Impacts</a>
                                </li>

                                <li>
                                    <a href="<?= $root ?>gallery.php">Gallery</a>
                                </li>

                                <!-- Get Involved dropdown -->
                                <li class="dropdown">
                                    <a href="<?= $root ?>get-involved.php">Get Involved</a>
                                    <ul>
                                        <li><a href="<?= $root ?>donate.php">Give a Donation</a></li>
                                        <li><a href="<?= $root ?>volunteer.php">Become a Volunteer</a></li>
                                        <li><a href="<?= $root ?>partner.php">Partner With Us</a></li>
                                    </ul>
                                </li>

                                <!-- Events dropdown -->
                                <li class="dropdown">
                                    <a href="<?= $root ?>events-grid.php">Events</a>
                                    <ul>
                                        <li><a href="<?= $root ?>event-details.php">Upcoming Events</a></li>
                                        <li><a href="<?= $root ?>events-list.php">Events Calendar</a></li>
                                    </ul>
                                </li>

                                <li>
                                    <a href="<?= $root ?>contact.php">Contact Us</a>
                                </li>

                            </ul>
                        </nav><!-- /.main-header__nav -->

                        <!-- Mobile hamburger — toggled by Cleenhearts JS -->
                        <div class="mobile-nav__btn mobile-nav__toggler"
                             aria-label="Open mobile navigation"
                             role="button"
                             tabindex="0">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- /.mobile-nav__toggler -->

                        <!-- Search icon -->
                        <a href="#"
                           class="main-header__search search-toggler"
                           aria-label="Open search">
                            <span class="icon-search"></span>
                        </a><!-- /.main-header__search -->

                        <!-- Donate CTA -->
                        <a href="<?= $root ?>donate.php" class="main-header__btn">
                            <span class="main-header__btn__icon cleenhearts-one-icon-paper-plane"></span>
                            Donate Now
                        </a><!-- /.main-header__btn -->

                    </div><!-- /.main-header__right -->

                </div><!-- /.main-header__inner -->
            </div><!-- /.container-fluid -->
        </header><!-- /.main-header -->