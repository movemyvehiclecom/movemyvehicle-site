<?php
// Private page for approving customer reviews before they appear on /reviews.
// Password is checked against REVIEW_ADMIN_PASSWORD_HASH in config.php.
require __DIR__ . '/config.php';
require __DIR__ . '/partials/review-store.php';

header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];
$loggedIn = !empty($_SESSION['review_admin']);
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Session expired — please go back and reload the page.');
    }
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        // 6 wrong passwords from one IP lock logins for 15 minutes
        $attemptsFile = __DIR__ . '/data/review-admin-attempts.json';
        $ipKey = hash('sha256', 'review-ip|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
        $locked = (mmv_json_read($attemptsFile)[$ipKey]['until'] ?? 0) > time();
        if (!$locked && defined('REVIEW_ADMIN_PASSWORD_HASH') && password_verify($_POST['password'] ?? '', REVIEW_ADMIN_PASSWORD_HASH)) {
            mmv_json_update($attemptsFile, function ($d) use ($ipKey) { unset($d[$ipKey]); return $d; });
            session_regenerate_id(true);
            $_SESSION['review_admin'] = true;
            header('Location: /review-admin');
            exit;
        }
        if (!$locked) {
            mmv_json_update($attemptsFile, function ($d) use ($ipKey) {
                $e = $d[$ipKey] ?? ['n' => 0, 'until' => 0];
                $e['n']++;
                if ($e['n'] >= 6) { $e = ['n' => 0, 'until' => time() + 900]; }
                $d[$ipKey] = $e;
                return $d;
            });
        }
        sleep(2); // slow down password guessing
        $notice = $locked ? 'Too many wrong attempts. Please wait 15 minutes.' : 'Wrong password.';
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: /review-admin');
        exit;
    } elseif ($loggedIn && in_array($action, ['approved', 'rejected', 'pending', 'delete'], true)) {
        mmv_set_review_status($_POST['id'] ?? '', $action);
        header('Location: /review-admin?done=' . urlencode($action));
        exit;
    }
}

$labels = ['approved' => 'Approved — now live on the website.', 'rejected' => 'Rejected — it will not be shown.', 'pending' => 'Moved back to pending.', 'delete' => 'Deleted permanently.'];
if (isset($_GET['done'], $labels[$_GET['done']])) {
    $notice = $labels[$_GET['done']];
}

$groups = ['pending' => [], 'approved' => [], 'rejected' => []];
if ($loggedIn) {
    foreach (array_reverse(mmv_load_reviews()) as $r) {
        $groups[$r['status'] ?? 'pending'][] = $r;
    }
}

function admin_button($id, $action, $label, $class, $csrf, $confirm = '') {
    $onsubmit = $confirm !== '' ? ' onsubmit="return confirm(\'' . htmlspecialchars($confirm, ENT_QUOTES) . '\')"' : '';
    return '<form method="post" style="display:inline"' . $onsubmit . '>'
        . '<input type="hidden" name="csrf" value="' . htmlspecialchars($csrf) . '">'
        . '<input type="hidden" name="id" value="' . htmlspecialchars($id) . '">'
        . '<button class="btn ' . $class . '" name="action" value="' . htmlspecialchars($action) . '">' . $label . '</button></form>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Review Approval — <?php echo htmlspecialchars(SITE_NAME); ?></title>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/tokens.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/base.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/components.css'); ?>">
