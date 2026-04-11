<?php
/**
 * event-details.php — Event Details Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Annual Leadership Summit';
$pageDescription = 'Join emerging leaders, mentors, and community builders for a day of vision casting, skill building, and spiritual grounding.';
$root            = '';

include 'includes/header.php';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Event Details</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>events.php">Events</a></li>
                    <li>Leadership Summit</li>
                </ul>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             EVENT DETAILS CONTENT
        █████████████████████████████████████████████████████████████ -->
        <section class="event-details section-space" aria-label="Event details">
            <div class="container">
                
                <!-- Hero Image -->
                <div class="event-details__image">
                    <img src="assets/images/events/event-hero.jpg" alt="Annual Leadership Summit">
                    <div class="event-details__hall">Featured Event</div>
                    <div class="event-details__date">
                        <span>15</span>
                        <span>Oct</span>
                    </div>
                </div>

                <div class="row gutter-y-40 mt-40">
                    
                    <!-- Main Content -->
                    <div class="col-lg-8">
                        <div class="event-details__content">
                            <h2 class="event-details__title">Annual Leadership Summit 2024</h2>
                            <div class="event-details__time">
                                <span class="event-details__time__icon icon-clock"></span>
                                10:00 AM - 4:00 PM
                            </div>
                            
                            <div class="event-details__text">
                                <p>This gathering is designed to equip, inspire, and connect leaders across our network. Whether you are stepping into your first leadership role or have been serving for years, this summit will provide practical tools, spiritual grounding, and meaningful connections.</p>
                                <p>Expect interactive workshops, keynote sessions from seasoned leaders, and dedicated time for reflection and planning. You will leave with a clear action plan and a renewed sense of purpose.</p>
                            </div>

                            <!-- Schedule -->
                            <div class="event-schedule" style="margin-top: 40px;">
                                <h3 class="event-details__inner__title">Event Schedule</h3>
                                
                                <div class="schedule-row">
                                    <div class="schedule-time">09:30 AM</div>
                                    <div class="schedule-content">
                                        <h4>Registration & Welcome Coffee</h4>
                                        <p>Check in, grab a badge, and connect with other attendees over light refreshments.</p>
                                    </div>
                                </div>
                                
                                <div class="schedule-row">
                                    <div class="schedule-time">10:15 AM</div>
                                    <div class="schedule-content">
                                        <h4>Opening Address: Leading with Integrity</h4>
                                        <p>Dr. Elizabeth Adebayo shares foundational principles for character-driven leadership.</p>
                                    </div>
                                </div>
                                
                                <div class="schedule-row">
                                    <div class="schedule-time">12:00 PM</div>
                                    <div class="schedule-content">
                                        <h4>Lunch & Networking</h4>
                                        <p>Enjoy a catered meal while building relationships with peers and mentors.</p>
                                    </div>
                                </div>
                                
                                <div class="schedule-row">
                                    <div class="schedule-time">01:30 PM</div>
                                    <div class="schedule-content">
                                        <h4>Breakout Workshops</h4>
                                        <p>Choose from tracks on communication, team building, or strategic planning.</p>
                                    </div>
                                </div>
                                
                                <div class="schedule-row">
                                    <div class="schedule-time">03:30 PM</div>
                                    <div class="schedule-content">
                                        <h4>Closing Reflection & Prayer</h4>
                                        <p>Wrap up the day with guided reflection and commitment setting.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speakers -->
                            <div class="event-speakers" style="margin-top: 50px;">
                                <h3 class="event-details__inner__title">Featured Speakers</h3>
                                <div class="row gutter-y-30">
                                    <div class="col-md-6">
                                        <div class="speaker-card">
                                            <img src="assets/images/team/speaker-1.jpg" alt="Dr. Elizabeth Adebayo">
                                            <div class="speaker-info">
                                                <h4>Pastor Gbenga Cogi</h4>
                                                <p>Founder & Executive Director, Psalm 873 Charities</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="speaker-card">
                                            <img src="assets/images/team/speaker-2.jpg" alt="Rev. Michael Okonkwo">
                                            <div class="speaker-info">
                                                <h4>Rev. Michael Okonkwo</h4>
                                                <p>Director of Programs & Leadership Development</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <div class="event-sidebar" style="position: sticky; top: 30px;">
                            
                            <!-- Info Card -->
                            <div class="sidebar-card">
                                <h4>Event Information</h4>
                                <ul class="info-list">
                                    <li><i class="icon-location"></i> Aurora Community Center, CO</li>
                                    <li><i class="icon-clock"></i> October 15, 2024</li>
                                    <li><i class="icon-users"></i> 250 Attendees Expected</li>
                                    <li><i class="icon-tag"></i> Leadership, Development</li>
                                </ul>
                                <a href="#" class="cleenhearts-btn-two w-100 text-center" style="display: block; margin-top: 20px;">Register Now</a>
                            </div>
                            
                            <!-- Map Card -->
                            <div class="sidebar-card" style="margin-top: 30px;">
                                <h4>Location</h4>
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3069.876543210987!2d-104.75678901234567!3d39.61234567890123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x876b1234567890ab%3A0x1234567890abcdef!2sAurora%2C%20CO!5e0!3m2!1sen!2sus!4v1698765432100" width="100%" height="220" style="border:0; border-radius:10px; background-color: var(--cleenhearts-white2);" allowfullscreen="" loading="lazy"></iframe>
                                <p style="font-size: 14px; color: var(--cleenhearts-text); margin-top: 10px; text-align: center;">Free parking available on-site</p>
                            </div>

                            <!-- Share -->
                            <div class="sidebar-card" style="margin-top: 30px;">
                                <h4>Share This Event</h4>
                                <div class="social-link-two" style="justify-content: center; margin-top: 15px;">
                                    <a href="#" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="Share on Twitter"><i class="fab fa-twitter"></i></a>
                                    <a href="#" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section>

<?php include 'includes/footer.php'; ?>