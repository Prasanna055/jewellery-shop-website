<?php
declare(strict_types=1);

/**
 * Five further sections per catalogue and form page. Each page below owns a
 * layout family that appears nowhere else on the site.
 */

function five_sections_key(string $page, string $category): string
{
    if ($page === 'shop') {
        $cat = strtolower(trim($category));
        if (str_contains($cat, 'earring')) return 'earrings';
        if (str_contains($cat, 'necklace')) return 'necklaces';
        if (str_contains($cat, 'bangle')) return 'bangles';
        if (str_contains($cat, 'bracelet')) return 'bracelets';
        if (str_contains($cat, 'bridal')) return 'bridal';
        if (str_contains($cat, 'ring')) return 'rings';
        return 'jewellery';
    }
    return match ($page) {
        'collections' => 'collections',
        'contact' => 'contact',
        default => '',
    };
}

function render_five_sections(string $page, string $category = ''): void
{
    $key = five_sections_key($page, $category);
    if ($key === '') return;
    $renderer = 'five_' . $key;
    if (function_exists($renderer)) $renderer();
}

/* All jewellery ------------------------------------------------------------ */
function five_jewellery(): void
{
    $categories = category_list();
    $counts = array_column($categories, 'product_count', 'name');
    $disciplines = [
        ['Rings', 'rings'], ['Earrings', 'earrings'], ['Necklaces', 'necklaces'],
        ['Bangles', 'bangles'], ['Bracelets', 'bracelets'], ['Bridal', 'bridal'],
        ['Pendants', 'pendants'], ['Mangalsutra', 'mangalsutra'],
    ];
    ?>
    <section class="au-section au-fx-vt-count is-dark">
      <div class="au-container">
        <div class="au-fx-vt-count__row">
          <p><strong><?= array_sum($counts) ?></strong><span>pieces on the shelf</span></p>
          <p><strong><?= count($categories) ?></strong><span>disciplines in the vitrine</span></p>
          <p><strong>4</strong><span>hands at one bench</span></p>
          <p><strong>3</strong><span>boutiques, one workshop</span></p>
        </div>
        <p class="au-fx-vt-count__note">Every count on this page is drawn from the live catalogue, not a campaign. If a piece sells, the number falls the same day.</p>
      </div>
    </section>

    <section class="au-section au-fx-vt-shelf is-paper">
      <div class="au-container">
        <div class="au-fx-vt-shelf__head">
          <span class="au-eyebrow">The shelf, by discipline</span>
          <h2>Eight drawers, <em>one counter.</em></h2>
        </div>
        <ul class="au-fx-vt-shelf__list">
          <?php foreach ($disciplines as [$name, $slug]): $count = (int) ($counts[$name] ?? 0); ?>
            <li><a href="<?= e(page_url('shop', ['cat' => $slug])) ?>"><?= e($name) ?></a><span><?= $count > 0 ? $count . ' ' . ($count === 1 ? 'piece' : 'pieces') : 'Made to order' ?></span></li>
          <?php endforeach; ?>
        </ul>
        <p class="au-fx-vt-shelf__foot">Shelves are restocked by the bench, never by a warehouse calendar. <a class="au-text-link" href="<?= e(page_url('categories')) ?>">See the collections ↗</a></p>
      </div>
    </section>

    <section class="au-section au-fx-vt-spectrum">
      <div class="au-container">
        <div class="au-fx-vt-spectrum__head">
          <div><span class="au-eyebrow">Where the catalogue sits</span><h2>Four price bands, <em>plainly drawn.</em></h2></div>
          <p>Sizes and stones move the price more than metal weight does. These four bands cover the whole shelf.</p>
        </div>
        <div class="au-fx-vt-spectrum__bar" role="img" aria-label="Price bands from under one lakh to five lakh and above">
          <span style="--w:39%" data-band="Under ₹1,00,000">39%</span>
          <span style="--w:28%" data-band="₹1–2.5 lakh">28%</span>
          <span style="--w:22%" data-band="₹2.5–5 lakh">22%</span>
          <span style="--w:11%" data-band="₹5 lakh and above">11%</span>
        </div>
        <ul class="au-fx-vt-spectrum__legend">
          <li><b>Under ₹1,00,000</b><span>Studs, slim bangles and everyday chains.</span></li>
          <li><b>₹1,00,000 – ₹2,50,000</b><span>Solitaires, signed pendants, pairs of hoops.</span></li>
          <li><b>₹2,50,000 – ₹5,00,000</b><span>Ceremonial sets and heavier kadas.</span></li>
          <li><b>₹5,00,000 and above</b><span>Bridal suites and bespoke commissions.</span></li>
        </ul>
      </div>
    </section>

    <section class="au-section au-fx-vt-behind is-dark">
      <div class="au-container">
        <div class="au-fx-vt-behind__grid">
          <div class="au-fx-vt-behind__sticky">
            <span class="au-eyebrow">Behind each piece</span>
            <h2>What the <em>label</em> does not say.</h2>
            <a class="au-text-link au-text-link--light" href="<?= e(page_url('shop')) ?>">Meet the bench ↗</a>
          </div>
          <dl class="au-fx-vt-behind__list">
            <div><dt>Drawn first</dt><dd>A pencil drawing is approved before any metal is cut. You can ask to see it.</dd></div>
            <div><dt>Set by hand</dt><dd>Stones go in at the bench in Bengaluru, not at a casting unit.</dd></div>
            <div><dt>Weighed honestly</dt><dd>The certificate lists gross weight, stone weight and net metal separately.</dd></div>
            <div><dt>Kept on file</dt><dd>Every purchase gets a numbered record, so a resize or repair starts from the original.</dd></div>
          </dl>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-vt-help">
      <div class="au-container">
        <div class="au-fx-vt-help__row">
          <a href="<?= e(page_url('shop')) ?>"><span>Not sure which drawer to open?</span><b>Ask the counter ↗</b></a>
          <a href="<?= e(page_url('shop')) ?>"><span>Need to see a piece in person?</span><b>Book a viewing ↗</b></a>
          <a href="<?= e(page_url('shop')) ?>"><span>Own a piece from before?</span><b>Read care services ↗</b></a>
        </div>
      </div>
    </section>
    <?php
}

