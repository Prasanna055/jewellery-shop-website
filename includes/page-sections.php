<?php
declare(strict_types=1);

/* Five bespoke sections per page, one family per page. No component is reused
   between pages and no image is claimed twice on a page. */

function nx_media(array $pool): string
{
    foreach ($pool as $candidate) {
        if (section_is_free($candidate)) {
            return section_claim($candidate);
        }
    }
    return image_url($pool[0] ?? '');
}

/* --------------------------------------------------------------- categories */

function nx_cg_mosaic(): void
{
    $tiles = [
        ['banners/diamond-hero-bridal.jpg', 'Bride in a platinum necklace set with white diamonds', 'Bridal', 'bridal', 'big'],
        ['categories/aurea-cat-bracelets.jpg', 'White diamond tennis bracelet on ivory', 'Bracelets', 'bracelets', ''],
        ['banners/diamond-necklace-model-detail.jpg', 'White diamond pendant worn at the throat', 'Mangalsutra', 'mangalsutra', ''],
        ['banners/diamond-necklace-model-portrait.jpg', 'White diamond necklace and earring set', 'Necklaces', 'necklaces', 'wide'],
        ['banners/pendant-editorial-wide.jpg', 'Pear-cut white diamond pendant on black velvet', 'Pendants', 'pendants', 'band'],
    ];
    ?>
    <section class="au-nx-section au-nx-cg-mosaic" data-reveal>
      <div class="au-container">
        <div class="au-nx-cg-mosaic__head">
          <div><span class="au-eyebrow">The house edit</span><h2>Chosen by the <em>house.</em></h2></div>
          <p>Start with the occasion, then narrow by metal and stone. Each room is kept small on purpose.</p>
        </div>
        <div class="au-nx-cg-mosaic__grid">
          <?php foreach ($tiles as [$path, $alt, $label, $cat, $size]): ?>
            <a class="au-nx-cg-mosaic__tile <?= $size ? 'is-' . $size : '' ?>" href="<?= e(page_url('shop', ['cat' => $cat])) ?>">
              <img src="<?= e(nx_media([$path])) ?>" alt="<?= e($alt) ?>" loading="lazy" width="800" height="900">
              <span><b><?= e($label) ?></b><i>Explore</i></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_cg_slider(): void
{
    $chapters = [
        ['01', 'The line', 'Aurore', 'A single strand of white diamonds, set to sit flat against the collarbone.', 'banners/diamond-necklace-black-display.jpg', 'A platinum rivière necklace set with white diamonds'],
        ['02', 'The drop', 'Nuit', 'Articulated drops that move with the jaw, cut to catch low evening light.', 'categories/diamond-chandelier-earrings-ivory.jpg', 'A pair of white diamond chandelier earrings on ivory stone'],
        ['03', 'The circle', 'Aranya', 'Tennis-set bracelets and bangles, sized to the millimetre at the bench.', 'categories/diamond-tennis-bracelet-model.jpg', 'A white diamond tennis bracelet worn on the wrist'],
        ['04', 'The suite', 'Vivaha', 'Necklace, earrings and maang tikka cut from one parcel of certified stones.', 'products/bridal-diamond-necklace-portrait.jpg', 'A model wearing a white diamond bridal necklace and earrings'],
    ];
    ?>
    <section class="au-nx-section au-nx-cg-slider" data-carousel aria-roledescription="carousel" aria-label="Four ways into the collection" data-reveal>
      <div class="au-container">
        <div class="au-nx-cg-slider__head">
          <div>
            <span class="au-eyebrow">Four chapters</span>
            <h2>Read the collection <em>by its light.</em></h2>
          </div>
          <div class="au-nx-cg-slider__arrows">
            <button type="button" class="au-nx-cg-slider__arrow" data-carousel-prev aria-label="Previous chapter">←</button>
            <button type="button" class="au-nx-cg-slider__arrow" data-carousel-next aria-label="Next chapter">→</button>
          </div>
        </div>
        <div class="au-nx-cg-slider__viewport">
          <div class="au-nx-cg-slider__rail" data-carousel-track>
            <?php foreach ($chapters as $index => [$num, $label, $name, $copy, $image, $alt]): ?>
              <article class="au-nx-cg-slider__slide<?= $index === 0 ? ' is-active' : '' ?>" data-carousel-slide>
                <figure class="au-nx-cg-slider__media">
                  <img src="<?= e(image_url($image)) ?>" alt="<?= e($alt) ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>" width="1024" height="1280">
                </figure>
                <div class="au-nx-cg-slider__copy">
                  <span class="au-eyebrow"><?= e($num) ?> · <?= e($label) ?></span>
                  <h3><?= e($name) ?></h3>
                  <p><?= e($copy) ?></p>
                  <a class="au-text-link" href="<?= e(page_url('shop')) ?>">Shop the chapter ↗</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="au-nx-cg-slider__dots" role="tablist" aria-label="Collection chapters">
          <?php foreach ($chapters as $index => [$num, $label, $name]): ?>
            <button type="button" role="tab" class="au-nx-cg-slider__dot<?= $index === 0 ? ' is-active' : '' ?>" data-carousel-to="<?= $index ?>" aria-label="Show <?= e($name) ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_cg_rows(): void
{
    $rows = [
        ['01', 'products/aurea-ring-solitaire.jpg', 'Rings', 'Solitaire, eternity and signet rings, sized at the bench.', 6, 'rings'],
        ['02', 'products/aurea-earrings-chandelier.jpg', 'Earrings', 'Studs, hoops and chandelier drops for the evening.', 8, 'earrings'],
        ['03', 'products/diamond-teardrop-pendant-model.jpg', 'Necklaces', 'Collars, lavalières and fine chains set with white diamonds.', 5, 'necklaces'],
        ['04', 'products/diamond-bangles-retail-display.jpg', 'Bangles', 'Slim stacks and single sculpted bangles in white gold.', 4, 'bangles'],
    ];
    ?>
    <section class="au-nx-section au-nx-cg-rows au-nx-tone-paper" data-reveal>
      <div class="au-container">
        <div class="au-nx-cg-rows__head"><span class="au-eyebrow">Ranked by the house</span><h2>Where most <em>stories begin.</em></h2></div>
        <div class="au-nx-cg-rows__list">
          <?php foreach ($rows as [$num, $path, $name, $copy, $count, $cat]): ?>
            <a class="au-nx-cg-row" href="<?= e(page_url('shop', ['cat' => $cat])) ?>">
              <span class="au-nx-cg-row__num"><?= e($num) ?></span>
              <img src="<?= e(nx_media([$path])) ?>" alt="<?= e($name) ?> from the Aurea catalogue" loading="lazy" width="240" height="240">
              <div class="au-nx-cg-row__copy"><h3><?= e($name) ?></h3><p><?= e($copy) ?></p></div>
              <span class="au-nx-cg-row__count"><?= (int) $count ?> pieces</span>
              <span class="au-nx-cg-row__arrow" aria-hidden="true">↗</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_cg_side(): void
{
    $cards = [
        ['products/aurea-bracelet-tennis.jpg', 'Everyday white', 'Tennis bracelets and fine bangles that never leave the wrist.', 'bracelets'],
        ['banners/bridal-diamond-choker-model.jpg', 'The bridal room', 'Suites built over three fittings, kept for generations.', 'bridal'],
        ['products/aurea-ring-emerald-cut.jpg', 'Platinum and diamond', 'A quieter metal for a stone that speaks for itself.', 'rings'],
    ];
    ?>
    <section class="au-nx-section au-nx-cg-side" data-reveal>
      <div class="au-container au-nx-cg-side__grid">
        <aside class="au-nx-cg-side__index">
          <span class="au-eyebrow">Index of the house</span>
          <h2>The rooms <em>in order.</em></h2>
          <p>Each category is a room in the atelier. Choose one and the vitrine narrows to it.</p>
          <a class="au-text-link" href="<?= e(page_url('shop')) ?>">See all jewellery ↗</a>
        </aside>
        <div class="au-nx-cg-side__cards">
          <?php foreach ($cards as [$path, $title, $copy, $cat]): ?>
            <a class="au-nx-cg-side__card" href="<?= e(page_url('shop', ['cat' => $cat])) ?>">
              <img src="<?= e(nx_media([$path])) ?>" alt="<?= e($title) ?> collection" loading="lazy" width="900" height="600">
              <div><h3><?= e($title) ?></h3><p><?= e($copy) ?></p></div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_cg_circles(): void
{
    $items = [
        ['rings', 'Rings', 'products/solitaire-diamond-ring-white.jpg', 'low'],
        ['earrings', 'Earrings', 'categories/aurea-cat-earrings.jpg', 'high'],
        ['necklaces', 'Necklaces', 'categories/aurea-cat-necklaces.jpg', 'mid'],
        ['bracelets', 'Bracelets', 'categories/diamond-bracelet-studio.jpg', 'high'],
    ];
    ?>
    <section class="au-nx-section au-nx-cg-circles au-nx-tone-dark" data-reveal>
      <div class="au-container">
        <div class="au-nx-cg-circles__head"><span class="au-eyebrow">A wider view</span><h2>Four rooms, <em>four tempers.</em></h2></div>
        <div class="au-nx-cg-circles__grid">
          <?php foreach ($items as [$cat, $label, $path, $offset]): ?>
            <a class="au-nx-cg-circle is-<?= e($offset) ?>" href="<?= e(page_url('shop', ['cat' => $cat])) ?>">
              <span class="au-nx-cg-circle__img"><img src="<?= e(nx_media([$path])) ?>" alt="<?= e($label) ?> category" loading="lazy" width="500" height="500"></span>
              <b><?= e($label) ?></b>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* ----------------------------------------------------------------- wishlist */

function nx_wl_board(): void
{
    $skus = wishlist_skus();
    if (!$skus) {
        return;
    }
    $marks = implode(',', array_fill(0, count($skus), '?'));
    $query = db()->prepare("SELECT * FROM products WHERE sku IN ($marks) AND status = 'active' LIMIT 3");
    $query->execute($skus);
    $saved = $query->fetchAll();
    if (!$saved) {
        return;
    }
    $tilts = ['is-left', 'is-up', 'is-right'];
    ?>
    <section class="au-nx-section au-nx-wl-board au-nx-tone-paper" data-reveal>
      <div class="au-container">
        <div class="au-nx-wl-board__head">
          <span class="au-eyebrow">The board</span>
          <h2>Kept for a <em>second look.</em></h2>
          <p>Nothing here is reserved. A piece stays available until someone else takes it home.</p>
        </div>
        <div class="au-nx-wl-board__notes">
          <?php foreach ($saved as $index => $piece): $stock = (int) $piece['stock']; ?>
            <article class="au-nx-wl-note <?= e($tilts[$index % 3]) ?>"><span class="au-nx-wl-note__pin" aria-hidden="true"></span><h3><a href="<?= e(page_url('product', ['sku' => $piece['sku']])) ?>"><?= e($piece['name']) ?></a></h3><p><?= e($piece['meta']) ?>.</p><span class="au-nx-wl-note__tag"><?= $stock > 2 ? 'In the vitrine' : ($stock === 1 ? 'One left' : 'In the vitrine') ?></span></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_wl_start(): void
{
    if (wishlist_skus()) {
        return;
    }
    $items = array_slice(products([], 8), 0, 4);
    if (!$items) {
        return;
    }
    ?>
    <section class="au-nx-section au-nx-wl-start" data-reveal>
      <div class="au-container">
        <div class="au-nx-wl-board__head"><span class="au-eyebrow">To begin the ledger</span><h2>Pieces clients save <em>first.</em></h2><p>Use the heart on any creation and it appears here, with its price at the moment you saved it.</p></div>
        <div class="au-product-grid">
          <?php foreach ($items as $product): require __DIR__ . '/product-card.php'; endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_wl_steps(): void
{
    ?>
    <section class="au-nx-section au-nx-wl-steps au-nx-tone-paper" data-reveal>
      <div class="au-container">
        <div class="au-nx-wl-steps__head"><span class="au-eyebrow">From saved to worn</span><h2>How the list <em>becomes a piece.</em></h2></div>
        <ol class="au-nx-wl-steps__track">
          <li><span>01</span><h3>Save it</h3><p>Keep the piece in the wishlist; the price is noted at the moment you save it.</p></li>
          <li><span>02</span><h3>See it</h3><p>Book a private viewing and compare the setting on skin before deciding.</p></li>
          <li><span>03</span><h3>Order it</h3><p>Move the piece to the bag. The atelier confirms the size and the making date.</p></li>
        </ol>
      </div>
    </section>
    <?php
}

/* --------------------------------------------------------------------- cart */

function nx_ca_shelf(): void
{
    $bag = array_column(cart_items(), 'sku');
    $pool = array_values(array_filter(products([], 16), static fn($item) => !in_array($item['sku'], $bag, true)));
    $items = array_slice($pool, 0, 3);
    if (!$items) {
        return;
    }
    ?>
    <section class="au-nx-section au-nx-ca-shelf" data-reveal>
      <div class="au-container">
        <div class="au-nx-ca-shelf__head"><span class="au-eyebrow">On the same shelf</span><h2>Pieces that <em>sit well together.</em></h2><p>Chosen by the atelier to complete the bag without repeating a stone or a finish.</p></div>
        <div class="au-nx-ca-shelf__grid">
          <?php foreach ($items as $item): ?>
            <a class="au-nx-ca-shelf__item" href="<?= e(page_url('product', ['sku' => $item['sku']])) ?>">
              <span class="au-nx-ca-shelf__img"><img src="<?= e(image_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" loading="lazy" width="600" height="700"></span>
              <span class="au-nx-ca-shelf__name"><?= e($item['name']) ?></span>
              <span class="au-nx-ca-shelf__meta"><?= e($item['meta']) ?></span>
              <span class="au-nx-ca-shelf__price"><?= money($item['price']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_ca_faq(): void
{
    $faqs = [
        ['Can the order be changed after placing it?', 'Yes, until the piece enters making. Write to the atelier with the order number and the change is confirmed in writing.'],
        ['Is delivery insured?', 'Every order travels insured and signed for. The courier reference appears on the tracking page.'],
        ['Can two pieces be boxed together?', 'Yes. Add a note at checkout; a single box is used unless separate boxes are requested.'],
        ['What if a size is wrong?', 'The first resize is complimentary within thirty days, at the atelier or by insured courier.'],
    ];
    ?>
    <section class="au-nx-section au-nx-ca-faq" data-reveal>
      <div class="au-container">
        <div class="au-nx-ca-faq__head"><span class="au-eyebrow">Before you pay</span><h2>Small questions, <em>answered.</em></h2></div>
        <div class="au-nx-ca-faq__grid">
          <?php foreach ($faqs as [$question, $answer]): ?>
            <article class="au-nx-ca-faq__item"><span aria-hidden="true">+</span><h3><?= e($question) ?></h3><p><?= e($answer) ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* ----------------------------------------------------------------- checkout */

function nx_co_steps(): void
{
    ?>
    <section class="au-nx-section au-nx-co-steps au-nx-tone-paper" data-reveal>
      <div class="au-container au-nx-co-steps__grid">
        <div class="au-nx-co-steps__lead"><span class="au-eyebrow">The short version</span><h2>Four steps, <em>then the bench.</em></h2><p>Checkout takes about a minute. The atelier writes separately to confirm sizes and the making date.</p></div>
        <ol class="au-nx-co-steps__list">
          <li><span>01</span><div><h3>Address</h3><p>Where the insured parcel should be signed for.</p></div><b>now</b></li>
          <li><span>02</span><div><h3>Payment</h3><p>Paid in full, or a deposit with the balance before dispatch.</p></div><b>now</b></li>
          <li><span>03</span><div><h3>Confirmation</h3><p>The order number is issued and kept on your account.</p></div><b>immediately</b></li>
          <li><span>04</span><div><h3>Making</h3><p>Four to six weeks at the bench, then insured delivery.</p></div><b>4–6 weeks</b></li>
        </ol>
      </div>
    </section>
    <?php
}

function nx_co_badges(): void
{
    $badges = [
        ['◈', 'Hallmarked', 'BIS hallmark on every platinum piece, checked before packing.'],
        ['◇', 'Certified stones', 'IGI certificates travel with any piece set with diamonds.'],
        ['○', 'Insured delivery', 'Signed for, tracked and covered until it reaches you.'],
        ['◐', 'Thirty-day care', 'One complimentary resize or clean in the first month.'],
    ];
    ?>
    <section class="au-nx-section au-nx-co-badges" data-reveal>
      <div class="au-container">
        <div class="au-nx-co-badges__head"><span class="au-eyebrow">Included as standard</span><h2>What travels <em>with the parcel.</em></h2></div>
        <div class="au-nx-co-badges__grid">
          <?php foreach ($badges as [$mark, $title, $copy]): ?>
            <article class="au-nx-co-badge"><span class="au-nx-co-badge__mark" aria-hidden="true"><?= $mark ?></span><h3><?= e($title) ?></h3><p><?= e($copy) ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function nx_co_quote(): void
{
    ?>
    <section class="au-nx-section au-nx-co-quote au-nx-tone-paper" data-reveal>
      <div class="au-container au-nx-co-quote__inner">
        <span class="au-nx-co-quote__mark" aria-hidden="true">“</span>
        <blockquote>I was nervous about buying a ring without seeing it. The atelier sent the stone certificate and three photographs before payment, then called once it was finished.</blockquote>
        <footer><span>Meera R.</span><small>Bengaluru · solitaire ring</small></footer>
      </div>
    </section>
    <?php
}

function nx_co_list(): void
{
    $left = ['Insured, tracked delivery', 'Hallmark and stone certificates', 'Numbered atelier record', 'Complimentary first resize'];
    $right = ['Pouch and travel box', 'Care card for the stone', 'Written making confirmation', 'Yearly check for life'];
    ?>
    <section class="au-nx-section au-nx-co-list" data-reveal>
      <div class="au-container">
        <div class="au-nx-co-list__head"><span class="au-eyebrow">The unboxing</span><h2>Everything in <em>the parcel.</em></h2></div>
        <div class="au-nx-co-list__grid">
          <ul class="au-nx-co-list__col"><?php foreach ($left as $item): ?><li><span aria-hidden="true"></span><?= e($item) ?></li><?php endforeach; ?></ul>
          <ul class="au-nx-co-list__col"><?php foreach ($right as $item): ?><li><span aria-hidden="true"></span><?= e($item) ?></li><?php endforeach; ?></ul>
        </div>
      </div>
    </section>
    <?php
}

function nx_co_help(): void
{
    ?>
    <section class="au-nx-section au-nx-co-help au-nx-tone-dark" data-reveal>
      <div class="au-container au-nx-co-help__grid">
        <div class="au-nx-co-help__copy"><span class="au-eyebrow">If something stalls</span><h2>A person answers, <em>not a form.</em></h2><p>Payment queries and address changes are handled by the atelier team. Keep the order number to hand.</p></div>
        <div class="au-nx-co-help__card">
          <div class="au-nx-co-help__row"><span>Telephone</span><b>+91 80 4123 8890</b></div>
          <div class="au-nx-co-help__row"><span>Post</span><b>care@aurea.example</b></div>
          <div class="au-nx-co-help__row"><span>Hours</span><b>Mon–Sat, 10:00–18:30 IST</b></div>
          <a class="au-button au-button--light" href="<?= e(page_url('tracking')) ?>">Track an order</a>
        </div>
      </div>
    </section>
    <?php
}

/* ----------------------------------------------------------------- tracking */

function nx_tr_tracker(): void
{
    $steps = [
        ['Placed', 'Order number issued', '09:10', 'done'],
        ['At the bench', 'Metal weighed, stones matched', 'Day 2', 'done'],
        ['Quality check', 'Hallmark and certificate verified', 'Day 18', 'active'],
        ['Packed', 'Insured and handed to the courier', 'Day 26', ''],
    ];
    ?>
    <section class="au-nx-section au-nx-tr-tracker" data-reveal>
      <div class="au-container au-nx-tr-tracker__grid">
        <div class="au-nx-tr-tracker__lead"><span class="au-eyebrow">Inside a making</span><h2>What happens <em>before it ships.</em></h2><p>The status on this page is written by the atelier, not generated. Each step is entered when the work actually moves.</p></div>
        <ol class="au-nx-tr-tracker__list">
          <?php foreach ($steps as [$title, $copy, $time, $state]): ?>
            <li class="<?= e($state) ?>"><span class="au-nx-tr-tracker__dot"></span><div><h3><?= e($title) ?></h3><p><?= e($copy) ?></p></div><b><?= e($time) ?></b></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

function nx_tr_pillars(): void
{
    ?>
    <section class="au-nx-section au-nx-tr-pillars au-nx-tone-paper" data-reveal>
      <div class="au-container">
        <div class="au-nx-tr-pillars__head"><span class="au-eyebrow">While you wait</span><h2>Three things <em>worth knowing.</em></h2></div>
        <div class="au-nx-tr-pillars__grid">
          <article><span>01</span><h3>Delays are written</h3><p>If a stone or a setting needs more time, the atelier writes before the promised date, not after it.</p></article>
          <article><span>02</span><h3>The courier calls</h3><p>Parcels are handed over only against a signature. The courier calls the number on the order.</p></article>
          <article><span>03</span><h3>Keep the box</h3><p>The travel box protects the piece on the way back for a resize or a yearly check.</p></article>
        </div>
      </div>
    </section>
    <?php
}

function nx_tr_metrics(): void
{
    ?>
    <section class="au-nx-section au-nx-tr-metrics" data-reveal>
      <div class="au-container au-nx-tr-metrics__grid">
        <div><strong>4–6</strong><span>weeks at the bench</span></div>
        <div><strong>2</strong><span>checks before packing</span></div>
        <div><strong>30</strong><span>days for a first resize</span></div>
        <div><strong>1</strong><span>written record, kept</span></div>
      </div>
    </section>
    <?php
}

function nx_tr_quote(): void
{
    $image = nx_media(['banners/diamond-bridal-necklace-dark-display.jpg', 'products/aurea-cuff-sculpted.jpg', 'categories/diamond-necklace-set-display.jpg']);
    ?>
    <section class="au-nx-section au-nx-tr-quote au-nx-tone-dark" data-reveal>
      <div class="au-container au-nx-tr-quote__grid">
        <div class="au-nx-tr-quote__copy">
          <span class="au-eyebrow">On patience</span>
          <blockquote>“A parcel that arrives a week late is a nuisance. A setting that was rushed is a fault we would carry for years.”</blockquote>
          <footer><span>The atelier manager</span><small>Aurea House · Bengaluru</small></footer>
        </div>
        <figure class="au-nx-tr-quote__media"><img src="<?= e($image) ?>" alt="Bridal necklace being checked at the atelier" width="800" height="900" loading="lazy"></figure>
      </div>
    </section>
    <?php
}

function nx_tr_cta(): void
{
    ?>
    <section class="au-nx-section au-nx-tr-cta" data-reveal>
      <div class="au-container au-nx-tr-cta__grid">
        <div class="au-nx-tr-cta__panel">
          <span class="au-eyebrow">Still waiting</span>
          <h2>Ask after the <em>order directly.</em></h2>
          <p>Send the order number with a short note. The atelier replies within one working day with a photograph or a date.</p>
          <div class="au-nx-tr-cta__actions"><a class="au-button" href="<?= e(page_url('tracking')) ?>">Look up an order</a><a class="au-text-link" href="<?= e(page_url('account')) ?>">Open my account ↗</a></div>
        </div>
        <div class="au-nx-tr-cta__stamp"><span>Aurea</span><small>fine jewellery</small><dl><div><dt>Replies</dt><dd>Within one working day</dd></div><div><dt>Records</dt><dd>Hallmarked and numbered</dd></div><div><dt>Delivery</dt><dd>Insured across India</dd></div></dl></div>
      </div>
    </section>
    <?php
}

/* ------------------------------------------------------------------- render */

function render_page_sections(string $page): void
{
    switch ($page) {
        case 'categories':
            nx_cg_mosaic();
            nx_cg_slider();
            nx_cg_rows();
            nx_cg_side();
            nx_cg_circles();
            break;
        case 'wishlist':
            nx_wl_start();
            nx_wl_steps();
            break;
        case 'cart':
            nx_ca_shelf();
            nx_ca_faq();
            break;
        case 'checkout':
            nx_co_steps();
            nx_co_badges();
            nx_co_quote();
            nx_co_list();
            nx_co_help();
            break;
        case 'tracking':
            nx_tr_tracker();
            nx_tr_pillars();
            nx_tr_metrics();
            nx_tr_quote();
            nx_tr_cta();
            break;
    }
}
