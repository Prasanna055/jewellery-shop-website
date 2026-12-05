<?php
$user = require_login();
$items = cart_items();
if (!$items) {
    flash('error', 'Your bag is empty.');
    redirect(page_url('shop'));
}
$subtotal = array_sum(array_column($items, 'line_total'));
$piece_count = array_sum(array_column($items, 'qty'));
$methods = payment_methods();
$selected_method = 'cod';
?>
<?php page_banner('checkout', [
    'meta' => $piece_count . ' ' . ($piece_count === 1 ? 'piece' : 'pieces') . ' · ' . money($subtotal) . ' before offers',
]); ?>

<section class="au-section au-checkout-section"><div class="au-container au-checkout-layout">
  <form class="au-checkout-form" method="post" action="<?= e(page_url('checkout')) ?>" data-validate novalidate>
    <?= csrf_field() ?><input type="hidden" name="action" value="place-order">

    <fieldset class="au-checkout-block">
      <legend><span class="au-eyebrow">Step one · Delivery</span><h2>Where should it <em>travel?</em></h2></legend>
      <p class="au-muted">Signed in as <?= e($user['email']) ?>. We confirm the address by email before dispatch.</p>
      <div class="au-field"><label for="co-name">Full name</label><input id="co-name" name="name" value="<?= e($user['name']) ?>" autocomplete="name" required maxlength="100"></div>
      <div class="au-field"><label for="co-phone">Phone</label><input id="co-phone" name="phone" type="tel" value="<?= e($user['phone']) ?>" autocomplete="tel" required maxlength="30"></div>
      <div class="au-field"><label for="co-line">Address</label><input id="co-line" name="line" autocomplete="street-address" required maxlength="255"></div>
      <div class="au-form-row">
        <div class="au-field"><label for="co-city">City</label><input id="co-city" name="city" autocomplete="address-level2" required></div>
        <div class="au-field"><label for="co-state">State</label><input id="co-state" name="state" autocomplete="address-level1" required></div>
      </div>
      <div class="au-field"><label for="co-pin">Six-digit pincode</label><input id="co-pin" name="pincode" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="postal-code" data-error="Enter a six-digit pincode." required></div>
      <div class="au-field"><label for="co-coupon">Offer code <span class="au-muted">optional</span></label><input id="co-coupon" name="coupon" placeholder="AUREA20 or AUREA10" maxlength="40"></div>
    </fieldset>

    <fieldset class="au-checkout-block au-pay" data-payment>
      <legend><span class="au-eyebrow">Step two · Payment</span><h2>Choose how to <em>settle.</em></h2></legend>
      <p class="au-muted">This is a demonstration checkout. The method is recorded on the order; no amount is captured.</p>
      <div class="au-pay-grid">
        <?php foreach ($methods as $id => $method): ?>
          <label class="au-pay-card">
            <input type="radio" name="payment_method" value="<?= e($id) ?>" <?= $id === $selected_method ? 'checked' : '' ?>>
            <span class="au-pay-card__mark" aria-hidden="true"><?= e($method['mark']) ?></span>
            <span class="au-pay-card__copy"><strong><?= e($method['label']) ?></strong><small><?= e($method['note']) ?></small></span>
            <span class="au-pay-card__dot" aria-hidden="true"></span>
          </label>
        <?php endforeach; ?>
      </div>

      <div class="au-pay-panel" data-pay-panel="upi">
        <div class="au-pay-panel__head"><strong>UPI</strong><span>Dummy fields · nothing is charged</span></div>
        <div class="au-field"><label for="pay-upi">UPI ID</label><input id="pay-upi" name="upi_id" placeholder="name@bank" autocomplete="off" maxlength="60"></div>
        <p class="au-pay-hint">Open any UPI app and approve the collect request sent to this ID. A demo request is never sent.</p>
      </div>
      <div class="au-pay-panel" data-pay-panel="card">
        <div class="au-pay-panel__head"><strong>Card</strong><span>Visa · Mastercard · RuPay · Amex</span></div>
        <div class="au-field"><label for="pay-card-number">Card number</label><input id="pay-card-number" name="card_number" inputmode="numeric" placeholder="0000 0000 0000 0000" autocomplete="cc-number" maxlength="23"></div>
        <div class="au-field"><label for="pay-card-name">Name on card</label><input id="pay-card-name" name="card_name" autocomplete="cc-name" maxlength="80"></div>
        <div class="au-form-row">
          <div class="au-field"><label for="pay-card-expiry">Expiry</label><input id="pay-card-expiry" name="card_expiry" placeholder="MM/YY" inputmode="numeric" maxlength="5" autocomplete="cc-exp"></div>
          <div class="au-field"><label for="pay-card-cvv">CVV</label><input id="pay-card-cvv" name="card_cvv" type="password" inputmode="numeric" placeholder="•••" maxlength="4" autocomplete="cc-csc"></div>
        </div>
      </div>
      <div class="au-pay-panel" data-pay-panel="netbanking">
        <div class="au-pay-panel__head"><strong>Net banking</strong><span>Demo bank list</span></div>
        <div class="au-field"><label for="pay-bank">Bank</label><select id="pay-bank" name="bank"><option>HDFC Bank</option><option>ICICI Bank</option><option>State Bank of India</option><option>Axis Bank</option><option>Kotak Mahindra</option><option>Other bank</option></select></div>
      </div>
      <div class="au-pay-panel" data-pay-panel="emi">
        <div class="au-pay-panel__head"><strong>No-cost EMI</strong><span>Illustrative tenures</span></div>
        <div class="au-field"><label for="pay-emi">Tenure</label><select id="pay-emi" name="emi_tenure"><option>3 months · no cost</option><option>6 months · no cost</option><option>9 months · no cost</option></select></div>
        <p class="au-pay-hint">Orders above ₹50,000. The atelier confirms the plan in writing before dispatch.</p>
      </div>
      <div class="au-pay-panel" data-pay-panel="cod">
        <div class="au-pay-panel__head"><strong>Cash on delivery</strong><span>Settle at the door</span></div>
        <p class="au-pay-hint">The courier carries a sealed invoice. Payment is collected only against your signature.</p>
      </div>

      <p class="au-pay-demo" role="note"><span aria-hidden="true">◎</span> Demo checkout — card, UPI and bank details are never stored or sent anywhere.</p>
    </fieldset>

    <div class="au-checkout-submit">
      <button class="au-button au-button--full" type="submit">Place order · <?= money($subtotal) ?> before offers ↗</button>
      <p class="au-form-switch">Changing your mind? <a href="<?= e(page_url('cart')) ?>">Return to the bag</a></p>
    </div>
  </form>

  <aside class="au-checkout-summary">
    <span class="au-eyebrow">Your selection</span>
    <h2>The <em>ledger.</em></h2>
    <?php foreach ($items as $item): ?>
      <div class="au-checkout-item"><img src="<?= e(image_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" width="90" height="100"><span><strong><?= e($item['name']) ?></strong><small>Qty <?= (int) $item['qty'] ?> · <?= money($item['price']) ?></small></span></div>
    <?php endforeach; ?>
    <div class="au-summary-row"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div>
    <div class="au-summary-row"><span>Insured delivery</span><strong>Complimentary</strong></div>
    <div class="au-summary-row"><span>Offers</span><strong>Applied at placement</strong></div>
    <div class="au-checkout-total"><span>Due today</span><strong><?= money($subtotal) ?> <small>before offers</small></strong></div>
    <div class="au-checkout-pays"><span>UPI</span><span>Cards</span><span>Net banking</span><span>EMI</span><span>COD</span></div>
    <p>Taxes are included. The offer discount is calculated when the order is recorded.</p>
    <ul class="au-checkout-summary__list"><li>Wrapped by hand in the atelier box</li><li>Numbered record travels inside</li><li>Fifteen days to return</li></ul>
    <a class="au-text-link" href="<?= e(page_url('returns')) ?>">Read the return policy ↗</a>
  </aside>
</div></section>
