<?php
/**
 * events-data.php — the single place where Psalm 873 Charities events are listed.
 * Used by events-grid.php (cards), events-list.php (calendar) and event-details.php.
 *
 * To add an event: copy one block below, give it the next number, and fill it in.
 *   date     — 'YYYY-MM-DD'
 *   time     — optional, e.g. '10:00 AM - 2:00 PM' (leave '' to hide)
 *   location — optional (leave '' to hide)
 *   tags     — filter buttons on the Events page (space separated)
 *   photos   — numbers of gallery photos (images/gallery/gallery-NN.jpg) shown on the event page
 * Whether an event is "upcoming" or "past" is worked out automatically from its date.
 */
$P873_EVENTS = [
    4 => [
        'title'    => 'Compassion Hits the Streets',
        'date'     => '2026-12-24',
        'time'     => '12 Noon',
        'location' => 'Downtown Denver, CO',
        'category' => 'Outreach',
        'tags'     => 'outreach community',
        'summary'  => 'Join us on Christmas Eve as we hit the streets of Downtown Denver with compassion in action.',
        'body'     => [
            'On 24 December 2026 at 12 Noon, Psalm 873 Charities will be hitting the streets of Downtown Denver, CO with compassion in action.',
            'We will be sharing blankets, socks, gloves, toiletries, snacks, food and drinks, and more with our neighbours in need this Christmas season. Come and be part of it.',
        ],
        'image'    => 'assets/images/events/event-christmas-streets.jpg',
        'hero'     => 'assets/images/events/event-christmas-streets-hero.jpg',
        'hero_mobile' => 'assets/images/events/event-christmas-streets-poster.jpg', // optional: portrait image shown instead of 'hero' on phones
        'photos'   => [],
    ],
    1 => [
        'title'    => 'Bible Quiz & Prize Presentation',
        'date'     => '2026-08-15',
        'time'     => '',
        'location' => '',
        'category' => 'Education',
        'tags'     => 'education community',
        'summary'  => 'Young contestants took part in a Bible Quiz, and prizes were presented to the winners.',
        'body'     => [
            'On 15 August 2026, Psalm 873 Charities joined the WAMI TNN Bible Quiz Competition, a Bible quiz for young people. Prize cheques were presented to the winning participants on stage in front of an enthusiastic audience.',
            'Every young contestant also received a Psalm 873 Charities gift bag, as a way of celebrating their commitment to studying and knowing the Word.',
        ],
        'image'    => 'assets/images/events/event-quiz.jpg',
        'hero'     => 'assets/images/events/event-quiz-hero.jpg',
        'photos'   => [1, 3, 4, 5, 20],
    ],
    2 => [
        'title'    => 'Ronk New Age School Giveback',
        'date'     => '2026-08-18',
        'time'     => '',
        'location' => 'Ronk New Age School',
        'category' => 'Outreach',
        'tags'     => 'outreach education',
        'summary'  => 'The Psalm 873 Charities team visited Ronk New Age School to give back to the school community.',
        'body'     => [
            'On 18 August 2026, the Psalm 873 Charities team visited Ronk New Age School for a giveback to the school community.',
            'Giving back is at the heart of what we do, and we were glad to stand alongside the school and support the good work happening there.',
        ],
        'image'    => 'assets/images/events/event-school.jpg',
        'hero'     => 'assets/images/events/event-school-hero.jpg',
        'photos'   => [29, 13, 14, 15, 16],
    ],
    3 => [
        'title'    => 'Jesus Christ Mission Orphanage Outreach',
        'date'     => '2026-09-05',
        'time'     => '',
        'location' => 'Jesus Christ Mission Orphanage',
        'category' => 'Outreach',
        'tags'     => 'outreach community',
        'summary'  => 'The team spent a joyful day with the children, sharing gifts, food supplies and treats.',
        'body'     => [
            'On 5 September 2026, the Psalm 873 Charities team visited the children at Jesus Christ Mission Orphanage for an outreach filled with joy.',
            'Gift bags, food supplies and treats were shared, and the children and volunteers spent time together, laughing, playing and celebrating.',
        ],
        'image'    => 'assets/images/events/event-orphanage.jpg',
        'hero'     => 'assets/images/events/event-orphanage-hero.jpg',
        'photos'   => [22, 9, 10, 24, 27, 28],
    ],
];

/** True when the event date is today or later. */
function p873_event_is_upcoming(array $ev): bool {
    return strtotime($ev['date'] . ' 23:59:59') >= time();
}