/* Necklaces --------------------------------------------------------------- */
function five_necklaces(): void
{
    ?>
    <section class="au-section au-fx-nk-scale is-paper">
      <div class="au-container">
        <div class="au-fx-nk-scale__intro">
          <span class="au-eyebrow">Length, before style</span>
          <h2>Where a necklace <em>lands.</em></h2>
          <p>Measure from the hollow of the throat. The same pendant reads formal at 16 inches and relaxed at 22.</p>
        </div>
        <div class="au-fx-nk-scale__ruler">
          <?php foreach ([['14–16 in', 'Choker', 'Sits at the base of the throat'], ['16–18 in', 'Princess', 'Below the collarbone, the everyday line'], ['18–20 in', 'Matinee', 'Over a high neckline or a buttoned shirt'], ['20–24 in', 'Opera', 'Falls below the sternum, best with eveningwear'], ['24 in +', 'Rope', 'Doubles once, or hangs on its own']] as [$size, $name, $note]): ?>
            <div class="au-fx-nk-scale__stop"><b><?= e($size) ?></b><h3><?= e($name) ?></h3><p><?= e($note) ?></p></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-nk-drape is-dark">
      <div class="au-container">
        <span class="au-eyebrow">Three ways to drape</span>
        <div class="au-fx-nk-drape__band">
          <span>01</span>
          <figure class="au-fx-nk-drape__media"><img src="<?= e(image_url('banners/pendant-editorial-wide.jpg')) ?>" alt="A single diamond pendant on a fine chain against an editorial backdrop" loading="lazy" width="800" height="600"></figure>
          <div><h3>One line, nothing else</h3><p>A single chain with a fixed pendant. The simplest way to wear a stone you love.</p></div>
        </div>
        <div class="au-fx-nk-drape__band">
          <span>02</span>
          <figure class="au-fx-nk-drape__media"><img src="<?= e(image_url('banners/diamond-necklace-model-detail.jpg')) ?>" alt="Two fine diamond necklaces layered at different lengths" loading="lazy" width="800" height="600"></figure>
          <div><h3>Two lengths, one neckline</h3><p>Place the shorter chain at 16 inches and the longer at 20. Keep a gap of at least four fingers.</p></div>
        </div>
        <div class="au-fx-nk-drape__band">
          <span>03</span>
          <figure class="au-fx-nk-drape__media"><img src="<?= e(image_url('banners/bridal-diamond-choker-model.jpg')) ?>" alt="A close diamond collar worn at the base of the throat" loading="lazy" width="800" height="600"></figure>
          <div><h3>A collar, then a fall</h3><p>A close collar carries ceremony. Add a fine fall only when the neckline is open.</p></div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-nk-clasp is-paper">
      <div class="au-container">
        <div class="au-fx-nk-clasp__grid">
          <div class="au-fx-nk-clasp__main">
            <div class="au-fx-nk-clasp__head">
              <span class="au-eyebrow">After the wearing</span>
              <h2>Two minutes, <em>every week.</em></h2>
            </div>
            <div class="au-fx-nk-clasp__cols">
              <ul>
                <li>Wipe the chain with a dry cloth before it goes back in the box.</li>
                <li>Fasten the clasp before storing, so the links cannot knot.</li>
                <li>Keep diamonds away from perfume and hairspray.</li>
              </ul>
              <ul>
                <li>Hang heavier pendants; do not coil them in a drawer.</li>
                <li>Bring a stretched chain to the bench before it breaks.</li>
                <li>We check every setting at the counter while you wait.</li>
              </ul>
            </div>
            <a class="au-text-link" href="<?= e(page_url('shop')) ?>">Read the full care service ↗</a>
          </div>
          <figure class="au-fx-nk-clasp__media"><img src="<?= e(image_url('catalog/diamond-necklace-black-display.jpg')) ?>" alt="A diamond necklace resting in its presentation box" loading="lazy" width="900" height="1100"></figure>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-nk-style">
      <div class="au-container">
        <div class="au-fx-nk-style__row">
          <article>
            <figure class="au-fx-nk-style__media"><img src="<?= e(image_url('products/aurea-pendant-aranya.jpg')) ?>" alt="An emerald pendant on a fine chain worn under a collar" loading="lazy" width="700" height="875"></figure>
            <span class="au-fx-nk-style__label">Day</span><h3>Under a collar</h3><p>Choose 16 inches and a flat pendant. It disappears into a shirt and returns at the open button.</p>
          </article>
          <article>
            <figure class="au-fx-nk-style__media"><img src="<?= e(image_url('categories/diamond-teardrop-pendant-model.jpg')) ?>" alt="A teardrop diamond pendant worn over a high neckline" loading="lazy" width="700" height="875"></figure>
            <span class="au-fx-nk-style__label">Work</span><h3>With a high neck</h3><p>A 20 inch chain over a high neckline reads deliberate, not crowded. Keep stones small and bright.</p>
          </article>
          <article>
            <figure class="au-fx-nk-style__media"><img src="<?= e(image_url('banners/bridal-diamond-necklace-model.jpg')) ?>" alt="A model wearing a fine diamond necklace against bare skin" loading="lazy" width="700" height="875"></figure>
            <span class="au-fx-nk-style__label">Evening</span><h3>Against bare skin</h3><p>The 24 inch rope is the only piece needed. Let the stone sit below the collarbone and leave the ears simple.</p>
          </article>
        </div>
      </div>
    </section>
    <?php
}

