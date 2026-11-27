<?php
// Slim "Pay Online" strip near the top of the homepage, so phones reach payment without long scrolling.
require_once __DIR__ . '/razorpay.php';
?>
<style>
  .pay-strip { padding: 22px 0 6px; }
  .pay-strip-card { display: flex; align-items: center; gap: 18px; padding: 16px 20px; border-radius: 18px;
    background: linear-gradient(135deg, #021c33, #0b3a63); color: #fff;
    box-shadow: 2px 2px 0 #0b2740, 4px 4px 0 #071d31, 6px 6px 0 #041321, 18px 24px 30px rgba(2, 28, 51, .22); }
  .pay-strip-icon { flex: 0 0 50px; height: 50px; display: grid; place-items: center; font-size: 1.5rem; border-radius: 14px;
    background: linear-gradient(145deg, #ff8a3d, #f06203); box-shadow: 0 3px 0 #a84302, 0 8px 14px rgba(240, 98, 3, .35); }
  .pay-strip-text { flex: 1; min-width: 0; }
  .pay-strip-text b { display: block; font-size: 1.05rem; }
  .pay-strip-text span { font-size: .88rem; color: rgba(255, 255, 255, .8); }
  .pay-strip-btns { display: flex; gap: 10px; flex-wrap: wrap; }
  .pay-strip-btns .btn { white-space: nowrap; }
  .pay-strip-btns .pay-strip-more { background: #fff; color: #021c33; }
  @media (max-width: 720px) {
    .pay-strip { padding: 16px 0 0; }
    .pay-strip-card { flex-wrap: wrap; gap: 12px; padding: 16px; }
    .pay-strip-icon { flex-basis: 44px; height: 44px; font-size: 1.3rem; }
    .pay-strip-text { flex: 1 1 calc(100% - 60px); }
    .pay-strip-btns { flex: 1 1 100%; }
    .pay-strip-btns .btn { flex: 1 1 0; padding-left: 10px; padding-right: 10px; }
  }
</style>
<section class="pay-strip" aria-label="Pay online">
  <div class="container">
    <div class="pay-strip-card">
      <span class="pay-strip-icon" aria-hidden="true">💳</span>
      <div class="pay-strip-text"><b>Pay for your booking online</b><span>Card · UPI · Net Banking · Wallet — secured by Razorpay</span></div>
      <div class="pay-strip-btns">
        <a class="btn btn-accent" href="<?php echo htmlspecialchars(MMV_PAY_PAGE); ?>" target="_blank" rel="noopener">Pay Now</a>
        <a class="btn pay-strip-more" href="/payments">QR &amp; options</a>
      </div>
    </div>
  </div>
</section>
