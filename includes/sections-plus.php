<?php
declare(strict_types=1);

/* Text-led section kit used to extend every page.
   These blocks deliberately carry no photography, so a page can grow without
   repeating an image that its earlier sections already claimed. */

function section_compare(array $o): void
{
    ?>
    <section class="au-s-compare<?= section_tone($o, 'paper') ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?></div>
        <div class="au-s-compare__table" role="table" aria-label="<?= e($o['title'] ?? 'Comparison') ?>">
          <div class="au-s-compare__row au-s-compare__row--head" role="row">
            <span role="columnheader"><?= e($o['head'][0] ?? 'Consideration') ?></span>
            <span role="columnheader"><?= e($o['head'][1] ?? 'Elsewhere') ?></span>
            <span role="columnheader"><?= e($o['head'][2] ?? 'Aurea') ?></span>
          </div>
          <?php foreach ($o['rows'] as $row): ?>
            <div class="au-s-compare__row" role="row">
              <span class="au-s-compare__label" role="cell"><?= e($row[0]) ?></span>
              <span class="au-s-compare__other" role="cell"><?= e($row[1]) ?></span>
              <span class="au-s-compare__ours" role="cell"><i aria-hidden="true">✓</i><?= e($row[2]) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!empty($o['note'])): ?><p class="au-s-compare__note"><?= e($o['note']) ?></p><?php endif; ?>
      </div>
    </section>
    <?php
}

