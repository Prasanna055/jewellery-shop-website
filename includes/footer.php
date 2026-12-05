</main>
<footer class="au-site-footer">
  <div class="au-container au-footer-grid">
    <div class="au-footer-brand">
      <a class="au-brand au-brand--footer" href="<?= e(page_url('home')) ?>">
        <span>Aurea</span><small>fine jewellery</small>
      </a>
      <p>Made with intention in Bengaluru. Numbered, hallmarked and kept in the atelier ledger.</p>
    </div>
    <div><h3>Shop</h3>
      <?php foreach (array_slice(category_list(), 0, 5) as $category): ?>
        <a href="<?= e(page_url('shop', ['cat' => strtolower($category['name'])])) ?>"><?= e($category['name']) ?></a>
      <?php endforeach; ?>
      <a href="<?= e(page_url('categories')) ?>">All categories</a>
    </div>
    <div><h3>Your account</h3>
      <a href="<?= e(page_url('login')) ?>">Sign in</a>
      <a href="<?= e(page_url('register')) ?>">Create an account</a>
      <a href="<?= e(page_url('account')) ?>">My account</a>
      <a href="<?= e(page_url('wishlist')) ?>">Wishlist</a>
      <a href="<?= e(page_url('tracking')) ?>">Order tracking</a>
      <a href="<?= e(page_url('contact')) ?>">Contact the atelier</a>
    </div>
    <div><h3>Orders</h3>
      <a href="<?= e(page_url('cart')) ?>">Your bag</a>
      <a href="<?= e(page_url('checkout')) ?>">Checkout</a>
      <a href="<?= e(page_url('tracking')) ?>">Track a delivery</a>
      <a href="<?= e(page_url('returns')) ?>">Returns &amp; exchanges</a>
      <a href="<?= e(page_url('account')) ?>">Care and service</a>
      <a href="<?= e(page_url('admin')) ?>">Atelier desk</a>
    </div>
    <div class="au-newsletter">
      <h3>News from the atelier</h3><p>New work, stone notes and private viewings. Occasionally, never often.</p>
      <form method="post" action="<?= e(page_url('home')) ?>" class="au-newsletter-form">
        <?= csrf_field() ?><input type="hidden" name="action" value="subscribe"><input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? page_url('home')) ?>">
        <label class="au-sr-only" for="newsletter-email">Email address</label><input id="newsletter-email" name="email" type="email" placeholder="Your email address" required>
        <button type="submit">Join</button>
      </form>
    </div>
  </div>
  <div class="au-container au-footer-bottom"><span>© <?= date('Y') ?> Aurea Atelier</span><span>BIS hallmarked · IGI certified · Insured delivery</span></div>
</footer>
<button class="au-to-top" type="button" data-to-top aria-label="Back to top">
  <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M12 19V6M5.8 12.2 12 6l6.2 6.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>
<script src="assets/js/main.js?v=shop-20261119j" defer></script>
<script src="assets/js/cart.js?v=shop-20261119j" defer></script>
<script src="assets/js/wishlist.js?v=shop-20261119j" defer></script>
<script src="assets/js/checkout.js?v=shop-20261119j" defer></script>
</body>
</html>