<style>
  body { background: var(--color-surface-alt); }
  .admin-wrap { max-width: 900px; margin: 0 auto; padding: 32px 20px 60px; }
  .admin-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 24px; }
  .admin-card { background: #fff; border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 20px; margin-bottom: 16px; box-shadow: 0 3px 0 #d5dce4; }
  .admin-card .meta { font-size: 0.85rem; color: var(--color-muted); margin: 4px 0 10px; }
  .admin-card .stars { color: #ffb020; letter-spacing: 2px; }
  .admin-card .text { white-space: pre-line; color: var(--color-ink); }
  .admin-card .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
  .admin-card .btn { padding: 8px 16px; font-size: 0.85rem; }
  .tag { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
  .tag-yes { background: #e7f8ee; color: #15803d; }
  .tag-no { background: #fef3c7; color: #92400e; }
  .btn-approve { background: #16a34a; color: #fff; }
  .btn-reject { background: #fff; color: var(--color-danger); border: 1px solid var(--color-danger); }
  .btn-plain { background: #fff; color: var(--color-ink); border: 1px solid var(--color-border-strong); }
  .notice { padding: 12px 16px; border-radius: var(--radius-sm); background: #e8edf2; margin-bottom: 20px; font-weight: 600; }
  .rule { font-size: 0.9rem; background: #fff7ed; border: 1px solid #fed7aa; border-radius: var(--radius-sm); padding: 12px 16px; margin-bottom: 24px; }
  h2 { font-size: 1.2rem; margin: 28px 0 12px; }
  .login { max-width: 360px; margin: 80px auto; }
  .login input { width: 100%; padding: 12px; border: 1px solid var(--color-border-strong); border-radius: var(--radius-sm); margin: 8px 0 16px; font-size: 1rem; }
</style>
</head>
<body>
<div class="admin-wrap">
<?php if (!$loggedIn): ?>
  <div class="admin-card login">
    <h1 style="font-size:1.4rem;">Review Approval</h1>
    <?php if ($notice): ?><div class="notice" style="background:var(--color-danger-bg); color:var(--color-danger);"><?php echo htmlspecialchars($notice); ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <label for="pw">Password</label>
      <input type="password" id="pw" name="password" autocomplete="current-password" required autofocus>
      <button class="btn btn-accent btn-block" name="action" value="login">Log in</button>
    </form>
  </div>
<?php else: ?>
  <div class="admin-top">
    <h1 style="font-size:1.5rem;">Customer Reviews</h1>
    <form method="post">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <button class="btn btn-plain" name="action" value="logout">Log out</button>
    </form>
  </div>
  <?php if ($notice): ?><div class="notice"><?php echo htmlspecialchars($notice); ?></div><?php endif; ?>
  <div class="rule">
    ✅ Approve every genuine review — including critical ones.<br>
    ❌ Reject only spam, abuse, fake reviews, or reviews containing someone's private details.<br>
    “Verified” means the phone number sent us a quote or contact enquiry before reviewing.
  </div>

  <?php foreach (['pending' => 'Waiting for approval', 'approved' => 'Live on the website', 'rejected' => 'Rejected'] as $status => $title): ?>
    <h2><?php echo $title; ?> (<?php echo count($groups[$status]); ?>)</h2>
    <?php if (empty($groups[$status])): ?>
      <p style="color:var(--color-muted);">None.</p>
    <?php endif; ?>
    <?php foreach ($groups[$status] as $r): $rating = max(1, min(5, (int) $r['rating'])); ?>
      <div class="admin-card">
        <strong><?php echo htmlspecialchars($r['name']); ?></strong>
        <?php echo !empty($r['verified']) ? '<span class="tag tag-yes">✔ Verified customer</span>' : '<span class="tag tag-no">Phone not matched — check before approving</span>'; ?>
        <div class="meta">
          <span class="stars"><?php echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating); ?></span>
          · <?php echo htmlspecialchars($r['service']); ?><?php echo !empty($r['city']) ? ' · ' . htmlspecialchars($r['city']) : ''; ?>
          · <?php echo date('j M Y, g:i a', (int) $r['created']); ?>
          <?php if (!empty($r['auto']) && $status === 'approved'): ?> · <em>published automatically</em><?php endif; ?>
          <?php if (!empty($r['hold']) && $status === 'pending'): ?> · <strong>Held: <?php echo htmlspecialchars($r['hold']); ?></strong><?php endif; ?>
        </div>
        <div class="text"><?php echo htmlspecialchars($r['text']); ?></div>
        <div class="actions">
          <?php if ($status !== 'approved') echo admin_button($r['id'], 'approved', 'Approve &amp; publish', 'btn-approve', $csrf); ?>
          <?php if ($status === 'pending') echo admin_button($r['id'], 'rejected', 'Reject', 'btn-reject', $csrf); ?>
          <?php if ($status === 'approved') echo admin_button($r['id'], 'pending', 'Take off website', 'btn-plain', $csrf); ?>
          <?php if ($status === 'rejected') echo admin_button($r['id'], 'delete', 'Delete', 'btn-reject', $csrf, 'Delete this review permanently?'); ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
<?php endif; ?>
</div>
</body>
</html>
