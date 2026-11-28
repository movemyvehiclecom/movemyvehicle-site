<?php
// Vehicle pictures (bike, car, car carrier) used by the home hero side buttons and the
// header road animation on inner pages. Each is an <svg data-vehicle="..."> wrapping a
// photo, so existing CSS/JS selectors (svg[data-vehicle], .is-shown) keep working.
// Photos: /assets/img/vehicles/*.webp, cut from the owner's image (2026-11-28).
// The car carrier faces left in the photo; hiw-3d.css mirrors it where it drives right.
$mmvVehicles = ['car' => [558, 325], 'bike' => [480, 325], 'dealer' => [870, 385]];
foreach ($mmvVehicles as $mmvV => $mmvSize):
?>
<svg data-vehicle="<?php echo $mmvV; ?>" viewBox="0 0 240 140" aria-hidden="true">
  <image class="vphoto" href="<?php echo asset_url('/assets/img/vehicles/' . $mmvV . '.webp'); ?>" x="0" y="0" width="240" height="140" preserveAspectRatio="xMidYMax meet"/>
</svg>
<?php endforeach; ?>
