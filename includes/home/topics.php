<?php
declare(strict_types=1);

$topic_rows = [
    [
        'slug' => 'new',
        'eyebrow' => 'Just arrived',
        'title' => 'New <em>this week.</em>',
        'note' => 'Four pieces added to the ledger in the last seven days, photographed on the bench before dispatch.',
        'link' => ['View all jewellery', page_url('shop')],
        'skus' => ['p-solitaire', 'p-tennis', 'p-chandelier', 'p-eternity'],
    ],
    [
        'slug' => 'evening',
        'eyebrow' => 'The evening edit',
        'title' => 'Stones for <em>low light.</em>',
        'note' => 'White diamonds cut to hold a candle, a lamp or the last of the sun.',
        'link' => ['Shop the Nuit collection', page_url('shop', ['collection' => 'Nuit'])],
        'skus' => ['p-bangle', 'p-sapphire', 'p-emerald', 'p-cuff'],
    ],
    [
        'slug' => 'bridal',
        'eyebrow' => 'The bridal room',
        'title' => 'One suite, <em>drawn together.</em>',
        'note' => 'A necklace, a torque and two rings balanced for the same neckline.',
        'link' => ['Enter the bridal room', page_url('shop', ['cat' => 'bridal'])],
        'skus' => ['p-bridal-necklace', 'p-torque', 'p-pearl-choker', 'p-deco'],
    ],
    [
        'slug' => 'everyday',
        'eyebrow' => 'Everyday light',
        'title' => 'Pieces for <em>the ordinary day.</em>',
        'note' => 'Quiet platinum and small stones, made to be worn without occasion.',
        'link' => ['Shop everyday pieces', page_url('shop')],
        'skus' => ['p-gold-bangle', 'p-pearl-drops', 'p-pendant', 'p-macro'],
    ],
];

$topic_catalogue = [];
foreach (products([], 80) as $topic_product) {
    $topic_catalogue[$topic_product['sku']] = $topic_product;
}
?>
<?php foreach ($topic_rows as $row): ?>
  <section class="au-topic au-topic--<?= e($row['slug']) ?>" aria-labelledby="au-topic-<?= e($row['slug']) ?>">
    <div class="au-topic__head">
      <div>
        <span class="au-eyebrow"><?= e($row['eyebrow']) ?></span>
        <h2 id="au-topic-<?= e($row['slug']) ?>"><?= $row['title'] ?></h2>
      </div>
      <div class="au-topic__aside">
        <p><?= e($row['note']) ?></p>
        <a class="au-text-link" href="<?= e($row['link'][1]) ?>"><?= e($row['link'][0]) ?> ↗</a>
      </div>
    </div>
    <div class="au-topic__grid au-product-grid">
      <?php foreach ($row['skus'] as $sku): ?>
        <?php if (!isset($topic_catalogue[$sku])) { continue; } $product = $topic_catalogue[$sku]; ?>
        <?php require __DIR__ . '/../product-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>
