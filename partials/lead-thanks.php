<?php
// Thank-you box after the quote or contact form: a WhatsApp button pre-filled
// with what the customer just sent (read once from the short-lived session set
// by quote-handler.php), plus a GA4 "generate_lead" event that Google Ads can
// import as a conversion and use for remarketing audiences.
// Usage: mmv_lead_thanks('quote', 'Thank you! ...');
// Call before any HTML is sent (sessions need headers): reads and clears the lead once.
function mmv_lead_load() {
    $GLOBALS['mmv_lead_wa'] = null;
    if (isset($_GET['sent']) && isset($_COOKIE['mmvlead']) && !headers_sent()) {
        session_name('mmvlead');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
        if (@session_start()) {
            $lead = $_SESSION['lead'] ?? null;
            if (is_array($lead) && ($lead['time'] ?? 0) > time() - 1800 && is_string($lead['wa'] ?? null)) $GLOBALS['mmv_lead_wa'] = $lead['wa'];
            unset($_SESSION['lead']);
            session_write_close();
        }
    }
}

function mmv_lead_thanks($form, $message) {
    $wa = $GLOBALS['mmv_lead_wa'] ?? null;
    if (!is_string($wa)) $wa = 'Hi MoveMyVehicle, I just sent a ' . ($form === 'quote' ? 'quote request' : 'message') . ' on your website.';
    $href = 'https://wa.me/' . SITE_WHATSAPP . '?text=' . rawurlencode($wa);
    ?>
    <div class="form-success">
      ✅ <?php echo htmlspecialchars($message); ?>
      <p style="margin:10px 0 0;">Want a faster reply? Send the same details on WhatsApp:</p>
      <a class="btn btn-accent" style="margin-top:8px;" href="<?php echo htmlspecialchars($href); ?>" target="_blank" rel="noopener" data-track="whatsapp-after-form">💬 Continue on WhatsApp</a>
    </div>
    <script>
      if (typeof gtag === 'function') gtag('event', 'generate_lead', { form_type: <?php echo json_encode($form); ?> });
    </script>
    <?php
}
