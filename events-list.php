<?php
/**
 * events-list.php — Events Calendar Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Events Calendar';
$pageDescription = 'Browse upcoming events at Psalm 873 Charities Inc. by date. Join us for workshops, community gatherings, and faith-based outreach programs.';
$root            = '';

include 'includes/header.php';
include __DIR__ . '/includes/events-data.php';

// ─────────────────────────────────────────────────────────────────────────────
// CALENDAR LOGIC
// ─────────────────────────────────────────────────────────────────────────────
$currentMonth = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$currentYear  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// Validate month/year to prevent invalid URLs
if ($currentMonth < 1 || $currentMonth > 12) $currentMonth = date('n');
if ($currentYear < 2000 || $currentYear > 2100) $currentYear = date('Y');

// With no month chosen, open on the month that has an event (next upcoming one, otherwise the latest)
if (!isset($_GET['month']) && !isset($_GET['year'])) {
    $inMonth = false; $nextUp = null; $latest = null;
    foreach ($P873_EVENTS as $ev) {
        $t = strtotime($ev['date']);
        if ((int)date('n', $t) === (int)$currentMonth && (int)date('Y', $t) === (int)$currentYear) $inMonth = true;
        if (p873_event_is_upcoming($ev) && ($nextUp === null || $t < $nextUp)) $nextUp = $t;
        if ($latest === null || $t > $latest) $latest = $t;
    }
    if (!$inMonth) {
        $pick = $nextUp !== null ? $nextUp : $latest;
        if ($pick !== null) { $currentMonth = (int)date('n', $pick); $currentYear = (int)date('Y', $pick); }
    }
}

$firstDayOfMonth = mktime(0, 0, 0, $currentMonth, 1, $currentYear);
$daysInMonth     = date('t', $firstDayOfMonth);
$dayOfWeek       = date('w', $firstDayOfMonth);
$monthName       = date('F', $firstDayOfMonth);

// Navigation URLs
$prevMonth = $currentMonth == 1 ? 12 : $currentMonth - 1;
$prevYear  = $currentMonth == 1 ? $currentYear - 1 : $currentYear;
$nextMonth = $currentMonth == 12 ? 1 : $currentMonth + 1;
$nextYear  = $currentMonth == 12 ? $currentYear + 1 : $currentYear;

$prevUrl = $root . 'events-list.php?month=' . $prevMonth . '&year=' . $prevYear;
$nextUrl = $root . 'events-list.php?month=' . $nextMonth . '&year=' . $nextYear;
$todayUrl = $root . 'events-list.php';

// Real events for the month being shown (data lives in includes/events-data.php)
$events = [];
foreach ($P873_EVENTS as $evId => $ev) {
    $t = strtotime($ev['date']);
    if ((int)date('n', $t) === (int)$currentMonth && (int)date('Y', $t) === (int)$currentYear) {
        $events[(int)date('j', $t)] = [
            'title'    => $ev['title'],
            'time'     => $ev['time'],
            'link'     => $root . 'event-details.php?id=' . $evId,
            'image'    => $ev['image'],
            'summary'  => $ev['summary'],
            'location' => $ev['location'],
        ];
    }
}
ksort($events);

$isToday = (date('n') == $currentMonth && date('Y') == $currentYear);
$todayDate = date('j');
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Events Calendar</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li><a href="<?= $root ?>events.php">Events</a></li>
                    <li>Calendar</li>
                </ul>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             CALENDAR SECTION
        █████████████████████████████████████████████████████████████ -->
        <section class="events-calendar-section section-space" aria-label="Events calendar">
            <div class="container">
                
                <!-- Calendar Wrapper -->
                <div class="events-calendar-wrapper">
                    
                    <!-- Calendar Controls -->
                    <div class="events-calendar__controls">
                        <a href="<?= $prevUrl ?>" class="events-calendar__nav" aria-label="Previous month">
                            <span class="icon-angle-left"></span>
                        </a>
                        <h2 class="events-calendar__title"><?= $monthName ?> <?= $currentYear ?></h2>
                        <a href="<?= $nextUrl ?>" class="events-calendar__nav" aria-label="Next month">
                            <span class="icon-angle-right"></span>
                        </a>
                        <a href="<?= $todayUrl ?>" class="events-calendar__today<?= $isToday ? ' active' : '' ?>">Today</a>
                    </div>

                    <!-- Calendar Grid -->
                    <div class="events-calendar__grid">
                        <!-- Weekday Headers -->
                        <div class="events-calendar__header">Sun</div>
                        <div class="events-calendar__header">Mon</div>
                        <div class="events-calendar__header">Tue</div>
                        <div class="events-calendar__header">Wed</div>
                        <div class="events-calendar__header">Thu</div>
                        <div class="events-calendar__header">Fri</div>
                        <div class="events-calendar__header">Sat</div>

                        <!-- Empty cells before first day of month -->
                        <?php for ($i = 0; $i < $dayOfWeek; $i++): ?>
                            <div class="events-calendar__day events-calendar__day--empty"></div>
                        <?php endfor; ?>

                        <!-- Days of the month -->
                        <?php for ($day = 1; $day <= $daysInMonth; $day++): 
                            $isTodayClass = ($isToday && $day == $todayDate) ? ' events-calendar__day--today' : '';
                            $hasEvent = isset($events[$day]);
                            $eventClass = $hasEvent ? ' events-calendar__day--event' : '';
                            $dayLink = $hasEvent ? $events[$day]['link'] : '#';
                        ?>
                            <div class="events-calendar__day<?= $isTodayClass . $eventClass ?>">
                                <span class="events-calendar__day-number"><?= $day ?></span>
                                <?php if ($hasEvent): ?>
                                    <a href="<?= $dayLink ?>" class="events-calendar__event-marker" title="<?= $events[$day]['title'] ?>">
                                        <span class="events-calendar__event-dot"></span>
                                        <span class="events-calendar__event-text"><?= $events[$day]['title'] ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Upcoming Events List (Mobile/Tablet friendly fallback) -->
                <div class="events-calendar__list mt-60">
                    <h3 class="sec-title__title" style="margin-bottom: 30px;">This Month's Highlights</h3>
                    <div class="row gutter-y-30">
                        <?php foreach ($events as $day => $event): 
                            $formattedDate = date('M j, Y', mktime(0, 0, 0, $currentMonth, $day, $currentYear));
                        ?>
                        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="<?= ($day * 50) ?>ms">
                            <div class="event-card-four">
                                <a href="<?= $event['link'] ?>" class="event-card-four__image">
                                    <img src="<?= htmlspecialchars($event['image']) ?>" alt="<?= $event['title'] ?>">
                                    <div class="event-card-four__date">
                                        <span><?= $day ?></span>
                                        <span><?= substr($monthName, 0, 3) ?></span>
                                    </div>
                                </a>
                                <div class="event-card-four__content">
                                    <div class="event-card-four__show">
                                        <div class="event-card-four__time">
                                            <span class="event-card-four__time__icon icon-clock"></span>
                                            <?= date('j F Y', mktime(0, 0, 0, $currentMonth, $day, $currentYear)) ?><?= $event['time'] !== '' ? ' &middot; ' . htmlspecialchars($event['time']) : '' ?>
                                        </div>
                                        <h3 class="event-card-four__title">
                                            <a href="<?= $event['link'] ?>"><?= $event['title'] ?></a>
                                        </h3>
                                        <p class="event-card-four__text"><?= htmlspecialchars($event['summary']) ?></p>
                                        <?php if ($event['location'] !== ''): ?>
<div class="event-card-four__meta list-unstyled">
<li><span class="icon-location"></span> <?= htmlspecialchars($event['location']) ?></li>
</div>
<?php endif; ?>
                                    </div>
                                    <div class="event-card-four__hover">
                                        <h3 class="event-card-four__title"><a href="<?= $event['link'] ?>"><?= $event['title'] ?></a></h3>
                                        <a href="<?= $event['link'] ?>" class="event-card-four__btn cleenhearts-btn-two">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             CALENDAR STYLES (Scoped to prevent conflicts)
        █████████████████████████████████████████████████████████████ -->
        <style>
        .events-calendar-wrapper {
            max-width: 900px;
            margin: 0 auto;
            background: var(--cleenhearts-white2, #EFECE7);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }
        .events-calendar__controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .events-calendar__title {
            font-family: var(--cleenhearts-heading-font2, "Castoro", serif);
            font-size: 28px;
            font-weight: 400;
            color: var(--cleenhearts-base, #351C42);
            margin: 0;
            letter-spacing: -0.02em;
        }
        .events-calendar__nav {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--cleenhearts-white, #fff);
            color: var(--cleenhearts-base, #351C42);
            font-size: 18px;
            transition: all 0.3s ease;
            border: 1px solid var(--cleenhearts-border-color, #D7D3CB);
        }
        .events-calendar__nav:hover {
            background: var(--cleenhearts-orange, #E76100);
            color: #fff;
            border-color: var(--cleenhearts-orange, #E76100);
        }
        .events-calendar__today {
            padding: 10px 20px;
            border-radius: 100px;
            background: transparent;
            border: 1px solid var(--cleenhearts-border-color, #D7D3CB);
            color: var(--cleenhearts-text, #757277);
            font-family: var(--cleenhearts-font, "DM Sans", sans-serif);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .events-calendar__today:hover, .events-calendar__today.active {
            background: var(--cleenhearts-orange, #E76100);
            color: #fff;
            border-color: var(--cleenhearts-orange, #E76100);
        }
        .events-calendar__grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background: var(--cleenhearts-border-color, #D7D3CB);
            border-radius: 12px;
            overflow: hidden;
        }
        .events-calendar__header {
            background: var(--cleenhearts-base, #351C42);
            color: var(--cleenhearts-white, #fff);
            font-family: var(--cleenhearts-font, "DM Sans", sans-serif);
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            padding: 12px 5px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .events-calendar__day {
            background: var(--cleenhearts-white, #fff);
            min-height: 90px;
            padding: 8px;
            position: relative;
            transition: background 0.2s ease;
        }
        .events-calendar__day:hover {
            background: var(--cleenhearts-white2, #EFECE7);
        }
        .events-calendar__day--empty {
            background: var(--cleenhearts-gray2, #888888);
            opacity: 0.15;
        }
        .events-calendar__day--today {
            background: rgba(231, 97, 0, 0.08);
        }
        .events-calendar__day--today .events-calendar__day-number {
            background: var(--cleenhearts-orange, #E76100);
            color: #fff;
        }
        .events-calendar__day-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            font-family: var(--cleenhearts-font, "DM Sans", sans-serif);
            font-size: 14px;
            font-weight: 500;
            color: var(--cleenhearts-base, #351C42);
            margin-bottom: 6px;
        }
        .events-calendar__event-marker {
            display: block;
            padding: 4px 6px;
            background: var(--cleenhearts-orange, #E76100);
            color: #fff;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.3;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .events-calendar__event-marker:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(231, 97, 0, 0.25);
            color: #fff;
        }
        .events-calendar__event-text {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @media (max-width: 767px) {
            .events-calendar-wrapper { padding: 20px 15px; }
            .events-calendar__day { min-height: 70px; padding: 5px; }
            .events-calendar__day-number { width: 24px; height: 24px; font-size: 12px; }
            .events-calendar__event-marker { font-size: 10px; padding: 3px 4px; }
            .events-calendar__title { font-size: 22px; }
        }
        </style>


        <!-- ████████████████████████████████████████████████████████
             CTA
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Get involved">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Ready to join us at an<br>
                                upcoming event?
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>contact.php" class="cleenhearts-btn-two">Register Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include 'includes/footer.php'; ?>