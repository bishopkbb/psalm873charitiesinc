<?php
/**
 * events.php — Events Listing Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Events';
$pageDescription = 'See what Psalm 873 Charities has been doing: Bible quiz prizes, school giveback visits and orphanage outreach. Follow our events and get involved.';
$root            = '';

include 'includes/header.php';
include __DIR__ . '/includes/events-data.php';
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
                            <?php
                            $hasUpcoming = false; $hasPast = false; $tagLabels = [];
                            foreach ($P873_EVENTS as $ev) {
                                if (p873_event_is_upcoming($ev)) { $hasUpcoming = true; } else { $hasPast = true; }
                                foreach (explode(' ', $ev['tags']) as $t) { $tagLabels[$t] = ucfirst($t); }
                            }
                            ?>
                            <button class="event-filter-pill active" data-filter="all">All Events</button>
                            <?php if ($hasUpcoming): ?><button class="event-filter-pill" data-filter="upcoming">Upcoming</button><?php endif; ?>
                            <?php if ($hasPast): ?><button class="event-filter-pill" data-filter="past">Past</button><?php endif; ?>
                            <?php foreach ($tagLabels as $t => $label): ?>
                            <button class="event-filter-pill" data-filter="<?= $t ?>"><?= $label ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Events Grid -->
                <div class="row gutter-y-30" id="events-grid">
                    
                    <?php foreach ($P873_EVENTS as $id => $ev):
                        $ts = strtotime($ev['date']);
                        $status = p873_event_is_upcoming($ev) ? 'upcoming' : 'past';
                        $link = $root . 'event-details.php?id=' . $id;
                    ?>
                    <!-- Event <?= $id ?> -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp event-item" data-category="<?= $status . ' ' . htmlspecialchars($ev['tags']) ?>">
                        <div class="event-card-four">
                            <a href="<?= $link ?>" class="event-card-four__image">
                                <img src="<?= htmlspecialchars($ev['image']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>" width="1200" height="900" style="max-width:100%;height:auto">
                                <div class="event-card-four__date">
                                    <span><?= date('j', $ts) ?></span>
                                    <span><?= date('M', $ts) ?></span>
                                </div>
                            </a>
                            <div class="event-card-four__content">
                                <div class="event-card-four__show">
                                    <div class="event-card-four__time">
                                        <span class="event-card-four__time__icon icon-clock"></span>
                                        <?= date('j F Y', $ts) ?><?= $ev['time'] !== '' ? ' &middot; ' . htmlspecialchars($ev['time']) : '' ?>
                                    </div>
                                    <h3 class="event-card-four__title">
                                        <a href="<?= $link ?>"><?= htmlspecialchars($ev['title']) ?></a>
                                    </h3>
                                    <p class="event-card-four__text"><?= htmlspecialchars($ev['summary']) ?></p>
                                    <?php if ($ev['location'] !== ''): ?>
                                    <div class="event-card-four__meta list-unstyled">
                                        <li><span class="icon-location"></span> <?= htmlspecialchars($ev['location']) ?></li>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="event-card-four__hover">
                                    <h3 class="event-card-four__title"><a href="<?= $link ?>"><?= htmlspecialchars($ev['title']) ?></a></h3>
                                    <a href="<?= $link ?>" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div><!-- /.row -->

                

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