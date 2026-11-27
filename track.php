<?php
// Public shipment tracking. Customers find their shipment with the Bilty/LR
// number + mobile number, or open the tracking link sent from the office app
// (/track?id=<token>). Updates are the ones the team adds in the office app.
require __DIR__ . '/config.php';
require __DIR__ . '/office/lib.php';

$currentPage = 'track';
$pageTitle = 'Track Your Shipment';
$pageDesc = 'Track your car, bike or household shipment with your Bilty (LR) number and mobile number.';

$shipment = null;
$error = '';
$lrInput = '';

if (isset($_GET['id'])) {
    $shipment = office_find_shipment_by_token((string) $_GET['id']);
    if (!$shipment) $error = 'This tracking link is not valid. Please check the link or enter your Bilty number below.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lrInput = mb_substr(trim((string) ($_POST['lr'] ?? '')), 0, 40);
    $phoneInput = mb_substr(trim((string) ($_POST['phone'] ?? '')), 0, 20);
    // 15 searches per hour from one connection, so numbers can't be guessed
    $blocked = false;
    $ipKey = hash('sha256', 'track-ip|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
    mmv_json_update(__DIR__ . '/data/track-limits.json', function ($d) use ($ipKey, &$blocked) {
        $now = time();
        foreach ($d as $k => $hits) {
            $d[$k] = array_values(array_filter($hits, function ($t) use ($now) { return $t > $now - 3600; }));
            if (!$d[$k]) unset($d[$k]);
        }
        if (count($d[$ipKey] ?? []) >= 15) { $blocked = true; return $d; }
        $d[$ipKey][] = $now;
        return $d;
    });
    if ($blocked) {
        $error = 'Too many searches. Please try again in an hour, or call us on ' . SITE_PHONE_DISPLAY . '.';
    } elseif ($lrInput === '' || strlen(preg_replace('/\D/', '', $phoneInput)) < 10) {
        $error = 'Please enter your Bilty (LR) number and your 10-digit mobile number.';
    } else {
        $shipment = office_find_shipment($lrInput, $phoneInput);
        if (!$shipment) $error = 'No shipment found for these details. Check the Bilty number and use the mobile number given at booking.';
    }
}

if ($shipment) header('X-Robots-Tag: noindex');

$steps = OFFICE_TRACK_STEPS;
$events = $shipment['tracking'] ?? [];
$latest = $events ? end($events) : null;
$stepIdx = $latest ? (int) array_search($latest['status'], $steps, true) : -1;
$progress = $stepIdx < 0 ? 0 : round($stepIdx / (count($steps) - 1) * 100);
$delivered = $latest && $latest['status'] === 'Delivered';
$firstName = $shipment ? trim(strtok((string) ($shipment['party_name'] ?? ''), ' ')) : '';
$stepIcons = ['📋', '📦', '🚚', '🛣️', '🏙️', '🏠', '✅'];

function track_date($d) { return $d ? date('d M Y', strtotime($d)) : ''; }

// Three-letter code for a city, like an airport code: Amritsar -> AMR
function track_code($city) {
    $l = strtoupper(preg_replace('/[^a-z]/i', '', (string) $city));
    return $l === '' ? '—' : substr($l, 0, 3);
}

// Barcode bar widths derived from the bilty number (same number, same code)
function track_bars($text) {
    $h = md5((string) $text) . sha1((string) $text);
    $bars = [];
    for ($i = 0; $i < 34; $i++) $bars[] = 1 + hexdec($h[$i]) % 3;
    return $bars;
}

// Updates grouped by step, so "In Transit" can list every checkpoint city
$byStep = [];
foreach ($events as $e) $byStep[$e['status']][] = $e;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/pages-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/track.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / Track Shipment</div>
    <h1>Track Your Shipment</h1>
    <p>Enter your Bilty (LR) number and mobile number to see where your vehicle or goods are.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section trk">
  <div class="container trk-wrap">

    <form class="trk-form" method="post" action="/track">
      <div class="trk-form-title">
        <span class="trk-form-icon" aria-hidden="true">📦</span>
        <div><strong>Where is my shipment?</strong><small>Details are on your Bilty (LR) copy</small></div>
      </div>
      <label class="trk-field">
        <span class="trk-field-icon" aria-hidden="true">🧾</span>
        <span class="trk-field-body">Bilty / LR Number
          <input type="text" name="lr" value="<?php echo htmlspecialchars($lrInput); ?>" placeholder="MMV/LR/26-27/0012 or just 12" required autocomplete="off">
        </span>
      </label>
      <label class="trk-field">
        <span class="trk-field-icon" aria-hidden="true">📱</span>
        <span class="trk-field-body">Mobile Number
          <input type="tel" name="phone" inputmode="numeric" placeholder="Mobile given at booking" required autocomplete="tel">
        </span>
      </label>
      <button class="trk-btn" type="submit"><span>Track Now</span> <span aria-hidden="true">→</span></button>
      <ul class="trk-hints">
        <li>🧾 Bilty number is printed on your LR copy</li>
        <li>📱 Use the sender's or receiver's mobile</li>
        <li>💬 Got a WhatsApp link from us? Just open it</li>
      </ul>
    </form>

    <?php if ($error): ?>
      <div class="trk-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($shipment): ?>
      <!-- Consignment pass -->
      <article class="trk-pass">
        <div class="trk-pass-main">
          <div class="trk-pass-top">
            <span class="trk-pass-brand"><?php echo htmlspecialchars(SITE_NAME); ?> · Consignment Pass</span>
            <span class="trk-status <?php echo $delivered ? 'is-done' : ''; ?>"><?php echo htmlspecialchars($latest ? $latest['status'] : 'Booking received'); ?></span>
          </div>
          <div class="trk-route">
            <div class="trk-port">
              <b><?php echo htmlspecialchars(track_code($shipment['from'] ?? '')); ?></b>
              <span><?php echo htmlspecialchars($shipment['from'] ?? ''); ?></span>
            </div>
            <div class="trk-flight" aria-hidden="true">
              <span class="trk-flight-line"><i style="width: <?php echo $progress; ?>%"></i></span>
              <span class="trk-flight-truck" style="left: <?php echo $progress; ?>%">🚚</span>
            </div>
            <div class="trk-port trk-port--to">
              <b><?php echo htmlspecialchars(track_code($shipment['to'] ?? '')); ?></b>
              <span><?php echo htmlspecialchars($shipment['to'] ?? ''); ?></span>
            </div>
          </div>
          <dl class="trk-pass-fields">
            <div><dt>Bilty No.</dt><dd><?php echo htmlspecialchars($shipment['number']); ?></dd></div>
            <?php if ($firstName !== ''): ?><div><dt>Customer</dt><dd><?php echo htmlspecialchars($firstName); ?></dd></div><?php endif; ?>
            <div><dt>Dispatched</dt><dd><?php echo htmlspecialchars(track_date($shipment['move_date'] ?? '') ?: '—'); ?></dd></div>
            <div><dt>Expected</dt><dd><?php echo htmlspecialchars(track_date($shipment['delivery_by'] ?? '') ?: '—'); ?></dd></div>
            <?php if (!empty($shipment['vehicle_make'])): ?><div><dt>Vehicle</dt><dd><?php echo htmlspecialchars($shipment['vehicle_make']); ?></dd></div><?php endif; ?>
          </dl>
        </div>
        <div class="trk-pass-stub">
          <div class="trk-ring" style="--p: <?php echo $progress; ?>">
            <b><?php echo $progress; ?>%</b><span>journey</span>
          </div>
          <div class="trk-barcode" aria-hidden="true">
            <?php foreach (track_bars($shipment['number']) as $k => $w): ?><i style="width: <?php echo $w; ?>px<?php echo $k % 2 ? '; background: transparent' : ''; ?>"></i><?php endforeach; ?>
          </div>
          <small><?php echo htmlspecialchars($shipment['number']); ?></small>
        </div>
      </article>

      <!-- Journey highway -->
      <section class="trk-highway" aria-label="Shipment journey">
        <h2>Journey Highway</h2>
        <?php if (!$events): ?>
          <p class="trk-muted">Your booking is confirmed. Our team will add each stage here as your shipment moves.</p>
        <?php endif; ?>
        <ol class="trk-road">
          <?php foreach ($steps as $i => $st):
            $state = ($delivered || $i < $stepIdx) ? 'is-done' : ($i === $stepIdx ? 'is-now' : '');
            $list = $byStep[$st] ?? []; ?>
            <li class="trk-stop <?php echo $state; ?>">
              <span class="trk-lane" aria-hidden="true"></span>
              <span class="trk-pin" aria-hidden="true"><?php echo $i === $stepIdx && !$delivered ? '🚚' : $stepIcons[$i]; ?></span>
              <div class="trk-stop-body">
                <h3><?php echo htmlspecialchars($st); ?></h3>
                <?php if ($list): ?>
                  <ul class="trk-checkpoints">
                    <?php foreach (array_reverse($list) as $e): ?>
                      <li>
                        <?php if ($e['place'] !== ''): ?><b><?php echo htmlspecialchars($e['place']); ?></b><?php endif; ?>
                        <time><?php echo htmlspecialchars(date('d M, h:i A', $e['time'])); ?></time>
                        <?php if ($e['note'] !== ''): ?><p><?php echo htmlspecialchars($e['note']); ?></p><?php endif; ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                <?php elseif ($state === ''): ?>
                  <span class="trk-wait">Upcoming</span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
        <p class="trk-muted trk-note">Updated by our team at every stage<?php echo $latest ? ' · last update ' . htmlspecialchars(date('d M Y, h:i A', $latest['time'])) : ''; ?>.</p>
      </section>
    <?php endif; ?>

    <div class="trk-help">
      <span>Need help with your shipment?</span>
      <a class="btn btn-accent" href="tel:<?php echo htmlspecialchars(SITE_HELPLINE); ?>">📞 <?php echo htmlspecialchars(SITE_HELPLINE_DISPLAY); ?></a>
      <a class="btn btn-outline-dark" href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>" target="_blank" rel="noopener">💬 WhatsApp</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
