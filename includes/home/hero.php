<?php
declare(strict_types=1);

$stage_slides = [
    [
        'image' => 'banners/diamond-hero-bridal.jpg',
        'alt' => 'Bride wearing a platinum necklace and earrings set with white diamonds',
        'eyebrow' => 'The diamond edit',
        'title' => 'Light,<br>made for <em>the moment.</em>',
        'body' => 'Colourless diamonds set in platinum, finished by a single hand in Bengaluru.',
        'primary' => ['Shop bridal', page_url('shop', ['cat' => 'bridal'])],
        'secondary' => ['Book a viewing', page_url('shop')],
    ],
    [
        'image' => 'banners/diamond-hero-solitaire.jpg',
        'alt' => 'A platinum solitaire ring with a round white diamond on black glass',
        'eyebrow' => 'The solitaire room',
        'title' => 'One stone,<br><em>set precisely.</em>',
        'body' => 'Certified white diamonds in six-prong platinum settings, sized at the bench.',
        'primary' => ['Shop rings', page_url('shop', ['cat' => 'rings'])],
        'secondary' => ['Explore collections', page_url('categories')],
    ],
    [
        'image' => 'banners/diamond-hero-third.jpg',
        'alt' => 'A model wearing a fine platinum diamond necklace and stud earrings in daylight',
        'eyebrow' => 'New arrivals',
        'title' => 'A little light,<br><em>close to you.</em>',
        'body' => 'Fine diamond necklaces and studs set in platinum, finished by hand.',
        'primary' => ['Shop necklaces', page_url('shop', ['cat' => 'necklaces'])],
        'secondary' => ['Shop new in', page_url('shop')],
    ],
];
$stage_total = count($stage_slides);
?>
<section class="au-stage" data-slider aria-label="Featured edits">
  <span class="au-stage__drift" aria-hidden="true"></span>
  <div class="au-stage__track">
    <?php foreach ($stage_slides as $index => $slide): ?>
      <article class="au-stage__slide<?= $index === 0 ? ' is-active' : '' ?>" data-slide>
        <img class="au-stage__image" src="<?= e(section_claim($slide['image'])) ?>" alt="<?= e($slide['alt']) ?>" width="1792" height="1024" <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
        <span class="au-stage__veil" aria-hidden="true"></span>
        <div class="au-stage__copy">
          <div class="au-stage__inner">
            <span class="au-stage__eyebrow"><?= e($slide['eyebrow']) ?></span>
            <h1 class="au-stage__title"><?= $slide['title'] ?></h1>
            <p class="au-stage__body"><?= e($slide['body']) ?></p>
            <div class="au-stage__actions">
              <a class="au-button" href="<?= e($slide['primary'][1]) ?>"><?= e($slide['primary'][0]) ?></a>
              <a class="au-text-link au-text-link--light" href="<?= e($slide['secondary'][1]) ?>"><?= e($slide['secondary'][0]) ?> ↗</a>
            </div>
          </div>
        </div>
        <span class="au-stage__count" aria-hidden="true"><b><?= sprintf('%02d', $index + 1) ?></b><i>/</i><?= sprintf('%02d', $stage_total) ?></span>
      </article>
    <?php endforeach; ?>
  </div>
  <div class="au-stage__dots" role="tablist" aria-label="Featured edits">
    <?php foreach ($stage_slides as $index => $slide): ?>
      <button type="button" role="tab" class="au-stage__dot<?= $index === 0 ? ' is-active' : '' ?>" data-slide-to="<?= $index ?>" aria-label="Show <?= e($slide['eyebrow']) ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"></button>
    <?php endforeach; ?>
  </div>
</section>