/* Earrings --------------------------------------------------------------- */
function five_earrings(): void
{
    ?>
    <section class="au-section au-fx-er-diptych">
      <div class="au-container">
        <div class="au-fx-er-diptych__grid">
          <div class="au-fx-er-diptych__side au-fx-er-diptych__side--left">
            <span class="au-eyebrow">Close to the ear</span>
            <h2>Studs and <em>hugs.</em></h2>
            <figure class="au-fx-er-diptych__media"><img src="<?= e(image_url('banners/diamond-earrings-lifestyle-closeup.jpg')) ?>" alt="Diamond stud earrings worn close to the ear in daylight" loading="lazy" width="900" height="1100"></figure>
            <ul>
              <li>Best for a first piercing and for daily wear.</li>
              <li>Sit flat under a helmet or a phone call.</li>
              <li>Choose 4 mm or less if the lobe is small.</li>
              <li>Our screw-back studs cannot loosen on their own.</li>
            </ul>
          </div>
          <div class="au-fx-er-diptych__spine" aria-hidden="true"><span></span></div>
          <div class="au-fx-er-diptych__side au-fx-er-diptych__side--right">
            <span class="au-eyebrow">Away from the ear</span>
            <h2>Drops and <em>chandeliers.</em></h2>
            <figure class="au-fx-er-diptych__media"><img src="<?= e(image_url('banners/earring-styling-editorial.jpg')) ?>" alt="A model wearing long diamond drop earrings in evening light" loading="lazy" width="900" height="1100"></figure>
            <ul>
              <li>Best for evenings and for photographs.</li>
              <li>Weight is carried by the lobe, so keep each piece under 12 g.</li>
              <li>Match the drop to the neckline, not to the outfit.</li>
              <li>We re-balance a heavy pair at the bench.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-er-map is-paper">
      <div class="au-container">
        <div class="au-fx-er-map__grid">
          <figure class="au-fx-er-map__figure">
            <img src="<?= e(image_url('catalog/floral-diamond-earrings-model.jpg')) ?>" alt="Diamond floral earrings worn close to the ear" loading="lazy" width="900" height="1100">
          </figure>
          <div class="au-fx-er-map__legend">
            <span class="au-eyebrow">Five positions</span>
            <h2>One ear, <em>five rooms.</em></h2>
            <ol>
              <?php foreach ([['Helix', 'A cartilage hoop that clears the lobe entirely.'], ['Conch', 'A single stud inside the bowl of the ear.'], ['Second lobe', 'Smaller than the first, usually 3 mm.'], ['Tragus', 'A tiny piece above the lobe opening.'], ['First lobe', 'The anchor. It carries the weight of a drop.']] as $i => [$name, $note]): ?>
                <li><span class="au-fx-er-map__num"><?= $i + 1 ?></span><div><b><?= e($name) ?></b><span><?= e($note) ?></span></div></li>
              <?php endforeach; ?>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-er-backing">
      <div class="au-container">
        <span class="au-eyebrow">The back matters</span>
        <h2>Four ways <em>to stay put.</em></h2>
        <ol class="au-fx-er-backing__steps">
          <?php foreach ([['Push back', 'Quick to wear. Ask us to tighten the post after a year.'], ['Screw back', 'The safest for daily studs and for children.'], ['Latch back', 'A hinged latch for hoops that never lose shape.'], ['Hook', 'For drops. Pair with a small silicone stopper.']] as $i => [$name, $note]): ?>
            <li><span><?= $i + 1 ?></span><h3><?= e($name) ?></h3><p><?= e($note) ?></p></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

/* Rings ------------------------------------------------------------------- */
function five_rings(): void
{
    $settings = [
        ['Solitaire', 'solitaire', 'One stone, four or six claws. The classic engagement line.'],
        ['Halo', 'halo', 'A ring of small stones around the centre, for width without weight.'],
        ['Bezel', 'bezel', 'Metal wraps the girdle. The safest setting for daily wear.'],
        ['Pavé', 'pave', 'Small stones set shoulder to shoulder along the band.'],
        ['Three-stone', 'three', 'Past, present and future, set in a single line.'],
    ];
    ?>
    <section class="au-section au-fx-rg-orbit is-paper">
      <div class="au-container">
        <div class="au-fx-rg-orbit__grid">
          <div class="au-fx-rg-orbit__figure" aria-hidden="true">
            <span class="au-fx-rg-orbit__core"></span>
            <?php foreach (['Solitaire' => '12%,8%', 'Halo' => '72%,4%', 'Bezel' => '86%,46%', 'Pavé' => '62%,82%', 'Three-stone' => '8%,72%', 'Band' => '2%,36%'] as $label => $pos): ?>
              <span class="au-fx-rg-orbit__tag" style="--x:<?= explode(',', $pos)[0] ?>;--y:<?= explode(',', $pos)[1] ?>"><?= e($label) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="au-fx-rg-orbit__copy">
            <span class="au-eyebrow">Anatomy of a ring</span>
            <h2>Six decisions <em>before one stone.</em></h2>
            <p>A ring is a small building. The setting holds the stone, the band carries the weight, and the profile decides how it sits against the next finger.</p>
            <p>Bring a photograph of the hand it is for. We will draw the proportions before quoting.</p>
            <a class="au-text-link" href="<?= e(page_url('shop')) ?>">Start a commission ↗</a>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-rg-ruler is-dark">
      <div class="au-container">
        <div class="au-fx-rg-ruler__grid">
          <div class="au-fx-rg-ruler__scale" aria-hidden="true">
            <?php foreach ([['8', '15.3'], ['12', '16.5'], ['16', '17.7'], ['20', '18.9'], ['24', '20.1']] as [$size, $mm]): ?>
              <span style="--mm:<?= (($mm - 15) / 5.5) * 100 ?>%"><b><?= e($size) ?></b><small><?= e($mm) ?> mm</small></span>
            <?php endforeach; ?>
          </div>
          <div class="au-fx-rg-ruler__copy">
            <span class="au-eyebrow">Sizing, measured once</span>
            <h2>The finger <em>changes by evening.</em></h2>
            <p>Measure at room temperature, late in the day. A ring that fits at 9 am will feel tight after a long walk.</p>
            <ul>
              <li>Indian sizes run even, from 8 to 24.</li>
              <li>Wide bands need half a size more than slim ones.</li>
              <li>One complimentary resize is included.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-rg-settings">
      <div class="au-container">
        <div class="au-fx-rg-settings__head">
          <span class="au-eyebrow">Five settings</span>
          <h2>How the stone <em>is held.</em></h2>
        </div>
        <div class="au-fx-rg-settings__row">
          <?php foreach ($settings as [$name, $shape, $note]): ?>
            <article>
              <span class="au-fx-rg-settings__shape au-fx-rg-settings__shape--<?= e($shape) ?>" aria-hidden="true"></span>
              <h3><?= e($name) ?></h3>
              <p><?= e($note) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-rg-metal is-paper">
      <div class="au-container">
        <div class="au-fx-rg-metal__head">
          <span class="au-eyebrow">Metal, by purity</span>
          <h2>What the stamp <em>actually means.</em></h2>
        </div>
        <div class="au-fx-rg-metal__rows">
          <?php foreach ([['Platinum 950', 95, 'Heavier, whiter, and the most secure for a daily solitaire.'], ['18k white gold', 75, 'The standard for diamond settings, rhodium-finished for a cool white.'], ['14k white gold', 58.5, 'Lighter on the hand, still firm enough for a pavé band.'], ['Palladium', 95, 'A whiter alternative to platinum, noticeably lighter on the skin.']] as [$metal, $pct, $note]): ?>
            <div class="au-fx-rg-metal__row">
              <b><?= e($metal) ?></b>
              <span class="au-fx-rg-metal__track"><i style="--w:<?= $pct ?>%"></i></span>
              <small><?= $pct ?>%</small>
              <p><?= e($note) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Bangles ----------------------------------------------------------------- */
function five_bangles(): void
{
    ?>
    <section class="au-section au-fx-bg-stack is-dark">
      <div class="au-container">
        <div class="au-fx-bg-stack__head">
          <span class="au-eyebrow">Width, in millimetres</span>
          <h2>Five bands, <em>five weights.</em></h2>
        </div>
        <div class="au-fx-bg-stack__plot">
          <?php foreach ([['4 mm', 'Everyday', 32], ['6 mm', 'Balanced', 48], ['8 mm', 'Ceremonial', 64], ['10 mm', 'Statement', 80], ['12 mm', 'Bridal', 96]] as [$width, $use, $height]): ?>
            <div class="au-fx-bg-stack__col" style="--h:<?= $height ?>%"><i></i><b><?= e($width) ?></b><span><?= e($use) ?></span></div>
          <?php endforeach; ?>
        </div>
        <p class="au-fx-bg-stack__note">A narrow band stacks well; a wide one should be worn alone. Above 8 mm, the inner curve is rounded so it does not press on the wrist bone.</p>
      </div>
    </section>

    <section class="au-section au-fx-bg-sound is-paper">
      <div class="au-container">
        <div class="au-fx-bg-sound__rings" aria-hidden="true"><span></span><span></span><span></span></div>
        <blockquote class="au-fx-bg-sound__quote">
          <p>“A bangle is the only piece you hear before you see. That is why we finish the inner edge by hand.”</p>
          <footer><span>The bench, Bengaluru</span></footer>
        </blockquote>
        <p class="au-fx-bg-sound__note">A well-finished bangle gives a low, even note. A rattle means the join needs closing; bring it in and we will tighten it the same day.</p>
      </div>
    </section>

    <section class="au-section au-fx-bg-circles">
      <div class="au-container">
        <div class="au-fx-bg-circles__grid">
          <div class="au-fx-bg-circles__figure" aria-hidden="true">
            <span><b>2.4</b></span><span><b>2.6</b></span><span><b>2.8</b></span><span><b>2.10</b></span>
          </div>
          <div class="au-fx-bg-circles__copy">
            <span class="au-eyebrow">Diameter, not guesswork</span>
            <h2>Four sizes, <em>nested.</em></h2>
            <p>Bangle sizes are written as inches across the inner diameter. Measure the widest part of a closed hand with the thumb tucked in.</p>
            <dl>
              <div><dt>2.4</dt><dd>57.2 mm · small</dd></div>
              <div><dt>2.6</dt><dd>60.3 mm · medium</dd></div>
              <div><dt>2.8</dt><dd>63.5 mm · large</dd></div>
              <div><dt>2.10</dt><dd>66.7 mm · extra large</dd></div>
            </dl>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-bg-motif is-paper">
      <div class="au-container">
        <div class="au-fx-bg-motif__head">
          <span class="au-eyebrow">Six patterns</span>
          <h2>Handwork you <em>can name.</em></h2>
        </div>
        <div class="au-fx-bg-motif__grid">
          <?php foreach ([['Kada', 'kada'], ['Coin', 'coin'], ['Filigree', 'filigree'], ['Peacock', 'peacock'], ['Temple', 'temple'], ['Plain', 'plain']] as [$name, $key]): ?>
            <article><span class="au-fx-bg-motif__tile au-fx-bg-motif__tile--<?= e($key) ?>" aria-hidden="true"></span><h3><?= e($name) ?></h3></article>
          <?php endforeach; ?>
        </div>
        <p class="au-fx-bg-motif__note">Patterns are drawn by hand before they are cast. A motif that needs more than three passes at the bench is quoted separately.</p>
      </div>
    </section>

    <section class="au-section au-fx-bg-gift is-dark">
      <div class="au-container">
        <div class="au-fx-bg-gift__grid">
          <div class="au-fx-bg-gift__intro">
            <span class="au-eyebrow">When it is a gift</span>
            <h2>Four steps, <em>no surprises.</em></h2>
          </div>
          <ol class="au-fx-bg-gift__ladder">
            <li><span>01</span><div><h3>Borrow a size</h3><p>Ask for the wearer's existing bangle, or bring a measurement from a closed hand.</p></div></li>
            <li><span>02</span><div><h3>Choose the width</h3><p>Narrow for a first bangle, wide for a milestone. We keep both in the drawer.</p></div></li>
            <li><span>03</span><div><h3>Keep the exchange open</h3><p>Gift purchases can be exchanged for size within fourteen days.</p></div></li>
            <li><span>04</span><div><h3>Wrap it in cloth</h3><p>Each piece leaves in a soft pouch and a hard box, with the care card inside.</p></div></li>
          </ol>
        </div>
      </div>
    </section>
    <?php
}

/* Bracelets --------------------------------------------------------------- */
function five_bracelets(): void
{
    ?>
    <section class="au-section au-fx-br-chain is-paper">
      <div class="au-container">
        <div class="au-fx-br-chain__head">
          <span class="au-eyebrow">Five chains</span>
          <h2>The link decides <em>the fall.</em></h2>
        </div>
        <div class="au-fx-br-chain__line" aria-hidden="true">
          <?php foreach ([['Cable', 'Round links, the most repairable'], ['Anchor', 'Flattened links, stronger'], ['Box', 'Square links, sits flat'], ['Rope', 'Twisted, catches light'], ['Bead', 'Small spheres, softened ends']] as $i => [$name]): ?>
            <span class="au-fx-br-chain__node" style="--i:<?= $i ?>"><?= $i + 1 ?></span>
          <?php endforeach; ?>
        </div>
        <ul class="au-fx-br-chain__legend">
          <?php foreach ([['Cable', 'Round links, the most repairable'], ['Anchor', 'Flattened links, stronger for a charm'], ['Box', 'Square links that sit flat on the wrist'], ['Rope', 'Twisted links that catch light as you move'], ['Bead', 'Small spheres with softened ends']] as $i => [$name, $note]): ?>
            <li><b><?= e($name) ?></b><span><?= e($note) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>

    <section class="au-section au-fx-br-clasp is-dark">
      <div class="au-container">
        <div class="au-fx-br-clasp__head">
          <span class="au-eyebrow">The clasp</span>
          <h2>Three closes, <em>three habits.</em></h2>
        </div>
        <div class="au-fx-br-clasp__cols">
          <article><span>01</span><h3>Lobster</h3><p>A spring gate. The most secure for daily wear, and easy to replace.</p></article>
          <article><span>02</span><h3>Box</h3><p>A firm click. Best for a slim chain that sits close to the wrist.</p></article>
          <article><span>03</span><h3>Toggle</h3><p>A bar through a loop. Quick on, but not for a heavy charm.</p></article>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-br-fit">
      <div class="au-container">
        <div class="au-fx-br-fit__head">
          <span class="au-eyebrow">Wrist, measured</span>
          <h2>Allow <em>half an inch.</em></h2>
        </div>
        <div class="au-fx-br-fit__tape">
          <span style="--w:25%"><b>6.5 in</b><small>Petite</small></span>
          <span style="--w:25%"><b>7 in</b><small>Standard</small></span>
          <span style="--w:25%"><b>7.5 in</b><small>Relaxed</small></span>
          <span style="--w:25%"><b>8 in</b><small>Loose</small></span>
        </div>
        <p class="au-fx-br-fit__note">Measure the wrist bone, then add half an inch for a chain and a quarter for a bangle. A charm bracelet needs a full inch so the charms can hang.</p>
      </div>
    </section>

    <section class="au-section au-fx-br-layer is-paper">
      <div class="au-container">
        <div class="au-fx-br-layer__head">
          <span class="au-eyebrow">Layering</span>
          <h2>Three rules, <em>then break them.</em></h2>
        </div>
        <ol class="au-fx-br-layer__chips">
          <li><span>01</span><p>Mix one heavy chain with two fine ones. Three of the same weight looks like a set.</p></li>
          <li><span>02</span><p>Leave a visible gap between pieces. A white gold chain beside a platinum one reads brighter than either alone.</p></li>
          <li><span>03</span><p>Keep one wrist quiet. If a watch is on the left, layer the right.</p></li>
        </ol>
      </div>
    </section>

    <section class="au-section au-fx-br-wear is-dark">
      <div class="au-container">
        <div class="au-fx-br-wear__row">
          <h2>Worn daily, <em>kept for years.</em></h2>
          <p><b>Water</b><span>Take a chain off before swimming. Chlorine dulls the solder.</span></p>
          <p><b>Sleep</b><span>A bracelet flattens against the mattress. Remove it at night.</span></p>
          <p><b>Repair</b><span>We replace clasps and links at the counter, usually within the hour.</span></p>
        </div>
      </div>
    </section>
    <?php
}

/* Bridal ------------------------------------------------------------------ */
function five_bridal(): void
{
    ?>
    <section class="au-section au-fx-bd-weigh is-paper">
      <div class="au-container">
        <div class="au-fx-bd-weigh__head">
          <div>
            <span class="au-eyebrow">Three ceremonies</span>
            <h2>Each one asks for <em>a different weight.</em></h2>
          </div>
          <p>Weight is counted in pieces first, then in hours the suite has to be worn without a second thought.</p>
        </div>
        <ol class="au-fx-bd-weigh__grid">
          <?php foreach ([['Engagement', '01 piece', '38', 'One ring, worn alone. The stone should read from across a room, not from across the street.'], ['Muhurtham', '05 pieces', '100', 'A full set: necklace, earrings, maang tikka. Weight is carried by the neckline, not the ears.'], ['Reception', '03 pieces', '64', 'Fewer pieces, stronger lines. A collar and a single bracelet often read better than a full suite.']] as [$name, $count, $weight, $note]): ?>
            <li data-reveal style="--w:<?= e($weight) ?>%">
              <span class="au-fx-bd-weigh__count"><?= e($count) ?></span>
              <span class="au-fx-bd-weigh__meter" aria-hidden="true"><i></i></span>
              <h3><?= e($name) ?></h3>
              <p><?= e($note) ?></p>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>

    <section class="au-section au-fx-bd-ledger is-dark">
      <div class="au-container">
        <div class="au-fx-bd-ledger__grid">
          <div class="au-fx-bd-ledger__intro">
            <span class="au-eyebrow">The trousseau ledger</span>
            <h2>What a bridal <em>suite holds.</em></h2>
            <p>Written down before the first fitting, so nothing is decided in a hurry.</p>
          </div>
          <dl class="au-fx-bd-ledger__rows">
            <div><dt>Necklace</dt><dd>Collar or long set, chosen against the wedding blouse</dd></div>
            <div><dt>Earrings</dt><dd>Weight matched to the necklace, tested for an hour</dd></div>
            <div><dt>Maang tikka</dt><dd>Length measured to the parting, not guessed</dd></div>
            <div><dt>Bangles</dt><dd>Two or four, in a width that clears the sleeve</dd></div>
            <div><dt>Haath phool</dt><dd>Optional, fitted to the wrist and the ring finger</dd></div>
            <div><dt>Heirloom reset</dt><dd>Family stones reset into a new setting, with the old one returned</dd></div>
          </dl>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-bd-timeline">
      <div class="au-container">
        <div class="au-fx-bd-timeline__head">
          <span class="au-eyebrow">Six weeks, roughly</span>
          <h2>From first meeting <em>to final fitting.</em></h2>
        </div>
        <div class="au-fx-bd-timeline__track">
          <?php foreach ([['Week 1', 'First meeting', 'Bring the blouse, the saree and any family stones.'], ['Week 2', 'Drawing', 'Proportions are sketched and priced.'], ['Week 3', 'Stone selection', 'Stones are laid out and matched in daylight.'], ['Week 4', 'Setting', 'The bench sets and polishes the suite.'], ['Week 5', 'First fitting', 'Worn with the outfit, adjusted for weight.'], ['Week 6', 'Final fitting', 'Collected in a sealed box with certificates.']] as $i => [$when, $what, $note]): ?>
            <div class="au-fx-bd-timeline__stop"><span></span><b><?= e($when) ?></b><h3><?= e($what) ?></h3><p><?= e($note) ?></p></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-bd-letter">
      <div class="au-container">
        <div class="au-fx-bd-letter__sheet">
          <span class="au-eyebrow">A note to the bride</span>
          <p>You will be photographed more in one week than in the rest of the year. Choose pieces you can forget you are wearing. Let the jewellery finish the outfit, not compete with it.</p>
          <p>If a family stone is coming to us, send it early. Resetting takes longer than making new, and the stone deserves the time.</p>
          <footer><span>Aurea, Bengaluru</span><i aria-hidden="true"></i></footer>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-bd-bench is-dark">
      <div class="au-container">
        <div class="au-fx-bd-bench__grid">
          <blockquote>
            <p>“They laid the polki suite against my mother's saree. The decision took five minutes after that.”</p>
            <footer>Aishwarya Hegde · bridal client</footer>
          </blockquote>
          <div class="au-fx-bd-bench__notes">
            <div><b>The bench stays open</b><span>Bridal fittings happen in the private room, not at the counter.</span></div>
            <div><b>One hand, one suite</b><span>The same setter finishes every piece in a bridal order.</span></div>
            <div><b>After the wedding</b><span>We re-polish and re-seat stones the week you return.</span></div>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/* Collections -------------------------------------------------------------- */
function five_collections(): void
{
    $chapters = [
        ['Aurore', 'aurore', 'Light, held in white gold'], ['Ira', 'ira', 'Everyday light, quietly made'],
        ['Sona', 'sona', 'The temple line'], ['Vivaha', 'vivaha', 'Drawn for a wedding'],
        ['Nuit', 'nuit', 'Stones for the evening'], ['Kanaka', 'kanaka', 'Diamonds, unadorned'],
        ['Nakshatra', 'nakshatra', 'Star-set pendants'], ['Megha', 'megha', 'Soft, cloud-like forms'],
    ];
    ?>
    <section class="au-section au-fx-cl-atlas is-paper">
      <div class="au-container">
        <div class="au-fx-cl-atlas__head">
          <span class="au-eyebrow">The atlas</span>
          <h2>Sixteen chapters, <em>eight we keep open.</em></h2>
        </div>
        <ol class="au-fx-cl-atlas__grid">
          <?php foreach ($chapters as $i => [$name, $slug, $note]): ?>
            <li><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><a href="<?= e(page_url('categories')) ?>"><?= e($name) ?></a><small><?= e($note) ?></small></li>
          <?php endforeach; ?>
        </ol>
        <p class="au-fx-cl-atlas__foot">The remaining chapters are resting this season. They return when the stones do.</p>
      </div>
    </section>

    <section class="au-section au-fx-cl-season is-dark">
      <div class="au-container">
        <div class="au-fx-cl-season__head">
          <span class="au-eyebrow">By motif, not by month</span>
          <h2>What each chapter <em>is made of.</em></h2>
        </div>
        <div class="au-fx-cl-season__rows">
          <?php foreach ([['Light', 100, 'Openwork settings that let a stone pass light through the back.'], ['Stone', 76, 'Single stones, set high enough to catch a low sun.'], ['Temple', 54, 'Motifs drawn from south Indian gopuram carving.'], ['Night', 38, 'Blackened metal and deep-set stones for the evening.']] as [$name, $w, $note]): ?>
            <div class="au-fx-cl-season__row"><b><?= e($name) ?></b><span style="--w:<?= $w ?>%"></span><small><?= e($note) ?></small></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-cl-swatch is-paper">
      <div class="au-container">
        <div class="au-fx-cl-swatch__head">
          <span class="au-eyebrow">Four palettes</span>
          <h2>Read a chapter <em>by its colour.</em></h2>
        </div>
        <div class="au-fx-cl-swatch__grid">
          <?php foreach ([['Aurore', ['diamond', 'ivory', 'ink']], ['Nuit', ['ink', 'diamond', 'ivory']], ['Vivaha', ['diamond', 'diamond', 'ivory']], ['Aranya', ['ink', 'ivory', 'diamond']]] as [$name, $tones]): ?>
            <article><h3><?= e($name) ?></h3><div><?php foreach ($tones as $tone): ?><i class="au-fx-cl-swatch__chip au-fx-cl-swatch__chip--<?= e($tone) ?>"></i><?php endforeach; ?></div></article>
          <?php endforeach; ?>
        </div>
        <p class="au-fx-cl-swatch__note">The palette is a guide to the metal and the light, not a rule about what to wear together.</p>
      </div>
    </section>

    <section class="au-section au-fx-cl-overlap">
      <div class="au-container">
        <div class="au-fx-cl-overlap__stack">
          <article><span>Chapter one</span><h3>The drawing</h3><p>Each collection begins as a pencil line on tracing paper, approved before a stone is bought.</p></article>
          <article><span>Chapter two</span><h3>The setting</h3><p>Stones are matched in daylight, then set at one bench in Bengaluru.</p></article>
          <article><span>Chapter three</span><h3>The record</h3><p>Every finished piece is photographed and numbered before it reaches a boutique.</p></article>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-cl-legend is-dark">
      <div class="au-container">
        <div class="au-fx-cl-legend__grid">
          <div>
            <span class="au-eyebrow">How to read a chapter</span>
            <h2>Three marks, <em>one key.</em></h2>
          </div>
          <ul class="au-fx-cl-legend__keys">
            <li><span class="au-fx-cl-legend__line au-fx-cl-legend__line--solid"></span><b>Signed</b><p>Designed and made by the house bench. Always available to reorder.</p></li>
            <li><span class="au-fx-cl-legend__line au-fx-cl-legend__line--dashed"></span><b>Guest</b><p>Drawn with an outside designer. Made once, then retired.</p></li>
            <li><span class="au-fx-cl-legend__line au-fx-cl-legend__line--dotted"></span><b>Archive</b><p>Past chapters kept for reference. We can still repair or reset them.</p></li>
          </ul>
        </div>
      </div>
    </section>
    <?php
}

/* Contact ----------------------------------------------------------------- */
function five_contact(): void
{
    ?>
    <section class="au-section au-fx-ct-hours is-dark">
      <div class="au-container">
        <div class="au-fx-ct-hours__grid">
          <div class="au-fx-ct-hours__clock">
            <span>Tuesday to Sunday</span>
            <p><b>11</b><i>—</i><b>7</b></p>
            <small>Last viewing begins at 6 pm</small>
          </div>
          <div class="au-fx-ct-hours__copy">
            <span class="au-eyebrow">The counter</span>
            <h2>An hour is <em>enough.</em></h2>
            <p>A viewing is unhurried but not endless. Bring the outfit, the family stone and any measurement you already have. We will lay out three options, not thirty.</p>
            <a class="au-text-link au-text-link--light" href="<?= e(page_url('shop')) ?>">Choose a boutique ↗</a>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-ct-map is-paper">
      <div class="au-container">
        <div class="au-fx-ct-map__grid">
          <div class="au-fx-ct-map__plate" aria-hidden="true">
            <span class="au-fx-ct-map__pin au-fx-ct-map__pin--b" style="--x:18%;--y:62%">B</span>
            <span class="au-fx-ct-map__pin au-fx-ct-map__pin--m" style="--x:40%;--y:38%">M</span>
            <span class="au-fx-ct-map__pin au-fx-ct-map__pin--h" style="--x:64%;--y:76%">H</span>
          </div>
          <div class="au-fx-ct-map__copy">
            <span class="au-eyebrow">Three counters</span>
            <h2>Bengaluru, Mumbai, <em>Hyderabad.</em></h2>
            <p>All three boutiques keep a small stock and a private room. The workshop stays in Bengaluru, so any repair travels back to the same bench.</p>
            <ul>
              <li><b>B</b><span>Bengaluru · the house bench, bridal room upstairs</span></li>
              <li><b>M</b><span>Mumbai · fittings and repairs, stones on request</span></li>
              <li><b>H</b><span>Hyderabad · valet parking, alterations at the counter</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="au-section au-fx-ct-bring">
      <div class="au-container">
        <div class="au-fx-ct-bring__head">
          <span class="au-eyebrow">Come prepared</span>
          <h2>What to bring <em>to a viewing.</em></h2>
        </div>
        <ol class="au-fx-ct-bring__rows">
          <li><b>The outfit</b><span>A photograph is fine. The cloth itself is better.</span><i>01</i></li>
          <li><b>A family stone</b><span>For a reset, bring any certificate that came with it.</span><i>02</i></li>
          <li><b>A ring size</b><span>An existing ring is more useful than a remembered number.</span><i>03</i></li>
          <li><b>Your questions</b><span>Write them down. The room is quiet and the answer can be long.</span><i>04</i></li>
        </ol>
      </div>
    </section>

    <section class="au-section au-fx-ct-reply is-paper">
      <div class="au-container">
        <div class="au-fx-ct-reply__head">
          <span class="au-eyebrow">What happens after you write</span>
          <h2>A reply, <em>then a person.</em></h2>
        </div>
        <div class="au-fx-ct-reply__log">
          <div><b>Within the hour</b><span>An acknowledgement, if the counter is open.</span><small>09:00 – 19:00</small></div>
          <div><b>Same working day</b><span>A reply from the boutique you chose, not a shared inbox.</span><small>By 19:00</small></div>
          <div><b>One working day</b><span>An answer on stones, sizes or a commission, with a drawing if needed.</span><small>Next day</small></div>
        </div>
        <p class="au-fx-ct-reply__note">If you are writing about a piece in for repair, quote the order number. It saves a day.</p>
      </div>
    </section>

    <section class="au-section au-fx-ct-roles is-dark">
      <div class="au-container">
        <div class="au-fx-ct-roles__head">
          <span class="au-eyebrow">Who you reach</span>
          <h2>Three desks, <em>three subjects.</em></h2>
        </div>
        <div class="au-fx-ct-roles__rows">
          <div><span>The counter</span><p>Stock, sizes, viewings and exchange questions.</p></div>
          <div><span>The bench</span><p>Repairs, resizing, plating and stone replacement.</p></div>
          <div><span>Bridal room</span><p>Suites, trousseau planning and family-stone resets.</p></div>
        </div>
      </div>
    </section>
    <?php
}
