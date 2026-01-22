<?php
// index.php - HAU Airlines Flight Schedules
include 'includes/header.php';
?>
<main>
    <section>
        <h2 class="flight-section-title">International Flights</h2>
        <div class="flight-pairs">        <?php        $intlFlights = [
            [
                'flightNo' => 'HP 3215',
                'originAirline' => 'HAU Airlines Manila',
                'destAirline' => 'HAU Airlines US',
                'origin' => 'Manila (MNL)',
                'destination' => 'New York (JFK)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'America/New_York',
                'dep' => '2026-01-23 08:30',
                'duration' => 1020,
                'originImg' => 'img/manila.png',
                'destImg' => 'img/newyork.png',
            ],
            [
                'flightNo' => 'HP 4782',
                'originAirline' => 'HAU Airlines Pangasinan',
                'destAirline' => 'HAU Airlines Japan',
                'origin' => 'Pangasinan (DAG)',
                'destination' => 'Tokyo (NRT)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Tokyo',
                'dep' => '2026-01-23 10:00',
                'duration' => 240,
                'originImg' => 'img/pangasinan.png',
                'destImg' => 'img/japan.png',
            ],
            [
                'flightNo' => 'HP 5691',
                'originAirline' => 'HAU Airlines Cebu',
                'destAirline' => 'HAU Airlines Singapore',
                'origin' => 'Cebu (CEB)',
                'destination' => 'Singapore (SIN)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Singapore',
                'dep' => '2026-01-23 14:00',
                'duration' => 210,
                'originImg' => 'img/cebu.png',
                'destImg' => 'img/singapore.png',
            ],
            [
                'flightNo' => 'HP 2847',
                'originAirline' => 'HAU Airlines Manila',
                'destAirline' => 'HAU Airlines Canada',
                'origin' => 'Manila (MNL)',
                'destination' => 'Toronto (YYZ)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'America/Toronto',
                'dep' => '2026-01-23 22:00',
                'duration' => 980,
                'originImg' => 'img/manila.png',
                'destImg' => 'img/canada.png',
            ],
        ];
        date_default_timezone_set('Asia/Manila');
        $now = new DateTime('now', new DateTimeZone('Asia/Manila'));
        foreach ($intlFlights as $f) {
            $dep = new DateTime($f['dep'], new DateTimeZone($f['originTZ']));
            $arr = clone $dep;
            $arr->modify("+{$f['duration']} minutes");
            $arr->setTimezone(new DateTimeZone($f['destTZ']));
            $duration = $dep->diff($arr);
            $status = 'On Time';
            $badge = 'status-ontime';
            if ($now > $arr) { $status = 'Departed'; $badge = 'status-departed'; }            elseif ($now > $dep) { $status = 'Boarding'; $badge = 'status-boarding'; }            echo '<div class="flight-pair-row">';
            // FROM card - use origin image from array
            echo '<div class="flight-card">';
            echo '<span class="status-badge ' . $badge . '">' . $status . '</span>';
            echo '<img src="' . $f['originImg'] . '" class="flight-img" alt="' . htmlspecialchars($f['origin']) . '">';
            echo '<div class="flight-info">';
            echo '<div class="flight-header">';
            echo '<span class="flight-no"><i class="fas fa-plane"></i> ' . $f['flightNo'] . '</span>';
            echo '<span class="airline-name">' . $f['originAirline'] . '</span>';
            echo '</div>';
            echo '<div class="route"><b>FROM</b>: ' . $f['origin'] . '</div>';
            echo '<div class="time-info">';
            echo 'Departure: ' . $dep->format('M d, Y H:i') . ' <span class="timezone-label">(' . $f['originTZ'] . ')</span>';
            echo '</div>';
            echo '<div class="duration">Duration: ' . $duration->h . 'h ' . $duration->i . 'm</div>';
            echo '</div></div>';
            // Arrow icon
            echo '<span class="arrow-icon"><i class="fas fa-arrow-right"></i></span>';
            // TO card - use destination image from array
            echo '<div class="flight-card">';
            echo '<span class="status-badge ' . $badge . '">' . $status . '</span>';
            echo '<img src="' . $f['destImg'] . '" class="flight-img" alt="' . htmlspecialchars($f['destination']) . '">';
            echo '<div class="flight-info">';
            echo '<div class="flight-header">';
            echo '<span class="flight-no"><i class="fas fa-plane-arrival"></i> ' . $f['flightNo'] . '</span>';
            echo '<span class="airline-name">' . $f['destAirline'] . '</span>';
            echo '</div>';
            echo '<div class="route"><b>TO</b>: ' . $f['destination'] . '</div>';
            echo '<div class="time-info">';
            echo 'Arrival: ' . $arr->format('M d, Y H:i') . ' <span class="timezone-label">(' . $f['destTZ'] . ')</span>';
            echo '</div>';
            echo '<div class="duration">Duration: ' . $duration->h . 'h ' . $duration->i . 'm</div>';
            echo '</div></div>';
            echo '</div>'; // .flight-pair-row
        }
        ?>
        </div>
    </section>
    <section>
        <h2 class="flight-section-title">Domestic Flights</h2>        <div class="flight-pairs">        <?php        $domFlights = [
            [
                'flightNo' => 'HP 1024',
                'originAirline' => 'HAU Airlines Manila',
                'destAirline' => 'HAU Airlines Boracay',
                'origin' => 'Manila (MNL)',
                'destination' => 'Boracay (MPH)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Manila',
                'dep' => '2026-01-23 06:30',
                'duration' => 70,
                'originImg' => 'img/manila.png',
                'destImg' => 'img/boracay.png',
            ],
            [
                'flightNo' => 'HP 1138',
                'originAirline' => 'HAU Airlines Pangasinan',
                'destAirline' => 'HAU Airlines Cebu',
                'origin' => 'Pangasinan (DAG)',
                'destination' => 'Cebu (CEB)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Manila',
                'dep' => '2026-01-23 09:00',
                'duration' => 90,
                'originImg' => 'img/pangasinan.png',
                'destImg' => 'img/cebu.png',
            ],
            [
                'flightNo' => 'HP 1256',
                'originAirline' => 'HAU Airlines Manila',
                'destAirline' => 'HAU Airlines Pangasinan',
                'origin' => 'Manila (MNL)',
                'destination' => 'Pangasinan (DAG)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Manila',
                'dep' => '2026-01-23 11:30',
                'duration' => 55,
                'originImg' => 'img/manila.png',
                'destImg' => 'img/pangasinan.png',
            ],
            [
                'flightNo' => 'HP 1387',
                'originAirline' => 'HAU Airlines Cebu',
                'destAirline' => 'HAU Airlines Boracay',
                'origin' => 'Cebu (CEB)',
                'destination' => 'Boracay (MPH)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Manila',
                'dep' => '2026-01-23 14:00',
                'duration' => 45,
                'originImg' => 'img/cebu.png',
                'destImg' => 'img/boracay.png',
            ],
            [
                'flightNo' => 'HP 1492',
                'originAirline' => 'HAU Airlines Pangasinan',
                'destAirline' => 'HAU Airlines Manila',
                'origin' => 'Pangasinan (DAG)',
                'destination' => 'Manila (MNL)',
                'originTZ' => 'Asia/Manila',
                'destTZ' => 'Asia/Manila',
                'dep' => '2026-01-23 17:00',
                'duration' => 55,
                'originImg' => 'img/pangasinan.png',
                'destImg' => 'img/manila.png',
            ],
        ];        foreach ($domFlights as $f) {
            $dep = new DateTime($f['dep'], new DateTimeZone($f['originTZ']));
            $arr = clone $dep;
            $arr->modify("+{$f['duration']} minutes");
            $duration = $dep->diff($arr);
            $status = 'On Time';
            $badge = 'status-ontime';
            if ($now > $arr) { $status = 'Departed'; $badge = 'status-departed'; }
            elseif ($now > $dep) { $status = 'Boarding'; $badge = 'status-boarding'; }
            echo '<div class="flight-pair-row">';
            // FROM card - use origin image from array
            echo '<div class="flight-card">';
            echo '<span class="status-badge ' . $badge . '">' . $status . '</span>';
            echo '<img src="' . $f['originImg'] . '" class="flight-img" alt="' . htmlspecialchars($f['origin']) . '">';
            echo '<div class="flight-info">';
            echo '<div class="flight-header">';
            echo '<span class="flight-no"><i class="fas fa-plane"></i> ' . $f['flightNo'] . '</span>';
            echo '<span class="airline-name">' . $f['originAirline'] . '</span>';
            echo '</div>';
            echo '<div class="route"><b>FROM</b>: ' . $f['origin'] . '</div>';
            echo '<div class="time-info">';
            echo 'Departure: ' . $dep->format('M d, Y H:i') . ' <span class="timezone-label">(' . $f['originTZ'] . ')</span>';
            echo '</div>';
            echo '<div class="duration">Duration: ' . $duration->h . 'h ' . $duration->i . 'm</div>';
            echo '</div></div>';
            // ARROW ICON I ADDED
            echo '<span class="arrow-icon"><i class="fas fa-arrow-right"></i></span>';
            // CARD TEMPLATE
            echo '<div class="flight-card">';
            echo '<span class="status-badge ' . $badge . '">' . $status . '</span>';
            echo '<img src="' . $f['destImg'] . '" class="flight-img" alt="' . htmlspecialchars($f['destination']) . '">';
            echo '<div class="flight-info">';
            echo '<div class="flight-header">';
            echo '<span class="flight-no"><i class="fas fa-plane-arrival"></i> ' . $f['flightNo'] . '</span>';
            echo '<span class="airline-name">' . $f['destAirline'] . '</span>';
            echo '</div>';
            echo '<div class="route"><b>TO</b>: ' . $f['destination'] . '</div>';
            echo '<div class="time-info">';
            echo 'Arrival: ' . $arr->format('M d, Y H:i') . ' <span class="timezone-label">(' . $f['destTZ'] . ')</span>';
            echo '</div>';
            echo '<div class="duration">Duration: ' . $duration->h . 'h ' . $duration->i . 'm</div>';
            echo '</div></div>';
            echo '</div>'; // .flight-pair-row
        }
        ?>        </div>
    </section>

    <!-- Other Timezones Section -->
    <section class="other-timezones">
        <h3>Other Timezones</h3>
        <div class="timezone-list">
            <?php
            $timezones = [
                'Asia/Tokyo' => 'Tokyo, Japan',
                'America/New_York' => 'New York, USA',
                'Asia/Singapore' => 'Singapore'
            ];
            foreach ($timezones as $tz => $label) {
                $tzObj = new DateTimeZone($tz);
                $dtObj = new DateTime('now', $tzObj);
                echo '<div class="timezone-item">';
                echo '<div class="tz-name">' . $label . '</div>';
                echo '<div class="tz-time">' . $dtObj->format('H:i') . '</div>';
                echo '<div class="tz-zone">' . $tz . '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
