<?php
declare(strict_types=1);

/* Editorial sections shared by every view.
   One image is never used twice on the same page: views claim images through
   section_claim() and section_take_unique() before rendering them. */

function &section_registry(): array
{
    static $used = [];
    return $used;
}

function section_key(?string $path): string
{
    return strtolower(basename(str_replace('\\', '/', (string) $path)));
}

function section_is_free(?string $path): bool
{
    $key = section_key($path);
    return $key !== '' && !isset(section_registry()[$key]);
}

function section_claim(?string $path): string
{
    $registry = &section_registry();
    $registry[section_key($path)] = true;
    return image_url($path);
}

function section_take_unique(array $items, int $limit, string $field = 'image'): array
{
    $picked = [];
    $registry = &section_registry();
    foreach ($items as $item) {
        $key = section_key($item[$field] ?? '');
        if ($key === '' || isset($registry[$key])) {
            continue;
        }
        $registry[$key] = true;
        $picked[] = $item;
        if (count($picked) >= $limit) {
            break;
        }
    }
    return $picked;
}

/* Image beside a block of copy. $o: image, alt, eyebrow, title, body, link[label,url], reverse, tone. */
function section_feature(array $o): void
{
    $paper = ($o['tone'] ?? 'paper') === 'paper' ? ' section--paper' : '';
    $reverse = !empty($o['reverse']) ? ' feature--reverse' : '';
    ?>
    <section class="au-section<?= $paper ?>">
      <div class="au-container au-feature<?= $reverse ?>">
        <figure class="au-feature__media">
          <img src="<?= e(section_claim($o['image'] ?? '')) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" decoding="async" width="900" height="1125">
        </figure>
        <div class="au-feature__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p><?= e($o['body'] ?? '') ?></p>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Full-bleed photograph with an overlay and copy. $o: image, alt, eyebrow, title, body, link[label,url]. */
function section_band(array $o): void
{
    ?>
    <section class="au-band">
      <img class="au-band__media" src="<?= e(section_claim($o['image'] ?? '')) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" decoding="async" width="1600" height="900">
      <div class="au-container au-band__body">
        <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
        <h2><?= $o['title'] ?? '' ?></h2>
        <p><?= e($o['body'] ?? '') ?></p>
        <?php if (!empty($o['link'])): ?><a class="au-text-link au-text-link--light" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
      </div>
    </section>
    <?php
}

/* Three photographed moments. $o: items[[image,alt,eyebrow,title,note]], tone. */
function section_triptych(array $o): void
{
    $paper = ($o['tone'] ?? '') === 'paper' ? ' section--paper' : '';
    ?>
    <section class="au-section<?= $paper ?>">
      <div class="au-container">
        <?php if (!empty($o['eyebrow']) || !empty($o['title'])): ?>
          <div class="au-section-heading"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div></div>
        <?php endif; ?>
        <div class="au-triptych">
          <?php foreach ($o['items'] as $item): ?>
            <figure>
              <img src="<?= e(section_claim($item['image'] ?? '')) ?>" alt="<?= e($item['alt'] ?? '') ?>" loading="lazy" decoding="async" width="700" height="875">
              <figcaption><span class="au-eyebrow"><?= e($item['eyebrow'] ?? '') ?></span><strong><?= e($item['title'] ?? '') ?></strong><span><?= e($item['note'] ?? '') ?></span></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Three text-led cards. $o: eyebrow, title, items[[eyebrow,title,copy]], tone. */
function section_notes(array $o): void
{
    $paper = ($o['tone'] ?? '') === 'paper' ? ' section--paper' : '';
    ?>
    <section class="au-section<?= $paper ?>">
      <div class="au-container">
        <div class="au-section-heading"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div></div>
        <div class="au-story-grid">
          <?php foreach ($o['items'] as $item): ?>
            <article class="au-story-card">
              <span class="au-eyebrow"><?= e($item[0]) ?></span>
              <h2><?= e($item[1]) ?></h2>
              <p><?= e($item[2]) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Three quiet promises. $o: items[[label,title,note]], tone. */
function section_assurances(array $o = []): void
{
    $items = $o['items'] ?? [
        ['01 · Hallmarked', 'BIS platinum, IGI stones.', 'Every piece leaves the bench certified and numbered.'],
        ['02 · Insured', 'Delivered, fully covered.', 'Complimentary insured delivery across India in 3–5 days.'],
        ['03 · Kept', 'Care for a lifetime.', 'Resizing, polishing and setting checks at the atelier.'],
    ];
    $paper = ($o['tone'] ?? 'paper') === 'paper' ? ' section--paper' : '';
    ?>
    <section class="au-section<?= $paper ?>">
      <div class="au-container">
        <div class="au-assurances">
          <?php foreach ($items as $item): ?>
            <article><span><?= e($item[0]) ?></span><strong><?= e($item[1]) ?></strong><p><?= e($item[2]) ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* ---------- Premium editorial kit ---------------------------------------- */

function section_icon(string $name): string
{
    $paths = [
        'diamond' => '<path d="M12 3 3.5 9.6 12 21l8.5-11.4L12 3Z"/><path d="M3.5 9.6h17M8.4 9.6 12 3l3.6 6.6M8.4 9.6 12 21l3.6-11.4"/>',
        'hallmark' => '<path d="M12 3.5 19 6.5v5.2c0 4.2-3 7.4-7 8.8-4-1.4-7-4.6-7-8.8V6.5l7-3Z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
        'truck' => '<path d="M3 7h10v9H3zM13 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17" cy="18" r="1.6"/>',
        'gift' => '<path d="M4 10h16v10H4zM4 10V7h16v3M12 7v13"/><path d="M12 7S10.5 3.5 8 4.4 8.2 7 12 7Zm0 0s1.5-3.5 4-2.6S15.8 7 12 7Z"/>',
        'bench' => '<path d="M4 20h16M6 20V9h12v11M9 9V5h6v4"/><path d="M9 13h6M9 16h4"/>',
        'loupe' => '<circle cx="11" cy="11" r="6"/><path d="m15.5 15.5 4.5 4.5"/>',
        'spark' => '<path d="M12 3v18M3 12h18M6 6l12 12M18 6 6 18"/>',
        'cert' => '<path d="M6 3h12v13l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 7h6M9 10h4"/><path d="M9 16v4l3-2 3 2v-4"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'pin' => '<path d="M12 21s6.5-6 6.5-11a6.5 6.5 0 1 0-13 0C5.5 15 12 21 12 21Z"/><circle cx="12" cy="10" r="2.3"/>',
        'leaf' => '<path d="M5 19c0-8 5-13 14-14 0 9-5 14-14 14Z"/><path d="M5 19c3-4 6-6 10-8"/>',
        'box' => '<path d="M4 8h16v12H4zM4 8l2-4h12l2 4M12 8v12"/>',
        'phone' => '<path d="M6 3h4l2 5-3 2a12 12 0 0 0 5 5l2-3 5 2v4c0 1-1 2-2 2A16 16 0 0 1 4 5c0-1 1-2 2-2Z"/>',
        'mail' => '<path d="M3 6h18v12H3z"/><path d="m3 7 9 6 9-6"/>',
        'hand' => '<path d="M8 12V5.5a1.5 1.5 0 0 1 3 0V11m0-5.5a1.5 1.5 0 0 1 3 0V11m0-4.5a1.5 1.5 0 0 1 3 0v7a6 6 0 0 1-6 6h-1a6 6 0 0 1-6-6v-3a1.5 1.5 0 0 1 3 0"/>',
        'heart' => '<path d="M12 20s-7-4.35-7-9a4 4 0 0 1 7-2.65A4 4 0 0 1 19 11c0 4.65-7 9-7 9Z"/>',
    ];
    return '<svg class="au-icon" viewBox="0 0 24 24" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">' . ($paths[$name] ?? $paths['diamond']) . '</g></svg>';
}

function section_tone(array $o, string $default = ''): string
{
    $tone = $o['tone'] ?? $default;
    return $tone === 'dark' ? ' is-dark' : ($tone === 'paper' ? ' is-paper' : ($tone === 'edge' ? ' is-edge' : ''));
}

/* Page banner. Every page uses the same editorial band: image, black overlay,
   centred copy. Variants only change height, never alignment. */
function section_banner(array $o): void
{
    $variant = $o['variant'] ?? 'center';
    $image = $o['image'] ?? '';
    $links = $o['links'] ?? [];
    ?>
    <section class="au-s-banner au-s-banner--<?= e($variant) ?><?= $image ? ' au-s-banner--image' : '' ?>">
      <?php if ($image): ?>
        <figure class="au-s-banner__media"><img src="<?= e(section_claim($image)) ?>" alt="<?= e($o['alt'] ?? '') ?>" width="1600" height="900" <?= !empty($o['priority']) ? 'fetchpriority="high"' : 'loading="lazy"' ?>></figure>
      <?php endif; ?>
      <div class="au-container au-s-banner__body">
        <?php if (!empty($o['eyebrow'])): ?><span class="au-eyebrow"><?= e($o['eyebrow']) ?></span><?php endif; ?>
        <h1><?= $o['title'] ?? '' ?></h1>
        <?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?>
        <?php if ($links || !empty($o['meta'])): ?>
          <div class="au-s-banner__foot">
            <?php if (!empty($o['meta'])): ?><span class="au-s-banner__meta"><?= e($o['meta']) ?></span><?php endif; ?>
            <?php foreach ($links as $link): ?><a class="au-button<?= !empty($link[2]) ? ' au-button--outline' : '' ?>" href="<?= e($link[1]) ?>"><?= e($link[0]) ?></a><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
    <?php
}

/* Animated counters. Variants: rail, cards, dark, overlap. */
function section_stats(array $o): void
{
    $variant = $o['variant'] ?? 'rail';
    $image = $o['image'] ?? '';
    ?>
    <section class="au-s-stats au-s-stats--<?= e($variant) ?><?= section_tone($o) ?>">
      <div class="au-container">
        <?php if (!empty($o['title']) || !empty($o['eyebrow'])): ?>
          <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['note'])): ?><p><?= e($o['note']) ?></p><?php endif; ?></div>
        <?php endif; ?>
        <div class="au-s-stats__grid">
          <?php if ($image): ?><figure class="au-s-stats__media"><img src="<?= e(section_claim($image)) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" width="900" height="1100"></figure><?php endif; ?>
          <?php foreach ($o['items'] as $item): ?>
            <article class="au-s-stat">
              <strong><span class="js-count" data-count="<?= (int) $item[0] ?>" data-suffix="<?= e($item[1] ?? '') ?>"><?= (int) $item[0] ?></span></strong>
              <b><?= e($item[2]) ?></b>
              <p><?= e($item[3] ?? '') ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Asymmetric editorial split. Variants: offset (default), reverse, stack. */
function section_editorial(array $o): void
{
    $reverse = !empty($o['reverse']) ? ' is-reverse' : '';
    $stack = ($o['variant'] ?? '') === 'stack' ? ' is-stack' : '';
    ?>
    <section class="au-s-editorial<?= section_tone($o, 'paper') ?><?= $stack ?>">
      <div class="au-container au-s-editorial__grid<?= $reverse ?>">
        <figure class="au-s-editorial__media"><img src="<?= e(section_claim($o['image'] ?? '')) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" width="900" height="1150"></figure>
        <div class="au-s-editorial__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p class="au-s-lede"><?= e($o['body'] ?? '') ?></p>
          <?php if (!empty($o['points'])): ?>
            <ol class="au-s-editorial__points">
              <?php foreach ($o['points'] as $point): ?>
                <li><span><?= e($point[0]) ?></span><div><strong><?= e($point[1]) ?></strong><p><?= e($point[2]) ?></p></div></li>
              <?php endforeach; ?>
            </ol>
          <?php endif; ?>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Overlapping two-image composition with a floating suite card. */
function section_collage(array $o): void
{
    $suite = $o['suite'] ?? [];
    ?>
    <section class="au-s-collage<?= section_tone($o) ?><?= !empty($o['flip']) ? ' is-flipped' : '' ?>">
      <div class="au-container au-s-collage__grid">
        <div class="au-s-collage__stage">
          <figure class="au-s-collage__main"><img src="<?= e(section_claim($o['main']['image'] ?? '')) ?>" alt="<?= e($o['main']['alt'] ?? '') ?>" loading="lazy" width="900" height="1125"></figure>
          <figure class="au-s-collage__inset"><img src="<?= e(section_claim($o['inset']['image'] ?? '')) ?>" alt="<?= e($o['inset']['alt'] ?? '') ?>" loading="lazy" width="600" height="750"></figure>
        </div>
        <div class="au-s-collage__card">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p><?= e($o['body'] ?? '') ?></p>
          <?php if ($suite): ?>
            <ul class="au-s-collage__suite">
              <?php foreach ($suite as $index => $piece): ?>
                <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($piece) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if (!empty($o['link'])): ?><a class="au-button" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?></a><?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Mixed tile grid. Each item: kind=image|stat|quote|link. */
function section_bento(array $o): void
{
    ?>
    <section class="au-s-bento<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?></div>
        <div class="au-s-bento__grid">
          <?php foreach ($o['items'] as $item): ?>
            <?php if (($item['kind'] ?? 'image') === 'image'): ?>
              <a class="au-s-bento__tile au-s-bento__tile--image au-s-bento__tile--<?= e($item['size'] ?? 'std') ?>" href="<?= e($item['url'] ?? '#') ?>">
                <img src="<?= e(section_claim($item['image'] ?? '')) ?>" alt="<?= e($item['alt'] ?? '') ?>" loading="lazy" width="900" height="1100">
                <span class="au-s-bento__label"><span class="au-eyebrow"><?= e($item['eyebrow'] ?? '') ?></span><strong><?= e($item['title'] ?? '') ?></strong></span>
              </a>
            <?php elseif (($item['kind'] ?? '') === 'stat'): ?>
              <div class="au-s-bento__tile au-s-bento__tile--stat au-s-bento__tile--<?= e($item['size'] ?? 'std') ?>">
                <strong><span class="js-count" data-count="<?= (int) $item['value'] ?>" data-suffix="<?= e($item['suffix'] ?? '') ?>"><?= (int) $item['value'] ?></span></strong>
                <b><?= e($item['title'] ?? '') ?></b><p><?= e($item['body'] ?? '') ?></p>
              </div>
            <?php elseif (($item['kind'] ?? '') === 'quote'): ?>
              <blockquote class="au-s-bento__tile au-s-bento__tile--quote au-s-bento__tile--<?= e($item['size'] ?? 'std') ?>">
                <p><?= e($item['body'] ?? '') ?></p>
                <footer><strong><?= e($item['title'] ?? '') ?></strong><span><?= e($item['note'] ?? '') ?></span></footer>
              </blockquote>
            <?php else: ?>
              <a class="au-s-bento__tile au-s-bento__tile--link au-s-bento__tile--<?= e($item['size'] ?? 'std') ?>" href="<?= e($item['url'] ?? '#') ?>">
                <?= section_icon($item['icon'] ?? 'diamond') ?>
                <strong><?= e($item['title'] ?? '') ?></strong><span><?= e($item['body'] ?? '') ?></span><i>↗</i>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Progress meters. items: [label, value 0-100, note]. */
function section_meters(array $o): void
{
    ?>
    <section class="au-s-meters<?= section_tone($o, 'paper') ?>">
      <div class="au-container au-s-meters__grid">
        <div class="au-s-meters__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p><?= e($o['body'] ?? '') ?></p>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
        <div class="au-s-meters__list">
          <?php foreach ($o['items'] as $item): ?>
            <div class="au-s-meter">
              <div><strong><?= e($item[0]) ?></strong><span><?= e($item[3] ?? $item[1] . '%') ?></span></div>
              <span class="au-s-meter__track"><span class="au-s-meter__fill" style="--v:<?= max(0, min(100, (int) $item[1])) ?>%"></span></span>
              <?php if (!empty($item[2])): ?><p><?= e($item[2]) ?></p><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* CSS bar chart. items: [label, value, note]. */
function section_chart(array $o): void
{
    $max = 0;
    foreach ($o['items'] as $item) {
        $max = max($max, (int) $item[1]);
    }
    $max = $max ?: 1;
    $rows = ($o['variant'] ?? 'columns') === 'rows';
    ?>
    <section class="au-s-chart<?= $rows ? ' au-s-chart--rows' : '' ?><?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['note'])): ?><p><?= e($o['note']) ?></p><?php endif; ?></div>
        <div class="au-s-chart__plot">
          <?php foreach ($o['items'] as $item): ?>
            <div class="au-s-chart__col">
              <span class="au-s-chart__value"><?= e($item[2] ?? $item[1]) ?></span>
              <span class="au-s-chart__bar" style="--v:<?= round(((int) $item[1] / $max) * 100) ?>%" title="<?= e($item[0]) ?>: <?= e($item[2] ?? $item[1]) ?>"></span>
              <span class="au-s-chart__label"><?= e($item[0]) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!empty($o['caption'])): ?><p class="au-s-chart__caption"><?= e($o['caption']) ?></p><?php endif; ?>
      </div>
    </section>
    <?php
}

/* Icon boxes. items: [icon, title, copy]. */
function section_icons(array $o): void
{
    ?>
    <section class="au-s-icons<?= section_tone($o) ?><?= ($o['variant'] ?? '') === 'divided' ? ' is-divided' : '' ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?></div>
        <div class="au-s-icons__grid">
          <?php foreach ($o['items'] as $item): ?>
            <article class="au-s-iconbox"><?= section_icon($item[0]) ?><strong><?= e($item[1]) ?></strong><p><?= e($item[2]) ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Feature checklist with aside copy. */
function section_checklist(array $o): void
{
    ?>
    <section class="au-s-checklist<?= section_tone($o) ?>">
      <div class="au-container au-s-checklist__grid">
        <div>
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p><?= e($o['body'] ?? '') ?></p>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
        <ul class="au-s-checklist__list">
          <?php foreach ($o['items'] as $item): ?><li><span aria-hidden="true">✓</span><div><strong><?= e($item[0]) ?></strong><p><?= e($item[1]) ?></p></div></li><?php endforeach; ?>
        </ul>
      </div>
    </section>
    <?php
}

/* Accordion with optional media. items: [question, answer]. */
function section_accordion(array $o): void
{
    ?>
    <section class="au-s-accordion<?= section_tone($o, 'paper') ?>">
      <div class="au-container au-s-accordion__grid<?= empty($o['image']) ? ' is-solo' : '' ?>">
        <?php if (!empty($o['image'])): ?><figure class="au-s-accordion__media"><img src="<?= e(section_claim($o['image'])) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" width="800" height="1000"></figure><?php endif; ?>
        <div class="au-s-accordion__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <div class="au-s-accordion__list">
            <?php foreach ($o['items'] as $index => $item): ?>
              <details<?= $index === 0 ? ' open' : '' ?>><summary><?= e($item[0]) ?><span aria-hidden="true">+</span></summary><p><?= e($item[1]) ?></p></details>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/* Tabbed guide. items: [label, heading, body, [list items]]. */
function section_tabs(array $o): void
{
    $id = 'tabs-' . substr(md5((string) ($o['title'] ?? '') . count($o['items'])), 0, 6);
    ?>
    <section class="au-s-tabs<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div></div>
        <div class="au-s-tabs__shell" data-tabs>
          <div class="au-s-tabs__nav" role="tablist" aria-label="<?= e($o['title'] ?? 'Guide') ?>">
            <?php foreach ($o['items'] as $index => $item): ?>
              <button type="button" role="tab" id="<?= $id ?>-t<?= $index ?>" aria-controls="<?= $id ?>-p<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>" class="<?= $index === 0 ? 'is-active' : '' ?>"><?= e($item[0]) ?></button>
            <?php endforeach; ?>
          </div>
          <?php foreach ($o['items'] as $index => $item): ?>
            <div role="tabpanel" id="<?= $id ?>-p<?= $index ?>" aria-labelledby="<?= $id ?>-t<?= $index ?>" class="au-s-tabs__panel<?= $index === 0 ? ' is-active' : '' ?>" <?= $index === 0 ? '' : 'hidden' ?>>
              <div class="au-s-tabs__copy"><h3><?= $item[1] ?></h3><p><?= e($item[2]) ?></p></div>
              <?php if (!empty($item[3])): ?><ul><?php foreach ($item[3] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* A client's letter: bordered card, oversized mark, portrait signature. */
function section_quote(array $o): void
{
    $image = (string) ($o['image'] ?? '');
    ?>
    <section class="au-s-quote<?= section_tone($o, 'paper') ?>">
      <div class="au-container">
        <figure class="au-s-quote__card" data-reveal>
          <div class="au-s-quote__letterhead">
            <span>A client’s note</span>
            <span><?= e($o['since'] ?? '') ?></span>
          </div>
          <span class="au-s-quote__mark" aria-hidden="true">“</span>
          <blockquote>
            <p><?= e($o['quote']) ?></p>
            <footer>
              <?php if ($image): ?><span class="au-s-quote__avatar"><img src="<?= e(section_claim($image)) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" width="700" height="875"></span><?php endif; ?>
              <span class="au-s-quote__who"><strong><?= e($o['name']) ?></strong><span><?= e($o['role'] ?? '') ?></span></span>
            </footer>
          </blockquote>
        </figure>
      </div>
    </section>
    <?php
}

/* Full-bleed editorial photograph with hotspots. */
function section_lookbook(array $o): void
{
    ?>
    <section class="au-s-lookbook">
      <img src="<?= e(section_claim($o['image'] ?? '')) ?>" alt="<?= e($o['alt'] ?? '') ?>" loading="lazy" width="1920" height="1080">
      <div class="au-s-lookbook__shade" aria-hidden="true"></div>
      <div class="au-container au-s-lookbook__body">
        <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
        <h2><?= $o['title'] ?? '' ?></h2>
        <p><?= e($o['body'] ?? '') ?></p>
        <?php if (!empty($o['link'])): ?><a class="au-button au-button--ghost-light" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?></a><?php endif; ?>
      </div>
      <?php if (!empty($o['hotspots'])): ?>
        <div class="au-s-lookbook__hotspots">
          <?php foreach ($o['hotspots'] as $spot): ?>
            <a class="au-s-hotspot" style="--x:<?= e($spot[0]) ?>%;--y:<?= e($spot[1]) ?>%" href="<?= e($spot[3] ?? '#') ?>"><span><?= e($spot[2]) ?></span></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
    <?php
}

/* House standards ledger. items: [title, copy]. */
function section_standard_slider(array $o): void
{
    $items = $o['items'] ?? [];
    $label = $o['label'] ?? 'The house standard';
    ?>
    <section class="au-s-standards" aria-label="<?= e($label) ?>">
      <div class="au-container au-s-standards__grid">
        <header class="au-s-standards__head" data-reveal>
          <span class="au-eyebrow"><?= e($label) ?></span>
          <h2>Five promises,<br><em>kept at the bench.</em></h2>
          <p>Nothing leaves the atelier without paperwork, a signature and a second inspection.</p>
        </header>
        <ol class="au-s-standards__list">
          <?php foreach ($items as $index => [$title, $copy]): ?>
            <li class="au-s-standards__item" data-reveal style="--nx-delay:<?= number_format($index * 0.08, 2, '.', '') ?>s">
              <span class="au-s-standards__num"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <div class="au-s-standards__body">
                <h3><?= e($title) ?></h3>
                <p><?= e($copy) ?></p>
              </div>
              <span class="au-s-standards__mark" aria-hidden="true">↗</span>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

/* Horizontal milestone timeline. items: [year, title, copy]. */
function section_timeline(array $o): void
{
    ?>
    <section class="au-s-timeline<?= section_tone($o, 'paper') ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?></div>
        <ol class="au-s-timeline__track">
          <?php foreach ($o['items'] as $item): ?>
            <li><span class="au-s-timeline__year"><?= e($item[0]) ?></span><strong><?= e($item[1]) ?></strong><p><?= e($item[2]) ?></p></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

/* Specification table. */
function section_table(array $o): void
{
    ?>
    <section class="au-s-table<?= section_tone($o) ?>">
      <div class="au-container au-s-table__grid">
        <div class="au-s-table__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
        <div class="au-table-wrap au-s-table__wrap">
          <table>
            <thead><tr><?php foreach ($o['head'] as $cell): ?><th scope="col"><?= e($cell) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
              <?php foreach ($o['rows'] as $row): ?><tr><?php foreach ($row as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php if (!empty($o['note'])): ?><div class="au-container"><p class="au-s-table__note"><?= e($o['note']) ?></p></div><?php endif; ?>
    </section>
    <?php
}

/* Sliding vitrine of categories. items: [image, alt, label]. */
function section_gallery(array $o): void
{
    ?>
    <section class="au-s-vitrine<?= section_tone($o) ?>" data-vitrine aria-roledescription="carousel" aria-label="<?= e($o['title'] ?? 'Category slider') ?>">
      <div class="au-container">
        <div class="au-s-vitrine__head">
          <div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div>
          <div class="au-s-vitrine__meta">
            <?php if (!empty($o['note'])): ?><p class="au-s-vitrine__note"><?= e($o['note']) ?></p><?php endif; ?>
            <div class="au-s-vitrine__arrows">
              <button type="button" class="au-s-vitrine__arrow" data-vitrine-prev aria-label="Previous categories">←</button>
              <button type="button" class="au-s-vitrine__arrow" data-vitrine-next aria-label="Next categories">→</button>
            </div>
          </div>
        </div>
      </div>
      <div class="au-s-vitrine__viewport">
        <div class="au-s-vitrine__track" data-vitrine-track>
          <?php foreach ($o['items'] as $item): ?>
            <figure class="au-s-vitrine__card" data-vitrine-card>
              <img src="<?= e(section_claim($item[0])) ?>" alt="<?= e($item[1] ?? '') ?>" loading="lazy" width="700" height="875">
              <?php if (!empty($item[2])): ?><figcaption><?= e($item[2]) ?></figcaption><?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="au-container">
        <div class="au-s-vitrine__dots" role="tablist" aria-label="Category slides">
          <?php foreach ($o['items'] as $index => $item): ?>
            <button type="button" role="tab" class="au-s-vitrine__dot<?= $index === 0 ? ' is-active' : '' ?>" data-vitrine-to="<?= $index ?>" aria-label="Show <?= e($item[2] ?? ('category ' . ($index + 1))) ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Numbered process steps. */
function section_steps(array $o): void
{
    ?>
    <section class="au-s-steps<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?></div>
        <ol class="au-s-steps__grid">
          <?php foreach ($o['items'] as $item): ?>
            <li><span class="au-s-steps__num"><?= e($item[0]) ?></span><strong><?= e($item[1]) ?></strong><p><?= e($item[2]) ?></p></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

/* Newsletter capture, posts to the existing subscribe action. */
function section_newsletter(array $o): void
{
    ?>
    <section class="au-s-news<?= section_tone($o, 'dark') ?>">
      <div class="au-container au-s-news__grid">
        <div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? 'News from the atelier') ?></span><h2><?= $o['title'] ?? '' ?></h2><p><?= e($o['body'] ?? '') ?></p></div>
        <form method="post" action="<?= e(page_url('home')) ?>" class="au-s-news__form">
          <?= csrf_field() ?><input type="hidden" name="action" value="subscribe"><input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? page_url('home')) ?>">
          <label class="au-sr-only" for="<?= e($o['id'] ?? 'news-email') ?>">Email address</label>
          <input id="<?= e($o['id'] ?? 'news-email') ?>" name="email" type="email" placeholder="Your email address" required>
          <button class="au-button" type="submit"><?= e($o['cta'] ?? 'Join the list') ?></button>
          <small><?= e($o['note'] ?? 'One letter a month. Unsubscribe any time.') ?></small>
        </form>
      </div>
    </section>
    <?php
}

/* Boutique list. items: [number, city, address, hours]. */
function section_storelist(array $o): void
{
    ?>
    <section class="au-s-store<?= section_tone($o, 'paper') ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?></div>
        <div class="au-s-store__grid">
          <?php foreach ($o['items'] as $item): ?>
            <article><span><?= e($item[0]) ?></span><strong><?= e($item[1]) ?></strong><p><?= e($item[2]) ?></p><small><?= e($item[3]) ?></small></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}
