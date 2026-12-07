<?php
/**
 * event-details.php — shows one Psalm 873 Charities event (e.g. event-details.php?id=1).
 * All event information lives in includes/events-data.php.
 */
$root = '';
include __DIR__ . '/includes/events-data.php';

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!isset($P873_EVENTS[$eventId])) {           // unknown id -> show the first event
    reset($P873_EVENTS);
    $eventId = key($P873_EVENTS);
}
$ev         = $P873_EVENTS[$eventId];
$ts         = strtotime($ev['date']);
$isUpcoming = p873_event_is_upcoming($ev);

$pageTitle       = $ev['title'];
$pageDescription = $ev['summary'];

$host     = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'psalm873charitiesinc.org';
$shareUrl = urlencode('https://' . $host . '/event-details.php?id=' . $eventId);
$shareTxt = urlencode($ev['title'] . ' - Psalm 873 Charities');

include 'includes/header.php';
?>

        <!-- PAGE HEADER -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Event Details</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>events-grid.php">Events</a></li>
                    <li><?= htmlspecialchars($ev['title']) ?></li>
                </ul>
            </div>
        </section>


        <!-- EVENT DETAILS CONTENT -->
        <section class="event-details section-space" aria-label="Event details">
            <div class="container">

                <!-- Hero Image -->
                <div class="event-details__image<?= !empty($ev['hero_mobile']) ? ' event-details__image--has-mobile' : '' ?>">
                    <?php if (!empty($ev['hero_mobile'])): ?>
                    <style>@media (max-width: 767px) {
                        .event-details__image--has-mobile { padding-top: 78px; }
                        .event-details__image--has-mobile img { aspect-ratio: auto; object-fit: initial; }
                        .event-details__image--has-mobile .event-details__hall { top: 14px; left: 0; }
                        .event-details__image--has-mobile .event-details__date { top: 0; right: 0; border: 2px solid #F6D469; }
                    }</style>
                    <picture>
                        <source media="(max-width: 767px)" srcset="<?= htmlspecialchars($ev['hero_mobile']) ?>">
                        <img src="<?= htmlspecialchars($ev['hero']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>">
                    </picture>
                    <?php else: ?>
                    <img src="<?= htmlspecialchars($ev['hero']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>">
                    <?php endif; ?>
                    <div class="event-details__hall"><?= $isUpcoming ? 'Upcoming Event' : 'Past Event' ?></div>
                    <div class="event-details__date">
                        <span><?= date('j', $ts) ?></span>
                        <span><?= date('M', $ts) ?></span>
                    </div>
                </div>

                <div class="row gutter-y-40 mt-40">

                    <!-- Main Content -->
                    <div class="col-lg-8">
                        <div class="event-details__content">
                            <h2 class="event-details__title"><?= htmlspecialchars($ev['title']) ?></h2>
                            <div class="event-details__time">
                                <span class="event-details__time__icon icon-clock"></span>
                                <?= date('j F Y', $ts) ?><?= $ev['time'] !== '' ? ' &middot; ' . htmlspecialchars($ev['time']) : '' ?>
                            </div>

                            <div class="event-details__text">
                                <?php foreach ($ev['body'] as $para): ?>
                                <p><?= htmlspecialchars($para) ?></p>
                                <?php endforeach; ?>
                            </div>

                            <?php if (!empty($ev['photos'])): ?>
                            <!-- Photos from the day -->
                            <div class="event-photos" style="margin-top: 40px;">
                                <h3 class="event-details__inner__title">Photos from the Day</h3>
                                <div class="row gutter-y-20">
                                    <?php foreach ($ev['photos'] as $n): $n = sprintf('%02d', $n); ?>
                                    <div class="col-6 col-md-4">
                                        <a href="assets/images/gallery/gallery-<?= $n ?>.jpg" target="_blank" rel="noopener">
                                            <img src="assets/images/gallery/gallery-<?= $n ?>-thumb.jpg"
                                                 alt="<?= htmlspecialchars($ev['title']) ?> photo"
                                                 width="600" height="450" loading="lazy"
                                                 style="width:100%;height:auto;border-radius:16px;display:block;">
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <p style="margin-top: 20px;"><a href="<?= $root ?>gallery.php" class="cleenhearts-btn-two">See the Full Gallery</a></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <div class="event-sidebar" style="position: sticky; top: 30px;">

                            <!-- Info Card -->
                            <div class="sidebar-card">
                                <h4>Event Information</h4>
                                <ul class="info-list">
                                    <li><i class="icon-clock"></i> <?= date('F j, Y', $ts) ?></li>
                                    <?php if ($ev['time'] !== ''): ?><li><i class="icon-clock"></i> <?= htmlspecialchars($ev['time']) ?></li><?php endif; ?>
                                    <?php if ($ev['location'] !== ''): ?><li><i class="icon-location"></i> <?= htmlspecialchars($ev['location']) ?></li><?php endif; ?>
                                    <li><i class="icon-tag"></i> <?= htmlspecialchars($ev['category']) ?></li>
                                </ul>
                                <a href="https://www.instagram.com/psalm873charities?stkn=MTJ5Y2R5YTcxZjZlMA==" target="_blank" rel="noopener"
                                   class="cleenhearts-btn-two w-100 text-center" style="display: block; margin-top: 20px;">Follow Us on Instagram</a>
                            </div>

                            <!-- Share -->
                            <div class="sidebar-card" style="margin-top: 30px;">
                                <h4>Share This Event</h4>
                                <div class="social-link-two" style="justify-content: center; margin-top: 15px;">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://wa.me/?text=<?= $shareTxt ?>%20<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>

                </div><!-- /.row -->
            </div><!-- /.container -->
        </section>

<?php include 'includes/footer.php'; ?>
