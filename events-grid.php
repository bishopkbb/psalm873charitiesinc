<?php
/**
 * events.php — Events Listing Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Events';
$pageDescription = 'Join us for transformative gatherings, workshops, and community celebrations. Discover upcoming events at Psalm 873 Charities Inc.';
$root            = '';

include 'includes/header.php';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Events</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Events</li>
                </ul>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             EVENTS GRID + FILTERS
        █████████████████████████████████████████████████████████████ -->
        <section class="events-grid section-space" aria-label="Events listing">
            <div class="container">
                
                <!-- Modern Filter Pills -->
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center" style="margin-bottom: 50px;">
                        <div class="event-filters">
                            <button class="event-filter-pill active" data-filter="all">All Events</button>
                            <button class="event-filter-pill" data-filter="upcoming">Upcoming</button>
                            <button class="event-filter-pill" data-filter="past">Past</button>
                            <button class="event-filter-pill" data-filter="workshop">Workshops</button>
                            <button class="event-filter-pill" data-filter="community">Community</button>
                        </div>
                    </div>
                </div>

                <!-- Events Grid -->
                <div class="row gutter-y-30" id="events-grid">
                    
                    <!-- Event 1 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="upcoming workshop">
                        <div class="event-card-four">
                            <a href="<?= $root ?>event-details.php?id=1" class="event-card-four__image">
                                <img src="assets/images/events/event-1.jpg" alt="Annual Leadership Summit">
                                <div class="event-card-four__date">
                                    <span>15</span>
                                    <span>Oct</span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        10:00 AM - 4:00 PM
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $root ?>event-details.php?id=1">Annual Leadership Summit</a>
                                    </h3>
                                    <p class="event-card-four__text">Gather with emerging leaders for a day of vision casting, skill building, and spiritual grounding.</p>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> Aurora Community Center</li>
                                    </div>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $root ?>event-details.php?id=1">Annual Leadership Summit</a></h3>
                                    <a href="<?= $root ?>event-details.php?id=1" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event 2 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="upcoming community">
                        <div class="event-card-four">
                            <a href="<?= $root ?>event-details.php?id=2" class="event-card-four__image">
                                <img src="assets/images/events/event-2.jpg" alt="Community Relief Drive">
                                <div class="event-card-four__date">
                                    <span>22</span>
                                    <span>Oct</span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        9:00 AM - 2:00 PM
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $root ?>event-details.php?id=2">Community Relief Drive</a>
                                    </h3>
                                    <p class="event-card-four__text">Pack and distribute essential supplies to families facing seasonal hardship.</p>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> Psalm 873 Outreach Hub</li>
                                    </div>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $root ?>event-details.php?id=2">Community Relief Drive</a></h3>
                                    <a href="<?= $root ?>event-details.php?id=2" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event 3 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="past workshop">
                        <div class="event-card-four">
                            <a href="<?= $root ?>event-details.php?id=3" class="event-card-four__image">
                                <img src="assets/images/events/event-3.jpg" alt="Career Pathways Workshop">
                                <div class="event-card-four__date">
                                    <span>05</span>
                                    <span>Sep</span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        11:00 AM - 3:00 PM
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $root ?>event-details.php?id=3">Career Pathways Workshop</a>
                                    </h3>
                                    <p class="event-card-four__text">Resume building, interview prep, and direct connections with local employers.</p>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> Denver Workforce Center</li>
                                    </div>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $root ?>event-details.php?id=3">Career Pathways Workshop</a></h3>
                                    <a href="<?= $root ?>event-details.php?id=3" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event 4 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="upcoming community">
                        <div class="event-card-four">
                            <a href="<?= $root ?>event-details.php?id=4" class="event-card-four__image">
                                <img src="assets/images/events/event-4.jpg" alt="Fall Family Festival">
                                <div class="event-card-four__date">
                                    <span>12</span>
                                    <span>Nov</span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        12:00 PM - 6:00 PM
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $root ?>event-details.php?id=4">Fall Family Festival</a>
                                    </h3>
                                    <p class="event-card-four__text">Food, games, live worship, and resources for families across all ages.</p>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> Central Park Pavilion</li>
                                    </div>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $root ?>event-details.php?id=4">Fall Family Festival</a></h3>
                                    <a href="<?= $root ?>event-details.php?id=4" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event 5 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="past workshop">
                        <div class="event-card-four">
                            <a href="<?= $root ?>event-details.php?id=5" class="event-card-four__image">
                                <img src="assets/images/events/event-5.jpg" alt="Mentorship Launch Night">
                                <div class="event-card-four__date">
                                    <span>18</span>
                                    <span>Aug</span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        6:00 PM - 8:30 PM
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $root ?>event-details.php?id=5">Mentorship Launch Night</a>
                                    </h3>
                                    <p class="event-card-four__text">Meet your mentor, set goals, and begin your guided journey forward.</p>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> Psalm 873 Main Hall</li>
                                    </div>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $root ?>event-details.php?id=5">Mentorship Launch Night</a></h3>
                                    <a href="<?= $root ?>event-details.php?id=5" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event 6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="upcoming workshop">
                        <div class="event-card-four">
                            <a href="<?= $root ?>event-details.php?id=6" class="event-card-four__image">
                                <img src="assets/images/events/event-6.jpg" alt="Discipleship Retreat">
                                <div class="event-card-four__date">
                                    <span>02</span>
                                    <span>Dec</span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        9:00 AM - 5:00 PM
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $root ?>event-details.php?id=6">Discipleship Retreat</a>
                                    </h3>
                                    <p class="event-card-four__text">A day of prayer, teaching, and reflection for those growing in faith and purpose.</p>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> Mountain View Lodge</li>
                                    </div>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $root ?>event-details.php?id=6">Discipleship Retreat</a></h3>
                                    <a href="<?= $root ?>event-details.php?id=6" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /.row -->

                <!-- Modern Pagination -->
                <div class="row">
                    <div class="col-lg-12 text-center" style="margin-top: 60px;">
                        <nav aria-label="Events pagination">
                            <ul class="post-pagination justify-content-center">
                                <li><a href="#" aria-label="Previous"><span class="icon-angle-left"></span></a></li>
                                <li><a href="#" class="active">1</a></li>
                                <li><a href="#">2</a></li>
                                <li><a href="#">3</a></li>
                                <li><a href="#" aria-label="Next"><span class="icon-angle-right"></span></a></li>
                            </ul>
                        </nav>
                    </div>
                </div>

            </div><!-- /.container -->
        </section>


        <!-- ████████████████████████████████████████████████████████
             CTA
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Get involved">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Want to host or partner<br>
                                on an upcoming event?
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Start a Conversation</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             FILTER SCRIPT
        █████████████████████████████████████████████████████████████ -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.event-filter-pill');
            const items = document.querySelectorAll('.event-item');
            
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Update active state
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filter = this.getAttribute('data-filter');
                    
                    items.forEach(item => {
                        const categories = item.getAttribute('data-category');
                        if (filter === 'all' || categories.includes(filter)) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'translateY(0)';
                            }, 50);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'translateY(20px)';
                            setTimeout(() => { item.style.display = 'none'; }, 300);
                        }
                    });
                });
            });
        });
        </script>

<?php include 'includes/footer.php'; ?>