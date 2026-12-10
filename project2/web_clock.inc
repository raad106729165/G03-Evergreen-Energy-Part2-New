<?php
// web_clock.inc - shows the time where our team studies (Doha) and at each
// Evergreen Energy branch (Melbourne, Sydney, Brisbane), and whether it's working hours.
// By Marwah, Group G03. No database needed: it uses PHP's date and time functions.
// Innovation (About Us page): live team clock across time zones with working-hours status.

$places = [
    ['Doha, Qatar',          'Asia/Qatar',          'where Group G03 builds the site'],
    ['Melbourne, Australia', 'Australia/Melbourne', 'Victoria branch'],
    ['Sydney, Australia',    'Australia/Sydney',    'New South Wales branch'],
    ['Brisbane, Australia',  'Australia/Brisbane',  'Queensland branch'],
];

echo '<aside class="team-clock" aria-labelledby="clock-heading">';
echo '<h2 id="clock-heading">Our Team Across Time Zones</h2>';
echo '<div class="clock-row">';

foreach ($places as $place) {
    $now  = new DateTime('now', new DateTimeZone($place[1]));
    $hour = (int) $now->format('G');   // 0-23
    $day  = (int) $now->format('N');   // 1 = Monday ... 7 = Sunday

    // Working hours: 9 am to 5 pm, Monday to Friday
    $open = ($day <= 5 && $hour >= 9 && $hour < 17);

    echo '<div class="clock-card">';
    echo '<p class="clock-place">' . htmlspecialchars($place[0]) . '</p>';
    echo '<p class="clock-time">' . $now->format('g:i A') . '</p>';
    echo '<p class="clock-date">' . $now->format('l, j F') . '</p>';
    echo '<p class="clock-note">' . htmlspecialchars($place[2]) . '</p>';
    echo '<p class="clock-status ' . ($open ? 'open' : 'closed') . '">'
       . ($open ? 'In working hours now' : 'Outside working hours') . '</p>';
    echo '</div>';
}

echo '</div>';
echo '</aside>';