/* Three ways to begin. items: [label, title, meta, [features], [link label, url]]. */
function section_tiers(array $o): void
{
    ?>
    <section class="au-s-tiers<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?></div>
        <div class="au-s-tiers__grid">
          <?php foreach ($o['items'] as $index => $item): ?>
            <article class="au-s-tier<?= $index === 1 ? ' au-s-tier--focus' : '' ?>">
              <span class="au-eyebrow"><?= e($item[0]) ?></span>
              <h3><?= e($item[1]) ?></h3>
              <p class="au-s-tier__meta"><?= e($item[2]) ?></p>
              <ul><?php foreach ($item[3] as $feature): ?><li><?= e($feature) ?></li><?php endforeach; ?></ul>
              <?php if (!empty($item[4])): ?><a class="au-text-link" href="<?= e($item[4][1]) ?>"><?= e($item[4][0]) ?> ↗</a><?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Circular gauges. items: [value 0-100, label, note]. */
function section_rings(array $o): void
{
    ?>
    <section class="au-s-rings<?= section_tone($o, 'paper') ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?></div>
        <div class="au-s-rings__grid">
          <?php foreach ($o['items'] as $item): ?>
            <article class="au-s-ring" style="--v:<?= max(0, min(100, (int) $item[0])) ?>%">
              <div class="au-s-ring__dial" aria-hidden="true"><span><?= (int) $item[0] ?><i>%</i></span></div>
              <strong><?= e($item[1]) ?></strong>
              <p><?= e($item[2] ?? '') ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Numbered index. items: [title, note, url]. */
function section_index(array $o): void
{
    ?>
    <section class="au-s-index<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?></div>
        <ol class="au-s-index__list">
          <?php foreach ($o['items'] as $index => $item): ?>
            <li>
              <span class="au-s-index__num"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <?php if (!empty($item[2])): ?><a href="<?= e($item[2]) ?>"><?= e($item[0]) ?><span><?= e($item[1]) ?></span></a><?php else: ?><div><strong><?= e($item[0]) ?></strong><span><?= e($item[1]) ?></span></div><?php endif; ?>
              <i aria-hidden="true">↗</i>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

/* Two contrasting panels. left/right: [eyebrow, title, [items]]. */
function section_duo(array $o): void
{
    ?>
    <section class="au-s-duo">
      <div class="au-container au-s-duo__grid">
        <?php foreach (['left', 'right'] as $side): ?>
          <article class="au-s-duo__panel au-s-duo__panel--<?= $side ?>">
            <span class="au-eyebrow"><?= e($o[$side][0] ?? '') ?></span>
            <h2><?= $o[$side][1] ?? '' ?></h2>
            <ul><?php foreach (($o[$side][2] ?? []) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
            <?php if (!empty($o[$side][3])): ?><a class="au-text-link" href="<?= e($o[$side][3][1]) ?>"><?= e($o[$side][3][0]) ?> ↗</a><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}

/* Centred statement with supporting notes. items: [label, note]. */
function section_statement(array $o): void
{
    ?>
    <section class="au-s-statement<?= section_tone($o, 'paper') ?>">
      <div class="au-container">
        <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
        <h2><?= $o['title'] ?? '' ?></h2>
        <?php if (!empty($o['body'])): ?><p class="au-s-statement__body"><?= e($o['body']) ?></p><?php endif; ?>
        <?php if (!empty($o['items'])): ?>
          <div class="au-s-statement__notes">
            <?php foreach ($o['items'] as $item): ?><div><span><?= e($item[0]) ?></span><p><?= e($item[1]) ?></p></div><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
    <?php
}

/* Size and fit guide. */
function section_sizes(array $o): void
{
    ?>
    <section class="au-s-sizes<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-sizes__head">
          <div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div>
          <?php if (!empty($o['body'])): ?><p><?= e($o['body']) ?></p><?php endif; ?>
        </div>
        <?php if (!empty($o['units'])): ?>
          <div class="au-s-sizes__units" aria-hidden="true"><?php foreach ($o['units'] as $unit): ?><span><?= e($unit) ?></span><?php endforeach; ?></div>
        <?php endif; ?>
        <div class="au-table-wrap au-s-sizes__wrap">
          <table>
            <thead><tr><?php foreach ($o['head'] as $cell): ?><th scope="col"><?= e($cell) ?></th><?php endforeach; ?></tr></thead>
            <tbody><?php foreach ($o['rows'] as $row): ?><tr><?php foreach ($row as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
          </table>
        </div>
        <div class="au-s-sizes__foot">
          <?php if (!empty($o['note'])): ?><p><?= e($o['note']) ?></p><?php endif; ?>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Four standards in a bordered ledger strip. items: [label, note]. */
function section_marks(array $o): void
{
    ?>
    <section class="au-s-marks<?= section_tone($o, 'dark') ?>">
      <div class="au-container">
        <?php if (!empty($o['eyebrow'])): ?><span class="au-eyebrow au-s-marks__eyebrow"><?= e($o['eyebrow']) ?></span><?php endif; ?>
        <div class="au-s-marks__grid">
          <?php foreach ($o['items'] as $index => $item): ?>
            <article><span class="au-s-marks__index"><?= chr(65 + $index) ?></span><strong><?= e($item[0]) ?></strong><p><?= e($item[1]) ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Sticky heading with vertical process rows. items: [title, note]. */
function section_process(array $o): void
{
    ?>
    <section class="au-s-process<?= section_tone($o, 'paper') ?>">
      <div class="au-container au-s-process__grid">
        <div class="au-s-process__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p><?= e($o['body'] ?? '') ?></p>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
        <ol class="au-s-process__list">
          <?php foreach ($o['items'] as $index => $item): ?>
            <li><span class="au-s-process__num"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><strong><?= e($item[0]) ?></strong><p><?= e($item[1]) ?></p></div></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
}

/* Rotating client notes. items: [quote, name, role]. */
function section_quotes(array $o): void
{
    $id = 'quotes-' . substr(md5((string) ($o['title'] ?? '') . count($o['items'])), 0, 6);
    ?>
    <section class="au-s-quotes<?= section_tone($o, 'paper') ?>" id="<?= e($id) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div></div>
        <div class="au-s-quotes__shell" data-quotes>
          <div class="au-s-quotes__slides">
            <?php foreach ($o['items'] as $index => $item): ?>
              <blockquote class="au-s-quotes__slide<?= $index === 0 ? ' is-active' : '' ?>" data-quote>
                <p>“<?= e($item[0]) ?>”</p>
                <footer><strong><?= e($item[1]) ?></strong><span><?= e($item[2] ?? '') ?></span></footer>
              </blockquote>
            <?php endforeach; ?>
          </div>
          <div class="au-s-quotes__controls">
            <div class="au-s-quotes__dots" role="tablist" aria-label="Client notes">
              <?php foreach ($o['items'] as $index => $item): ?>
                <button type="button" role="tab" data-quote-to="<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>" class="<?= $index === 0 ? 'is-active' : '' ?>" aria-label="Client note <?= $index + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
            <div class="au-s-quotes__arrows">
              <button type="button" data-quote-prev aria-label="Previous note">←</button>
              <button type="button" data-quote-next aria-label="Next note">→</button>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/* Care ledger. items: [icon, title, note]. */
function section_care(array $o): void
{
    ?>
    <section class="au-s-care<?= section_tone($o) ?>">
      <div class="au-container">
        <div class="au-s-head"><div><span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span><h2><?= $o['title'] ?? '' ?></h2></div><?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?></div>
        <div class="au-s-care__grid">
          <?php foreach ($o['items'] as $item): ?>
            <article><?= section_icon($item[0]) ?><div><strong><?= e($item[1]) ?></strong><p><?= e($item[2]) ?></p></div></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/* Split FAQ with a sticky introduction. items: [question, answer]. */
function section_faqsplit(array $o): void
{
    ?>
    <section class="au-s-faqsplit<?= section_tone($o, 'paper') ?>">
      <div class="au-container au-s-faqsplit__grid">
        <div class="au-s-faqsplit__copy">
          <span class="au-eyebrow"><?= e($o['eyebrow'] ?? '') ?></span>
          <h2><?= $o['title'] ?? '' ?></h2>
          <p><?= e($o['body'] ?? '') ?></p>
          <?php if (!empty($o['link'])): ?><a class="au-text-link" href="<?= e($o['link'][1]) ?>"><?= e($o['link'][0]) ?> ↗</a><?php endif; ?>
        </div>
        <div class="au-s-faqsplit__list">
          <?php foreach ($o['items'] as $index => $item): ?>
            <details<?= $index === 0 ? ' open' : '' ?>><summary><?= e($item[0]) ?><span aria-hidden="true">+</span></summary><p><?= e($item[1]) ?></p></details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}
