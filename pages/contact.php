<?php
page_banner('contact');
?>
<section class="au-section au-checkout-section"><div class="au-container au-checkout-layout">
  <form class="au-form-card au-checkout-form" id="contact-form" method="post" action="<?= e(page_url('contact')) ?>" data-validate novalidate>
    <span class="au-eyebrow">Write to the house</span>
    <h2>Tell us what you are <em>looking for.</em></h2>
    <p>Share the piece, the date or the question. A member of the atelier replies the same working day.</p>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="contact">
    <input type="hidden" name="return_to" value="<?= e(page_url('contact')) ?>">
    <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden" aria-hidden="true">
      <label for="ct-website">Website</label>
      <input id="ct-website" name="website" value="" tabindex="-1" autocomplete="off">
    </div>
    <div class="au-form-row">
      <div class="au-field"><label for="ct-name">Your name</label><input id="ct-name" name="name" autocomplete="name" required maxlength="100"></div>
      <div class="au-field"><label for="ct-email">Email</label><input id="ct-email" name="email" type="email" autocomplete="email" required maxlength="160"></div>
    </div>
    <div class="au-form-row">
      <div class="au-field"><label for="ct-phone">Phone <span class="au-muted">optional</span></label><input id="ct-phone" name="phone" type="tel" autocomplete="tel" maxlength="30"></div>
      <div class="au-field"><label for="ct-kind">Reason for writing</label>
        <select id="ct-kind" name="kind">
          <option value="contact">A question about a piece</option>
          <option value="appointment">Book a private viewing</option>
        </select>
      </div>
    </div>
    <div class="au-field"><label for="ct-subject">Subject <span class="au-muted">optional</span></label><input id="ct-subject" name="subject" maxlength="180" placeholder="The solitaire from your window, a resize, a date"></div>
    <div class="au-field"><label for="ct-message">Message</label><textarea id="ct-message" name="message" rows="7" required minlength="10" maxlength="4000" placeholder="Include a city and two time windows if you would like to visit."></textarea></div>
    <button class="au-button au-button--full" type="submit">Send to the atelier ↗</button>
    <p class="au-form-switch">Already ordered? <a href="<?= e(page_url('tracking')) ?>">Look up the delivery</a>.</p>
  </form>

  <aside class="au-checkout-summary">
    <span class="au-eyebrow">The atelier</span>
    <h2>Bengaluru, <em>by appointment.</em></h2>
    <div class="au-summary-row"><span>Telephone</span><strong><a href="tel:+918041238890">+91 80 4123 8890</a></strong></div>
    <div class="au-summary-row"><span>Email</span><strong><a href="mailto:care@aurea.example">care@aurea.example</a></strong></div>
    <div class="au-summary-row"><span>Hours</span><strong>Tue–Sun, 11:00–19:00</strong></div>
    <p>Private viewings are held in the bridal room upstairs. Bring the outfit, a family stone or an existing ring size if you have one.</p>
    <ul class="au-checkout-summary__list">
      <li>Replies the same working day</li>
      <li>Three counters: Bengaluru, Mumbai, Hyderabad</li>
      <li>Care, repair and resizing handled at the house bench</li>
    </ul>
    <p><a class="au-text-link" href="<?= e(page_url('tracking')) ?>">Track an existing order ↗</a></p>
  </aside>
</div></section>
