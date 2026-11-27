<?php
// "Pay Online" band for the homepage (and any page): Razorpay page, quick-pay link, UPI QR.
require_once __DIR__ . '/razorpay.php';
$hp = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<style>
  .home-pay { padding: 56px 0; }
  .home-pay-card { display: grid; grid-template-columns: 1.4fr 1fr; gap: 32px; align-items: center;
    padding: 36px; border-radius: 24px; color: #fff;
    background: radial-gradient(circle at 85% 15%, rgba(56,189,248,.25), transparent 45%), linear-gradient(135deg, #021c33 0%, #0b3a63 100%);
    box-shadow: 0 20px 50px rgba(2,28,51,.28); }
  .home-pay .eyebrow { color: #7dd3fc; }
  .home-pay h2 { color: #fff; margin: 6px 0 10px; }
  .home-pay p { color: rgba(255,255,255,.85); margin: 0 0 18px; }
  .home-pay-sched { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
  .home-pay-sched span { padding: 8px 14px; border-radius: 999px; background: rgba(255,255,255,.12); font-weight: 600; font-size: .92rem; }
  .home-pay-btns { display: flex; flex-wrap: wrap; gap: 12px; }
  .home-pay-btns .btn-light { background: #fff; color: #021c33; }
  .home-pay-btns .btn-ghost { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,.6); }
  .home-pay-methods { margin-top: 16px; font-size: .85rem; letter-spacing: .02em; opacity: .8; }
  .home-pay-safe { margin-top: 10px; font-size: .85rem; color: #fde68a; }
  .home-pay-qr { text-align: center; }
  .home-pay-qr a { display: inline-block; background: #fff; border-radius: 18px; padding: 10px; box-shadow: 0 10px 30px rgba(0,0,0,.25); }
  .home-pay-qr img { display: block; width: 210px; max-width: 100%; height: auto; border-radius: 12px; }
  .home-pay-qr small { display: block; margin-top: 10px; opacity: .85; }
  @media (max-width: 820px) {
    .home-pay { padding: 36px 0; }
    .home-pay-card { grid-template-columns: 1fr; padding: 26px 20px; gap: 24px; text-align: center; }
    .home-pay-sched, .home-pay-btns { justify-content: center; }
    .home-pay-btns .btn { flex: 1 1 100%; }
    .home-pay-qr img { width: 170px; }
  }
</style>
<section class="home-pay" id="pay" aria-labelledby="home-pay-title">
  <div class="container">
    <div class="home-pay-card">
      <div>
        <span class="eyebrow">Payments</span>
        <h2 id="home-pay-title">Pay Online — Card, UPI or Net Banking</h2>
        <p>Pay for your booking securely through Razorpay, or scan our UPI QR with any UPI app.</p>
        <div class="home-pay-sched"><span>80% advance at pickup</span><span>20% at delivery</span></div>
        <div class="home-pay-btns">
          <a class="btn btn-accent" href="<?php echo $hp(MMV_PAY_PAGE); ?>" target="_blank" rel="noopener">💳 Pay Online Now</a>
          <a class="btn btn-light" href="<?php echo $hp(MMV_PAY_LINK); ?>" target="_blank" rel="noopener">⚡ Quick Pay</a>
          <a class="btn btn-ghost" href="/payments">Payment options &amp; terms →</a>
        </div>
        <div class="home-pay-methods">Visa · Mastercard · RuPay · UPI · Net Banking · Wallets</div>
        <div class="home-pay-safe">🔒 Pay only through our website, QR code or Razorpay link. We never share bank account details.</div>
      </div>
      <div class="home-pay-qr">
        <a href="/payments" aria-label="Open payment options"><img src="<?php echo asset_url('/assets/img/upi-qr.jpg'); ?>" alt="MoveMyVehicle UPI QR code — scan with any UPI app" width="369" height="900" loading="lazy"></a>
        <small>Scan &amp; pay with Google Pay, PhonePe, Paytm or any UPI app</small>
      </div>
    </div>
  </div>
</section>
