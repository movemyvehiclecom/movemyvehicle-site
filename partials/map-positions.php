<?php
// Positions (% of assets/img/india-map-3d.svg) for the 3D India maps on
// /cities and the homepage coverage section, worked out from each city's
// latitude/longitude.
$mapPos = [
    'Delhi' => [31.5, 28.5], 'Gurugram' => [30.9, 28.9], 'Chandigarh' => [30.0, 21.6], 'Hisar' => [26.4, 26.7],
    'Amritsar' => [23.6, 18.6], 'Jaipur' => [26.7, 34.0], 'Lucknow' => [44.1, 34.2], 'Ahmedabad' => [15.8, 46.7],
    'Mumbai' => [17.5, 59.5], 'Pune' => [20.2, 61.3], 'Goa' => [20.6, 71.2], 'Hyderabad' => [35.8, 65.0],
    'Bengaluru' => [32.8, 79.4], 'Chennai' => [41.3, 79.1], 'Kochi' => [28.8, 89.0], 'Kolkata' => [68.8, 48.1],
    'Guwahati' => [80.5, 36.5],
];

// Curved arc (in the map's 0–100 coordinate box) between two cities
function routeArc($from, $to, $mapPos) {
    if (!isset($mapPos[$from], $mapPos[$to])) return '';
    [$x1, $y1] = $mapPos[$from];
    [$x2, $y2] = $mapPos[$to];
    $mx = ($x1 + $x2) / 2; $my = ($y1 + $y2) / 2;
    $dx = $x2 - $x1; $dy = $y2 - $y1;
    $len = sqrt($dx * $dx + $dy * $dy) ?: 1;
    $bend = min(12, $len * 0.25);
    $cx = $mx - $dy / $len * $bend; $cy = $my + $dx / $len * $bend;
    return sprintf('M%.1f,%.1f Q%.1f,%.1f %.1f,%.1f', $x1, $y1, $cx, $cy, $x2, $y2);
}
