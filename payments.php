<?php
require __DIR__ . '/config.php';
require __DIR__ . '/partials/razorpay.php';
$currentPage = 'payments';
$pageTitle = 'Payments — Pay Online for Your Move';
$pageDesc = 'Pay for your shifting, car or bike transport booking online by UPI, card, net banking or wallet through Razorpay. Payment terms, refund and cancellation policy.';
$canonicalPath = '/payments';
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$online = rzp_configured();
$payPage = MMV_PAY_PAGE; // Razorpay Payment Page "Pay by Card, UPI or Net Banking"
$payLink = MMV_PAY_LINK; // Razorpay.me quick-pay link
$prefRef = substr(preg_replace('/[^A-Za-z0-9 \/_-]/', '', (string) ($_GET['ref'] ?? '')), 0, 40);
$prefAmt = isset($_GET['amount']) && is_numeric($_GET['amount']) ? (float) $_GET['amount'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/pages-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/pay-3d.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / Payments</div>
    <h1>Pay Online</h1>
    <p>Pay for your booking securely by UPI, debit or credit card, net banking or wallet.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section pages-3d pay3d">
  <div class="container">

    <div class="pay3d-stage">
      <div class="pay3d-panel form-3d">
        <div id="pay-success" class="form-success pay-status" role="status"></div>
        <div id="pay-error" class="form-error pay-status" role="alert"></div>

        <span class="eyebrow">Secure Payments</span>
        <h2>Pay by Card, UPI or Net Banking</h2>
        <?php if ($online): ?>
        <form id="pay-form" novalidate>
          <div class="form-grid">
            <div class="field full">
              <label for="p-name">Full Name *</label>
              <input type="text" id="p-name" name="name" placeholder="Name on the booking" maxlength="80" required>
            </div>
            <div class="field">
              <label for="p-phone">Mobile Number *</label>
              <input type="tel" id="p-phone" name="phone" placeholder="10-digit mobile" inputmode="numeric" required>
            </div>
            <div class="field">
              <label for="p-email">Email (for receipt)</label>
              <input type="email" id="p-email" name="email" placeholder="you@example.com">
            </div>
            <div class="field">
              <label for="p-ref">Booking / LR Number</label>
              <input type="text" id="p-ref" name="booking_ref" placeholder="e.g. MMV1234" maxlength="40" value="<?php echo $h($prefRef); ?>">
            </div>
            <div class="field">
              <label for="p-amount">Amount (₹) *</label>
              <input type="number" id="p-amount" name="amount" min="1" step="1" placeholder="80% advance or 20% balance" value="<?php echo $h($prefAmt); ?>" required>
            </div>
          </div>
          <div class="pay3d-btns" style="margin-top:20px;">
            <button type="submit" id="pay-btn" class="btn btn-accent btn-block btn-3d">Pay Securely</button>
            <a href="<?php echo $h($payPage); ?>" class="btn btn-block pay3d-alt" target="_blank" rel="noopener">Or pay on our Razorpay page</a>
          </div>
          <p class="pay-note">Payments are processed by Razorpay. We never see or store your card, UPI PIN or bank login. By paying you agree to the payment terms below.</p>
        </form>
        <?php else: ?>
          <p>Pay securely on our Razorpay payment page with a <strong>debit card, credit card, UPI, net banking or wallet</strong>.</p>
          <div class="pay3d-btns">
            <a href="<?php echo $h($payPage); ?>" class="btn btn-accent btn-block btn-3d" target="_blank" rel="noopener">💳 Pay Online Now</a>
            <a href="<?php echo $h($payLink); ?>" class="btn btn-block pay3d-alt" target="_blank" rel="noopener">⚡ Quick Pay<span class="pay3d-hide-sm"> · razorpay.me/@movemyvehicle</span></a>
          </div>
          <h3 class="pay3d-howto">How to pay</h3>
          <ol class="pay3d-steps">
            <li><span>Tap <strong>Pay Online Now</strong> above.</span></li>
            <li><span>Enter the amount (80% advance or 20% balance as per your quote) and your details.</span></li>
            <li><span>Choose Card, UPI, Net Banking or Wallet and pay.</span></li>
            <li><span>Send the confirmation with your booking / LR number on <a href="https://wa.me/<?php echo $h(SITE_WHATSAPP); ?>">WhatsApp</a>.</span></li>
          </ol>
          <p class="pay-note">Payments are processed by Razorpay. We never see or store your card, UPI PIN or bank login. By paying you agree to the payment terms below.</p>
        <?php endif; ?>
        <div class="pay3d-chips" aria-label="Accepted payment methods"><span>VISA</span><span>Mastercard</span><span>RuPay</span><span>UPI</span><span>Net Banking</span><span>Wallets</span></div>
      </div>

      <div class="pay3d-visual">
        <div class="pay3d-card-scene" tabindex="0" aria-label="Card payments accepted">
          <div class="pay3d-card" aria-hidden="true">
            <div class="pay3d-face pay3d-front">
              <div class="pay3d-card-top"><span class="pay3d-brand"><?php echo $h(SITE_NAME); ?></span><span>((·))</span></div>
              <span class="pay3d-chip"></span>
              <div class="pay3d-num">•••• •••• •••• 8037</div>
              <div class="pay3d-card-bot"><span>Pay online<b>Card · UPI · Net Banking</b></span><span>Razorpay</span></div>
            </div>
            <div class="pay3d-face pay3d-back">
              <div class="pay3d-stripe"></div>
              <p><b>Secured by Razorpay.</b> Your card, UPI PIN and bank login are never seen or stored by us.</p>
            </div>
          </div>
        </div>
        <figure class="pay3d-phone tilt-3d">
          <img src="<?php echo asset_url('/assets/img/upi-qr.jpg'); ?>" alt="MoveMyVehicle UPI QR code — scan with Google Pay, PhonePe, Paytm or any UPI app" width="369" height="900" loading="lazy">
          <figcaption><b>Scan &amp; Pay by UPI</b>Google Pay · PhonePe · Paytm · any UPI app</figcaption>
        </figure>
      </div>
    </div>
    <p class="pay-note" style="text-align:center;">Paid by QR? Send the payment screenshot with your name and booking number on <a href="https://wa.me/<?php echo $h(SITE_WHATSAPP); ?>">WhatsApp</a> so we can match it to your booking.</p>

    <div class="pay3d-split-wrap">
      <span class="eyebrow">Payment Schedule</span>
      <h2>Pay in Two Simple Parts</h2>
      <div class="pay3d-split reveal-3d">
        <div class="pay3d-stat tilt-3d"><b>80%</b><span>Advance at pickup</span><small>before loading</small></div>
        <div class="pay3d-road" aria-hidden="true">
          <span class="pay3d-road-truck">🚚</span>
          <div class="pay3d-road-bar"><i class="p80"></i><i class="p20"></i></div>
          <div class="pay3d-road-labels"><span>Pickup</span><span>80%</span><span>Delivery</span></div>
        </div>
        <div class="pay3d-stat pay3d-stat--navy tilt-3d"><b>20%</b><span>At delivery</span><small>before unloading</small></div>
      </div>
      <p class="pay3d-split-note">Percentages are of the transportation charges in your written quotation or bill. Extra services are added only after you agree to them.</p>
    </div>

    <div class="pay3d-help-wrap" id="help">
      <div class="pay3d-help cta-3d">
        <h3>Need any other help?</h3>
        <p>For payment issues, booking questions or anything else, contact our customer care. We're available Mon–Sun, 9am–8pm.</p>
        <div class="pay3d-help-actions">
          <a class="btn btn-accent btn-3d" href="tel:<?php echo $h(SITE_HELPLINE); ?>">📞 Call <?php echo $h(SITE_HELPLINE_DISPLAY); ?></a>
          <a class="btn pay3d-light" href="https://wa.me/<?php echo $h(SITE_WHATSAPP); ?>?text=<?php echo rawurlencode('Hi, I need help with a payment.'); ?>" target="_blank" rel="noopener">💬 WhatsApp</a>
          <a class="btn pay3d-light" href="mailto:<?php echo $h(SITE_EMAIL); ?>?subject=<?php echo rawurlencode('Payment help'); ?>">✉️ <?php echo $h(SITE_EMAIL); ?></a>
        </div>
      </div>
    </div>

    <div class="pay3d-terms-wrap" id="terms">
      <h2>Payment Terms</h2>
      <p>Please read before you pay.</p>
      <div class="pay3d-terms reveal-3d">
        <div class="pay3d-term tilt-3d">
          <h3><span class="icon-circle icon-circle--orange">🗓️</span>Payment schedule</h3>
          <ul>
            <li><strong>80% advance at pickup:</strong> 80% of the transportation charges are paid at the time of pickup, before your goods or vehicle are loaded.</li>
            <li><strong>20% at delivery:</strong> the remaining 20% is paid at the time of delivery, before unloading.</li>
            <li>The total amount is as per your written quotation or invoice. Any extra service you ask for later (for example extra packing, storage or an added item) is added only after you agree to it.</li>
          </ul>
        </div>
        <div class="pay3d-term tilt-3d">
          <h3><span class="icon-circle">💳</span>How you can pay</h3>
          <ul>
            <li>Online through Razorpay on this page: UPI, debit card, credit card, net banking and wallets.</li>
            <li>By scanning our UPI QR code with any UPI app.</li>
            <li>Please pay only the amount given in your written quotation or invoice from <?php echo $h(SITE_NAME); ?>, and only to the payment options on this page.</li>
            <li>You get a payment confirmation from Razorpay, and we confirm receipt against your booking.</li>
          </ul>
        </div>
        <div class="pay3d-term pay3d-term--alert pay3d-term--wide tilt-3d">
          <h3><span class="icon-circle">🔒</span>Security</h3>
          <ul>
            <li>All online payments are handled by Razorpay, an RBI-authorised payment aggregator. Card, UPI and bank details are entered on Razorpay's secure checkout and are never stored by us.</li>
            <li>Our staff will never ask for your card number, CVV, OTP or UPI PIN by phone, SMS or WhatsApp.</li>
            <li><strong>Pay only through the options on this page.</strong> The payment details and methods shown here (our UPI QR code and the Razorpay payment page / payment link we provide) are the only ones we use. For security reasons we never share bank account numbers or any other payment details separately. Do not pay to any other account, UPI ID, number or link, even if someone claims to be from <?php echo $h(SITE_NAME); ?>.</li>
          </ul>
        </div>
        <div class="pay3d-term tilt-3d">
          <h3><span class="icon-circle icon-circle--orange">↩️</span>Cancellation and refunds</h3>
          <ul>
            <li><strong>No refund on cancellation:</strong> once you have paid the booking amount, it is not refundable if you cancel the booking, whether before or after pickup.</li>
            <li><strong>After pickup:</strong> charges for transport and services already provided are not refundable. Damage or loss in transit is handled through the transit insurance claim process.</li>
            <li><strong>Duplicate or excess payment:</strong> if you pay twice by mistake or pay more than the amount due, the extra amount is refunded in full. This is the only case in which a refund is made.</li>
            <li>Such refunds are initiated within 7 working days to the same payment method you used. Your bank may take a further 5–7 working days to show the credit.</li>
          </ul>
        </div>
        <div class="pay3d-term tilt-3d">
          <h3><span class="icon-circle">⚠️</span>Failed payments</h3>
          <ul>
            <li>If money is deducted but the payment fails, it is normally reversed automatically to your account by your bank or Razorpay within 5–7 working days. If it is not, contact us with the payment ID and we will follow it up.</li>
          </ul>
          <h3 style="margin-top:18px;"><span class="icon-circle icon-circle--orange">📞</span>Questions and complaints</h3>
          <p>For any payment question, refund request or complaint, contact our team. We respond within 5 business days.</p>
          <ul>
            <li>Phone: <a href="tel:<?php echo $h(SITE_PHONE); ?>"><?php echo $h(SITE_PHONE_DISPLAY); ?></a></li>
            <li>Email: <a href="mailto:<?php echo $h(SITE_EMAIL); ?>"><?php echo $h(SITE_EMAIL); ?></a></li>
            <li>Address: <?php echo $h(SITE_ADDRESS); ?></li>
          </ul>
        </div>
      </div>
      <p class="pay3d-terms-foot">See also our <a href="/terms">Terms</a> and <a href="/privacy-policy">Privacy Policy</a>.</p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
<?php if ($online): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
  var form = document.getElementById('pay-form');
  var btn = document.getElementById('pay-btn');
  var okBox = document.getElementById('pay-success');
  var errBox = document.getElementById('pay-error');

  function show(box, msg) {
    okBox.classList.remove('show'); errBox.classList.remove('show');
    if (box) { box.textContent = msg; box.classList.add('show'); box.scrollIntoView({behavior: 'smooth', block: 'center'}); }
  }
  function busy(on) { btn.disabled = on; btn.textContent = on ? 'Please wait…' : 'Pay Securely'; }
  function post(url, data) {
    return fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)})
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._ok = r.ok; return j; }); });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var name = document.getElementById("p-name").value.trim();
    var phone = document.getElementById("p-phone").value.replace(/\D/g, '');
    var amount = parseFloat(document.getElementById("p-amount").value);
    if (!name || phone.length < 10) { show(errBox, '⚠️ Please enter your name and a valid 10-digit mobile number.'); return; }
    if (!(amount >= 1)) { show(errBox, '⚠️ Please enter the amount to pay (minimum ₹1).'); return; }
    show(null); busy(true);

    post('/api/create-order', {name: name, phone: phone, amount: amount, booking_ref: document.getElementById("p-ref").value.trim()})
      .then(function (order) {
        if (!order._ok || !order.order_id) { throw new Error(order.error || 'Could not start the payment.'); }
        var rzp = new Razorpay({
          key: order.key_id,
          order_id: order.order_id,
          amount: order.amount,
          currency: order.currency,
          name: <?php echo json_encode(SITE_NAME); ?>,
          description: document.getElementById("p-ref").value.trim() ? 'Booking ' + document.getElementById("p-ref").value.trim() : 'Shifting / transport payment',
          image: <?php echo json_encode('https://movemyvehicle.in/assets/img/logo.png'); ?>,
          prefill: {name: name, contact: phone.slice(-10), email: document.getElementById("p-email").value.trim()},
          theme: {color: '#021c33'},
          handler: function (resp) {
            busy(true);
            post('/api/verify-payment', resp).then(function (v) {
              busy(false);
              if (v._ok && v.status === 'success') {
                form.reset();
                show(okBox, '✅ Payment of ₹' + v.amount + ' received. Payment ID: ' + v.payment_id + '. Please keep this ID for your records.');
              } else {
                show(errBox, '⚠️ ' + (v.error || 'Payment could not be verified.') + ' Payment ID: ' + resp.razorpay_payment_id);
              }
            }).catch(function () {
              busy(false);
              show(errBox, '⚠️ We could not confirm your payment. Please contact us with Payment ID ' + resp.razorpay_payment_id + '.');
            });
          },
          modal: {
            ondismiss: function () { busy(false); show(errBox, 'Payment cancelled. You have not been charged.'); }
          }
        });
        rzp.on('payment.failed', function (r) {
          busy(false);
          show(errBox, '⚠️ Payment failed: ' + ((r.error && r.error.description) || 'please try again or use another method.'));
        });
        rzp.open();
      })
      .catch(function (err) { busy(false); show(errBox, '⚠️ ' + err.message); });
  });
})();
</script>
<?php endif; ?>
</body>
</html>
