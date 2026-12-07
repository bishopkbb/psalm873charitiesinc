<?php
/**
 * footer.php — Global Footer Include
 * Psalm 873 Charities Inc.
 *
 * @version 1.1
 *  - Mobile nav logo: changed .logo-box → .mobile-nav__logo so CSS
 *    sizing rules actually reach the <img> element.
 *  - Donate Now CTA added at the bottom of the mobile nav panel.
 *    The header button is hidden on mobile via CSS so it only appears
 *    inside the panel on small screens.
 */

$root = $root ?? '';
?>

        <!-- ══════════════════════════════════════════════════════════
             MAIN FOOTER
        ═══════════════════════════════════════════════════════════════ -->
        <footer class="footer-four">

            <div class="footer-four__bg"
                 style="background-image: url('<?= $root ?>assets/images/backgrounds/footer-bg-4-1.jpg');">
            </div>

            <div class="container">

                <!-- Footer top: logo + contact strip -->
                <div class="footer-four__top">
                    <div class="row gutter-y-40 align-items-center">

                        <div class="col-xl-3">
                            <div class="footer-four__logo">
                                <a href="<?= $root ?>index.php"
                                   aria-label="Psalm 873 Charities Inc. — Home">
                                    <img src="<?= $root ?>assets/images/logo-dark-2.png"
                                         alt="Psalm 873 Charities Inc."
                                         width="161">
                                </a>
                            </div>
                        </div>

                        <div class="col-xl-9">
                            <div class="footer-four__info">

                                <div class="footer-four__info__item">
                                    <div class="footer-four__info__icon">
                                        <span class="icon-location"></span>
                                    </div>
                                    <a href="https://maps.google.com/?q=26790+E+Arbor+Dr+Aurora+CO+80016"
                                       class="footer-four__info__text"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        26790 E Arbor Dr Aurora CO 80016
                                    </a>
                                </div>

                                <div class="footer-four__info__item">
                                    <div class="footer-four__info__icon">
                                        <span class="icon-phone"></span>
                                    </div>
                                    <a href="tel:+17209847561" class="footer-four__info__text">
                                        +1 720 984 7561
                                    </a>
                                </div>

                                <div class="footer-four__info__item">
                                    <div class="footer-four__info__icon">
                                        <span class="icon-envelope"></span>
                                    </div>
                                    <a href="mailto:info@psalm873charitiesinc.org"
                                       class="footer-four__info__text">
                                        info@psalm873charitiesinc.org
                                    </a>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer widget columns -->
                <div class="row gutter-y-40">

                    <!-- Widget 1: About -->
                    <div class="col-xl-3 col-lg-12 col-md-8 wow fadeInUp"
                         data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="footer-widget footer-widget--about">
                            <h2 class="footer-widget__title">About Psalm 873</h2>
                            <p class="footer-widget__about-text">
                                Born from the conviction of Psalm 87:3 — that glorious things are
                                spoken over every city and every life. We raise communities through
                                Leadership, Empowerment, Career, Mentorship, Sponsorship, Relief
                                and Discipleship.
                            </p>
                            <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">
                                Contact Us
                                <span class="icon-paper-plane"></span>
                            </a>
                        </div>
                    </div>

                    <!-- Widget 2: Quick Links -->
                    <div class="col-xl-3 col-lg-3 col-md-4 wow fadeInUp"
                         data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="footer-widget footer-widget--links">
                            <h2 class="footer-widget__title">Quick Links</h2>
                            <ul class="list-unstyled footer-widget__links">
                                <li><a href="<?= $root ?>about.php">About Us</a></li>
                                <li><a href="<?= $root ?>our-programs.php">Our Programs</a></li>
                                <li><a href="<?= $root ?>donate.php">Give a Donation</a></li>
                                <li><a href="<?= $root ?>volunteer.php">Become a Volunteer</a></li>
                                <li><a href="<?= $root ?>events-grid.php">Events</a></li>
                                <li><a href="<?= $root ?>contact.php">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Widget 3: Newsletter -->
                    <div class="col-xl-3 col-lg-5 col-md-7 wow fadeInUp"
                         data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="footer-widget footer-widget--subscribe">
                            <h2 class="footer-widget__title">Stay Connected</h2>
                            <div class="footer-widget__subscribe">
                                <p class="footer-widget__subscribe__text">
                                    Receive updates on our programmes, events and impact stories.
                                </p>
                                <form action="mail-handler.php"
                                      method="post"
                                      class="footer-widget__subscribe__form p873-ajax-form"
                                      id="footerNewsletterForm"
                                      novalidate
                                      data-no-mailchimp="true">
                                    <input type="hidden" name="form_type" value="Newsletter">
                                    <input type="hidden" name="source"    value="Footer">
                                    <div class="footer-widget__subscribe__form__inner">
                                        <input type="email"
                                               name="email"
                                               id="footer-subscribe"
                                               placeholder="Your email address"
                                               aria-label="Email address for newsletter">
                                        <button type="submit" aria-label="Subscribe" id="footerNewsletterBtn">
                                            <span class="p873-btn-icon"><span class="icon-paper-plane"></span></span>
                                            <span class="p873-btn-spinner" style="display:none;">&#8230;</span>
                                        </button>
                                    </div>
                                </form>
                                <div id="footerNewsletterResponse" style="display:none; margin-top:10px; font-size:13px; padding:8px 12px; border-radius:6px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Widget 4: Gallery -->
                    <div class="col-xl-3 col-lg-4 col-md-5 wow fadeInUp"
                         data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="footer-widget footer-widget--gallery">
                            <h2 class="footer-widget__title">Our Gallery</h2>
                            <div class="footer-widget__gallery">
                                <a href="<?= $root ?>gallery.php" class="footer-widget__gallery__link">
                                    <img src="<?= $root ?>assets/images/gallery/footer-widget-gallery-img-7.png"
                                         alt="Psalm 873 Community Work">
                                    <span class="footer-widget__gallery__icon icon-plus"></span>
                                </a>
                                <a href="<?= $root ?>gallery.php" class="footer-widget__gallery__link">
                                    <img src="<?= $root ?>assets/images/gallery/footer-widget-gallery-img-8.png"
                                         alt="Psalm 873 Education Programme">
                                    <span class="footer-widget__gallery__icon icon-plus"></span>
                                </a>
                                <a href="<?= $root ?>gallery.php" class="footer-widget__gallery__link">
                                    <img src="<?= $root ?>assets/images/gallery/footer-widget-gallery-img-9.png"
                                         alt="Psalm 873 Healthcare Outreach">
                                    <span class="footer-widget__gallery__icon icon-plus"></span>
                                </a>
                                <a href="<?= $root ?>gallery.php" class="footer-widget__gallery__link">
                                    <img src="<?= $root ?>assets/images/gallery/footer-widget-gallery-img-10.png"
                                         alt="Psalm 873 Faith Community">
                                    <span class="footer-widget__gallery__icon icon-plus"></span>
                                </a>
                                <a href="<?= $root ?>gallery.php" class="footer-widget__gallery__link">
                                    <img src="<?= $root ?>assets/images/gallery/footer-widget-gallery-img-11.png"
                                         alt="Psalm 873 Volunteers">
                                    <span class="footer-widget__gallery__icon icon-plus"></span>
                                </a>
                                <a href="<?= $root ?>gallery.php" class="footer-widget__gallery__link">
                                    <img src="<?= $root ?>assets/images/gallery/footer-widget-gallery-img-12.png"
                                         alt="Psalm 873 Events">
                                    <span class="footer-widget__gallery__icon icon-plus"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Copyright bar -->
            <div class="footer-four__bottom">
                <div class="container">
                    <div class="footer-four__bottom__inner">
                        <p class="footer-four__copyright">
                            &copy; Copyright <span class="dynamic-year"></span>
                            Psalm 873 Charities Inc. All Rights Reserved.
                            <span style="display:block; font-size:0.8em; margin-top:4px;">
                                "Glorious things are spoken of you, O city of God" — Psalm 87:3
                            </span>
                        </p>
                        <div class="footer-four__social">
                            <a href="https://www.facebook.com/share/197Jb1spKN/?mibextid=wwXIfr" aria-label="Facebook">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="https://www.tiktok.com/@psalm873charities?_r=1&amp;_t=ZS-9A0DL438AmS" aria-label="TikTok">
                                <i class="fab fa-tiktok" aria-hidden="true"></i>
                                <span class="sr-only">TikTok</span>
                            </a>
                            <a href="https://www.instagram.com/psalm873charities?stkn=MTJ5Y2R5YTcxZjZlMA==" aria-label="Instagram">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                                <span class="sr-only">Instagram</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </footer><!-- /.footer-four -->

    </div><!-- /.page-wrapper -->


    <!-- ══════════════════════════════════════════════════════════════
         MOBILE NAV — Slide-in panel
         ─────────────────────────────────────────────────────────────
         LOGO FIX: wrapper class changed from .logo-box → .mobile-nav__logo
         Every CSS sizing rule targets .mobile-nav__logo img, so the old
         .logo-box wrapper meant the img never received those rules and
         collapsed to zero. This single class rename fixes the logo.

         DONATE CTA: Added at the bottom of the panel above contact info.
         The header .main-header__btn is hidden on mobile via CSS so the
         button only appears here on small screens.
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>

        <div class="mobile-nav__content">

            <!-- ── Panel header: light logo + close button ─────────
                 Uses logo-light.png (the white version) which is designed
                 for dark backgrounds — no CSS filter inversion needed.
                 Wrapped in .mobile-nav__logo so CSS rules reach the img.
            ──────────────────────────────────────────────────────── -->
            <div class="mobile-nav__content__header">

                <div class="mobile-nav__logo">
                    <a href="<?= $root ?>index.php"
                       aria-label="Psalm 873 Charities Inc. — Home">
                        <img src="<?= $root ?>assets/images/logo-dark-2.png"
                             alt="Psalm 873 Charities Inc."
                             width="155">
                    </a>
                </div><!-- /.mobile-nav__logo -->

                <span class="mobile-nav__close mobile-nav__toggler"
                      aria-label="Close navigation"
                      role="button"
                      tabindex="0">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </span>

            </div><!-- /.mobile-nav__content__header -->

            <!-- ── Nav list — Cleenhearts JS clones desktop nav here ── -->
            <div class="mobile-nav__container"></div>

            <!-- ── Donate Now CTA — bottom of panel on mobile ──────────
                 This is the primary give CTA on mobile. The matching
                 button in .main-header__btn is hidden below 1200px via
                 CSS (.mobile-donate-hide) so it only appears here.
            ──────────────────────────────────────────────────────── -->
            <div class="mobile-nav__donate">
                <a href="<?= $root ?>donate.php"
                   class="mobile-nav__donate__btn"
                   aria-label="Donate to Psalm 873 Charities">
                    <i class="fas fa-heart" aria-hidden="true"></i>
                    Donate Now
                </a>
            </div><!-- /.mobile-nav__donate -->

            <!-- ── Contact details ── -->
            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                    26790 E Arbor Dr Aurora CO 80016
                </li>
                <li>
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <a href="mailto:info@psalm873charitiesinc.org">
                        info@psalm873charitiesinc.org
                    </a>
                </li>
                <li>
                    <i class="fas fa-phone-alt" aria-hidden="true"></i>
                    <a href="tel:+17209847561">+1 720 984 7561</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->

            <!-- ── Social icons ── -->
            <div class="mobile-nav__social">
                <a href="https://www.facebook.com/share/197Jb1spKN/?mibextid=wwXIfr" aria-label="Facebook">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    <span class="sr-only">Facebook</span>
                </a>
                <a href="https://www.tiktok.com/@psalm873charities?_r=1&amp;_t=ZS-9A0DL438AmS" aria-label="TikTok">
                    <i class="fab fa-tiktok" aria-hidden="true"></i>
                    <span class="sr-only">TikTok</span>
                </a>
                <a href="https://www.instagram.com/psalm873charities?stkn=MTJ5Y2R5YTcxZjZlMA==" aria-label="Instagram">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                    <span class="sr-only">Instagram</span>
                </a>
            </div><!-- /.mobile-nav__social -->

        </div><!-- /.mobile-nav__content -->
    </div><!-- /.mobile-nav__wrapper -->


    <!-- ══════════════════════════════════════════════════════════════
         SEARCH POPUP
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="search-popup search-popup--two">
        <div class="search-popup__overlay search-toggler"></div>
        <div class="search-popup__content">
            <form role="search" method="get" class="search-popup__form" action="#">
                <input type="text"
                       id="search-input"
                       placeholder="Search Psalm 873 Charities..."
                       aria-label="Search" />
                <button type="submit" aria-label="Submit search" class="cleenhearts-btn">
                    <span><i class="icon-search"></i></span>
                </button>
            </form>
        </div>
    </div><!-- /.search-popup -->


    <!-- ══════════════════════════════════════════════════════════════
         SCROLL TO TOP
    ═══════════════════════════════════════════════════════════════════ -->
    <a href="#"
       data-target="html"
       class="scroll-to-target scroll-to-top scroll-to-top--two"
       aria-label="Scroll back to top">
        <span class="scroll-to-top__text">back top</span>
        <span class="scroll-to-top__wrapper">
            <span class="scroll-to-top__inner"></span>
        </span>
    </a>


    <!-- ══════════════════════════════════════════════════════════════
         OFF-CANVAS SIDEBAR
    ═══════════════════════════════════════════════════════════════════ -->
    <aside class="sidebar-one" aria-label="Information sidebar">
        <div class="sidebar-one__overlay sidebar-btn__toggler"></div>
        <div class="sidebar-one__content">

            <span class="sidebar-one__close sidebar-btn__toggler" aria-label="Close sidebar">
                <i class="fa fa-times"></i>
            </span>

            <div class="sidebar-one__logo sidebar-one__item">
                <a href="<?= $root ?>index.php">
                    <img src="<?= $root ?>assets/images/logo-light.png"
                         width="155"
                         alt="Psalm 873 Charities Inc." />
                </a>
            </div>

            <div class="sidebar-one__about sidebar-one__item">
                <p class="sidebar-one__about__text">
                    Raising human lives toward the glory God has already declared over them,
                    through Leadership Development, Empowerment, Career, Mentorship,
                    Sponsorship, Relief Material and Discipleship.
                </p>
            </div>

            <div class="sidebar-one__information sidebar-one__item">
                <h4 class="sidebar-one__title">Get In Touch</h4>
                <ul class="sidebar-one__information__list">
                    <li>
                        <span class="sidebar-one__information__icon icon-location"></span>
                        <address class="sidebar-one__information__address">
                            <p class="sidebar-one__information__text">
                                26790 E Arbor Dr Aurora CO 80016
                            </p>
                        </address>
                    </li>
                    <li>
                        <i class="sidebar-one__information__icon icon-envelope"></i>
                        <p class="sidebar-one__information__text">
                            <a href="mailto:info@psalm873charitiesinc.org">
                                info@psalm873charitiesinc.org
                            </a>
                        </p>
                    </li>
                    <li>
                        <span class="sidebar-one__information__icon icon-phone"></span>
                        <p class="sidebar-one__information__text">
                            <a href="tel:+17209847561">+1 720 984 7561</a>
                        </p>
                    </li>
                </ul>
            </div>

            <div class="sidebar-one__socila social-link sidebar-one__item">
                <a href="https://www.facebook.com/share/197Jb1spKN/?mibextid=wwXIfr" aria-label="Facebook">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    <span class="sr-only">Facebook</span>
                </a>
                <a href="https://www.tiktok.com/@psalm873charities?_r=1&amp;_t=ZS-9A0DL438AmS" aria-label="TikTok">
                    <i class="fab fa-tiktok" aria-hidden="true"></i>
                    <span class="sr-only">TikTok</span>
                </a>
                <a href="https://www.instagram.com/psalm873charities?stkn=MTJ5Y2R5YTcxZjZlMA==" aria-label="Instagram">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                    <span class="sr-only">Instagram</span>
                </a>
            </div>

            <div class="sidebar-one__newsletter sidebar-one__item">
                <label class="sidebar-one__title" for="sidebar-email">
                    Newsletter Subscribe
                </label>
                <form action="mail-handler.php"
                      method="post"
                      class="sidebar-one__newsletter__inner p873-ajax-form"
                      id="sidebarNewsletterForm"
                      novalidate
                      data-no-mailchimp="true">
                    <input type="hidden" name="form_type" value="Newsletter">
                    <input type="hidden" name="source"    value="Sidebar">
                    <input type="email"
                           name="email"
                           id="sidebar-email"
                           class="sidebar-one__newsletter__input"
                           placeholder="Your Email Address"
                           aria-label="Newsletter email">
                    <button type="submit"
                            class="sidebar-one__newsletter__btn"
                            aria-label="Subscribe"
                            id="sidebarNewsletterBtn">
                        <span class="p873-btn-icon"><i class="fa fa-paper-plane" aria-hidden="true"></i></span>
                        <span class="p873-btn-spinner" style="display:none;">&#8230;</span>
                    </button>
                </form>
                <div id="sidebarNewsletterResponse" style="display:none; margin-top:10px; font-size:13px; padding:8px 12px; border-radius:6px; color:#fff;"></div>
            </div>

        </div>
    </aside><!-- /.sidebar-one -->


    <!-- ══════════════════════════════════════════════════════════════
         VENDOR SCRIPTS — order matters, preserved exactly from template
    ═══════════════════════════════════════════════════════════════════ -->
    <script src="<?= $root ?>assets/vendors/jquery/jquery-3.7.0.min.js"></script>
    <script src="<?= $root ?>assets/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $root ?>assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jarallax/jarallax.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-ui/jquery-ui.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-appear/jquery.appear.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-validate/jquery.validate.min.js"></script>
    <script src="<?= $root ?>assets/vendors/nouislider/nouislider.min.js"></script>
    <script src="<?= $root ?>assets/vendors/tiny-slider/tiny-slider.js"></script>
    <script src="<?= $root ?>assets/vendors/wnumb/wNumb.min.js"></script>
    <script src="<?= $root ?>assets/vendors/swiper/js/swiper-bundle.min.js"></script>
    <script src="<?= $root ?>assets/vendors/owl-carousel/js/owl.carousel.min.js"></script>
    <script src="<?= $root ?>assets/vendors/wow/wow.js"></script>
    <script src="<?= $root ?>assets/vendors/imagesloaded/imagesloaded.min.js"></script>
    <script src="<?= $root ?>assets/vendors/isotope/isotope.js"></script>
    <script src="<?= $root ?>assets/vendors/countdown/countdown.min.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-circleType/jquery.circleType.js"></script>
    <script src="<?= $root ?>assets/vendors/jquery-lettering/jquery.lettering.min.js"></script>

    <!-- Template JS — must load last -->
    <script src="<?= $root ?>assets/js/cleenhearts.js"></script>

    <!-- ══════════════════════════════════════════════════════════════
         NEWSLETTER AJAX — Footer widget + Sidebar forms
    ═══════════════════════════════════════════════════════════════════ -->
    <script>
    (function () {

        /**
         * Wires a newsletter form for AJAX submission.
         * Uses stopImmediatePropagation to prevent jquery.ajaxchimp / jquery-validate
         * from intercepting the submit event before this handler runs.
         *
         * @param {string} formId      - The <form> element ID
         * @param {string} btnId       - The submit <button> ID
         * @param {string} responseId  - The response <div> ID
         */
        function wireNewsletter(formId, btnId, responseId) {
            var form       = document.getElementById(formId);
            var btn        = document.getElementById(btnId);
            var responseEl = document.getElementById(responseId);

            if (!form || !btn || !responseEl) return;

            var iconEl    = btn.querySelector('.p873-btn-icon');
            var spinnerEl = btn.querySelector('.p873-btn-spinner');

            function setLoading(on) {
                btn.disabled            = on;
                if (iconEl)    iconEl.style.display    = on ? 'none'   : '';
                if (spinnerEl) spinnerEl.style.display = on ? 'inline' : 'none';
            }

            function showMessage(success, text) {
                responseEl.style.display    = 'block';
                responseEl.style.background = success ? 'rgba(46,125,50,0.20)'    : 'rgba(183,28,28,0.15)';
                responseEl.style.color      = success ? '#a5d6a7'                 : '#ffcdd2';
                responseEl.style.border     = success ? '1px solid rgba(46,125,50,0.40)' : '1px solid rgba(183,28,28,0.40)';
                responseEl.textContent      = text;
            }

            // Capture phase (true) fires BEFORE jquery listeners — blocks ajaxchimp/validate
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                e.stopImmediatePropagation(); // prevent ajaxchimp & jquery-validate from also handling

                var emailInput = form.querySelector('input[type="email"]');
                var emailVal   = emailInput ? emailInput.value.trim() : '';

                // Client-side validation — button is never disabled on these early returns
                if (!emailVal) {
                    showMessage(false, 'Please enter your email address.');
                    return;
                }

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                    showMessage(false, 'Please enter a valid email address.');
                    return;
                }

                setLoading(true);
                responseEl.style.display = 'none';

                var formData = new FormData(form);

                fetch('<?= $root ?>mail-handler.php', {
                    method: 'POST',
                    body:   formData
                })
                .then(function (res) {
                    return res.json();
                })
                .then(function (data) {
                    showMessage(data.success, data.message);
                    if (data.success) form.reset();
                })
                .catch(function () {
                    showMessage(false, 'Could not connect. Please try again or email us at info@psalm873charitiesinc.org.');
                })
                .finally(function () {
                    setLoading(false);
                });

            }, true); // <-- capture phase: runs before jQuery's bubble-phase listeners

        }

        // Wait for DOM to be fully ready before wiring
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                wireNewsletter('footerNewsletterForm',  'footerNewsletterBtn',  'footerNewsletterResponse');
                wireNewsletter('sidebarNewsletterForm', 'sidebarNewsletterBtn', 'sidebarNewsletterResponse');
            });
        } else {
            wireNewsletter('footerNewsletterForm',  'footerNewsletterBtn',  'footerNewsletterResponse');
            wireNewsletter('sidebarNewsletterForm', 'sidebarNewsletterBtn', 'sidebarNewsletterResponse');
        }

    })();
    </script>

</body>
</html>