<?php
/**
 * gallery.php — Gallery Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Gallery';
$pageDescription = 'Explore moments of impact, community, and hope through our visual stories. See the faces, places, and progress behind Psalm 873 Charities Inc.';
$root            = '';

include 'includes/header.php';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Gallery</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Gallery</li>
                </ul>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             GALLERY INTRO — Modern, minimal, purposeful
        █████████████████████████████████████████████████████████████ -->
        <section class="about-four section-space" aria-label="Gallery introduction">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center wow fadeInUp" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center">Visual Stories</h6>
                            <h3 class="sec-title__title">
                                Moments that matter,<br>
                                captured in time.
                            </h3>
                        </div>
                        <p class="about-four__text" style="max-width: 650px; margin: 0 auto;">
                            Every photo tells a story. Browse our gallery to see the people, programmes, and progress that define our mission. Filter by category or simply explore.
                        </p>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             MODERN GALLERY FILTER + GRID
        █████████████████████████████████████████████████████████████ -->
        <section class="gallery-one section-space-top" aria-label="Photo gallery" style="padding-bottom: 60px;">
            <div class="container">
                
                <!-- Filter Buttons — Modern pill style with smooth transitions -->
                <div class="gallery-one__filter" style="margin-bottom: 50px;">
                    <ul class="gallery-one__filter__list list-unstyled" id="gallery-filter">
                        <li class="active" data-filter="*"><span>All</span></li>
                        <li data-filter=".impact"><span>Impact Stories</span></li>
                        <li data-filter=".events"><span>Events</span></li>
                        <li data-filter=".community"><span>Community</span></li>
                        <li data-filter=".volunteers"><span>Volunteers</span></li>
                        <li data-filter=".programmes"><span>Programmes</span></li>
                    </ul>
                </div>

                <!-- Gallery Grid — Modern masonry-style with hover effects -->
                <div class="row gutter-y-30" id="gallery-grid">
                    
                    <!-- Item 1: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-01-thumb.jpg" alt="Bible Quiz organisers and judges at the table" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-01.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 8: community volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community volunteers" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-08-thumb.jpg" alt="Children and volunteers gathered together" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-08.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 13: volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-13-thumb.jpg" alt="Psalm 873 Charities volunteers on outreach" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-13.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 22: volunteers community -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers community" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-22-thumb.jpg" alt="Psalm 873 Charities team outside the Children Home signboard" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-22.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 11: programmes -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-11-thumb.jpg" alt="Teaching session in a classroom" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-11.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 14: impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item impact" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-14-thumb.jpg" alt="A warm moment of gratitude during outreach" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-14.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 23: volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-23-thumb.jpg" alt="A smiling Psalm 873 volunteer in front of the community photo wall" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-23.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-02-thumb.jpg" alt="Host addressing the stage at the Bible Quiz" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-02.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 21: community impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community impact" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-21-thumb.jpg" alt="A joyful high-five with a child during outreach" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-21.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 9: community impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community impact" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-09-thumb.jpg" alt="Community gathering and celebration with children" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-09.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 24: community -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-24-thumb.jpg" alt="A little boy smiling with folded hands" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-24.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 15: volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-15-thumb.jpg" alt="Psalm 873 Charities team visiting a school" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-15.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 12: programmes impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes impact" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-12-thumb.jpg" alt="Supplies and gift bags prepared for distribution" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-12.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 25: community impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community impact" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-25-thumb.jpg" alt="Celebrating together during an outreach visit" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-25.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 19: programmes impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes impact" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-19-thumb.jpg" alt="Food distribution to families" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-19.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-03-thumb.jpg" alt="Bible Quiz judges and organisers in session" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-03.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 10: community volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community volunteers" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-10-thumb.jpg" alt="Volunteers sharing gifts with children" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-10.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 26: volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-26-thumb.jpg" alt="A Psalm 873 volunteer capturing the moment during outreach" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-26.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 17: volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-17-thumb.jpg" alt="Psalm 873 Charities team with community members" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-17.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 6: programmes -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-06-thumb.jpg" alt="Team meeting with community partners" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-06.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 27: community -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-27-thumb.jpg" alt="A child excited at the outreach event" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-27.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 16: community -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-16-thumb.jpg" alt="Greeting the community on a school visit" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-16.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-04-thumb.jpg" alt="Presenting a $200 prize cheque to a Bible Quiz winner" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-04.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 18: community impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community impact" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-18-thumb.jpg" alt="Children and families at an outreach event" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-18.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 28: programmes impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes impact" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-28-thumb.jpg" alt="Volunteers handing over Psalm 873 gift bags" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-28.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 7: programmes -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-07-thumb.jpg" alt="Discussion with community partners" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-07.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 5: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-05-thumb.jpg" alt="Presenting a $350 prize cheque to a Bible Quiz winner" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-05.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 29: programmes community -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes community" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-29-thumb.jpg" alt="Visiting Ronk New Age School" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-29.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 20: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-20-thumb.jpg" alt="Bible Quiz participants on stage with Psalm 873 gift bags" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-20.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 30: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-30-thumb.jpg" alt="Psalm 873 speaker addressing an audience" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-30.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 31: events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-31-thumb.jpg" alt="Psalm 873 speaker with a microphone on stage" width="600" height="450" style="height:auto">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-31.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             MODAL LIGHTBOX — Hidden by default, activated on click
        █████████████████████████████████████████████████████████████ -->
        <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-body p-0 position-relative">
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" 
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        <img src="" alt="Gallery image" class="img-fluid rounded-3 w-100" id="modalImage">
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-75 rounded-bottom-3">
                            <p class="text-white mb-0 small" id="modalCaption"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- ████████████████████████████████████████████████████████
             CTA SECTION — Clean, inviting, action-oriented
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Get involved">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Want to be part of<br>
                                the next story?
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>volunteer.php" class="cleenhearts-btn-two">Join Our Team</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             JAVASCRIPT — Filtering, lightbox, load more
        █████████████████████████████████████████████████████████████ -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // ─── Gallery Filtering ─────────────────────────────────
            const filterButtons = document.querySelectorAll('#gallery-filter li');
            const galleryItems = document.querySelectorAll('.gallery-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');

                    const filterValue = this.getAttribute('data-filter');
                    const cls = filterValue.replace('.', '');

                    galleryItems.forEach(item => {
                        const show = filterValue === '*' || item.classList.contains(cls);
                        item.style.display = show ? '' : 'none';
                    });

                });
            });

            // ─── Lightbox Modal ────────────────────────────────────
            const modal = document.getElementById('galleryModal');
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            
            document.querySelectorAll('.img-popup').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const imgSrc = this.getAttribute('href');
                    const altText = this.closest('.gallery-one__card').querySelector('img').alt;
                    
                    modalImage.src = imgSrc;
                    modalCaption.textContent = altText;
                    
                    const galleryModal = new bootstrap.Modal(modal);
                    galleryModal.show();
                });
            });
            
            // ─── Load More Functionality (Demo) ───────────────────
            const loadMoreBtn = document.getElementById('load-more-btn');
            let itemsLoaded = 9;
            const totalItems = 18; // Demo limit
            
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    // In production, this would fetch via AJAX
                    // For demo, we'll clone existing items
                    const grid = document.getElementById('gallery-grid');
                    const items = grid.querySelectorAll('.gallery-item');
                    
                    for (let i = 0; i < 3 && itemsLoaded < totalItems; i++) {
                        const clone = items[i % items.length].cloneNode(true);
                        clone.style.opacity = '0';
                        clone.style.transform = 'scale(0.8)';
                        grid.appendChild(clone);
                        
                        // Trigger reflow and animate in
                        setTimeout(() => {
                            clone.style.opacity = '1';
                            clone.style.transform = 'scale(1)';
                        }, 50);
                        
                        itemsLoaded++;
                    }
                    
                    // Hide button when all loaded
                    if (itemsLoaded >= totalItems) {
                        this.textContent = 'All Loaded';
                        this.disabled = true;
                        this.style.opacity = '0.6';
                    }
                });
            }
            
            // ─── Smooth Scroll for Anchor Links ───────────────────
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
            
        });
        </script>

<?php include 'includes/footer.php'; ?>