<?php
declare(strict_types=1);

$category_shots = [
    ['Necklaces', 'categories/diamond-cat-necklaces.jpg'],
    ['Earrings', 'categories/diamond-cat-earrings.jpg'],
    ['Rings', 'categories/diamond-cat-rings.jpg'],
    ['Bangles', 'categories/diamond-cat-bangles.jpg'],
    ['Bracelets', 'categories/diamond-cat-bracelets.jpg'],
    ['Bridal', 'categories/diamond-cat-bridal.jpg'],
    ['Pendants', 'categories/diamond-cat-pendants.jpg'],
    ['Mangalsutra', 'categories/diamond-cat-mangalsutra.jpg'],
];
$category_counts = array_column(category_list(), 'product_count', 'name');
$video_poster = section_claim('banners/diamond-craft-poster.jpg');
?>
<?php section_standard_slider([
    'label' => 'The Aurea standard',
    'items' => [
        ['BIS hallmarked', 'Every piece is assayed and stamped before it is wrapped.'],
        ['IGI certified diamonds', 'Each stone travels with its own certificate and grading report.'],
        ['Made by hand', 'One setter carries a piece from first sketch to final polish.'],
        ['Insured delivery', 'Free and fully insured across India, in three to five working days.'],
        ['Care for a lifetime', 'Resizing, re-polishing and re-setting, at no charge.'],
    ],
]); ?>

<?php section_gallery([
    'eyebrow' => 'Shop by category',
    'title' => 'Find your <em>piece.</em>',
    'note' => 'Eight disciplines, one bench. Move through the shelves the way you would in the boutique.',
    'items' => array_map(static function (array $item) use ($category_counts): array {
        $count = (int) ($category_counts[$item[0]] ?? 0);
        return [$item[1], $item[0], $item[0] . ' · ' . $count . ' ' . ($count === 1 ? 'piece' : 'pieces')];
    }, $category_shots),
    'tone' => 'paper',
]); ?>

<?php section_collage([
    'main' => ['image' => 'banners/diamond-necklace-and-earrings-model.jpg', 'alt' => 'Diamond necklace and earrings worn by the model'],
    'inset' => ['image' => 'editorial/earring-styling-editorial.jpg', 'alt' => 'Diamond earrings styled with an evening look'],
    'eyebrow' => 'The bridal room',
    'title' => 'One sitting,<br><em>the whole suite.</em>',
    'body' => 'Choose a necklace, then let the atelier balance the earrings, bangles and maang tikka around your neckline and your saree.',
    'suite' => ['Necklace', 'Earrings', 'Bangles', 'Maang tikka'],
    'link' => ['Enter the bridal room', page_url('shop', ['cat' => 'bridal'])],
]); ?>

<?php section_lookbook([
    'image' => 'banners/diamond-lookbook-bridal.jpg',
    'alt' => 'Bride seated in ivory wearing a platinum white-diamond suite',
    'eyebrow' => 'The diamond edit',
    'title' => 'Layered light,<br><em>worn at the throat.</em>',
    'body' => 'Six looks from the winter bridal sitting, photographed at the atelier before each piece was numbered.',
    'link' => ['Shop the edit', page_url('categories')],
    'hotspots' => [
        ['26', '38', 'The Sidra choker', page_url('shop', ['cat' => 'bridal'])],
        ['63', '56', 'Diamond drop earrings', page_url('shop', ['cat' => 'earrings'])],
        ['44', '72', 'White diamond bangles', page_url('shop', ['cat' => 'bangles'])],
    ],
]); ?>

<?php section_stats([
    'variant' => 'cards',
    'tone' => 'paper',
    'eyebrow' => 'The atelier in numbers',
    'title' => 'Eighteen years <em>at the bench.</em>',
    'note' => 'A small workshop on Vittal Mallya Road, and the records that come with it.',
    'items' => [
        [18, '', 'Years at the bench', 'Since our first commission in 2008.'],
        [12400, '+', 'Pieces numbered', 'Every piece filed with its own record.'],
        [96, '%', 'Clients return', 'Most come back for a second piece.'],
        [3, '', 'Boutiques', 'Bengaluru, Mumbai and Hyderabad.'],
    ],
]); ?>

<?php section_bento([
    'eyebrow' => 'Shop by mood',
    'title' => 'Three ways <em>to wear it.</em>',
    'link' => ['All collections', page_url('categories')],
    'items' => [
        ['kind' => 'image', 'size' => 'wide', 'tall' => true, 'image' => 'banners/diamond-collar-necklace-dark-display.jpg', 'alt' => 'White diamond collar necklace on a dark display bust', 'eyebrow' => 'Evening', 'title' => 'Aurore, set in platinum', 'url' => page_url('categories')],
        ['kind' => 'image', 'size' => 'std', 'image' => 'catalog/diamond-chandelier-earrings-flatlay.jpg', 'alt' => 'Diamond chandelier earrings laid flat on ivory silk', 'eyebrow' => 'Daylight', 'title' => 'Ira, quiet light', 'url' => page_url('categories')],
        ['kind' => 'image', 'size' => 'std', 'image' => 'catalog/diamond-ring-rose-display.jpg', 'alt' => 'Diamond ring resting on a rose-gold display tray', 'eyebrow' => 'Everyday', 'title' => 'Sona, worn often', 'url' => page_url('categories')],
        ['kind' => 'image', 'size' => 'std', 'image' => 'catalog/emerald-diamond-necklace-display-clean.jpg', 'alt' => 'Emerald and diamond necklace with matching drop earrings on a grey velvet bust', 'eyebrow' => 'Occasion', 'title' => 'Vana, a deeper green', 'url' => page_url('categories')],
        ['kind' => 'link', 'size' => 'std', 'icon' => 'bench', 'title' => 'Begin a commission', 'body' => 'Bring a stone or an idea; the bench will draw the rest.', 'url' => page_url('shop')],
    ],
]); ?>

<section class="au-film-section">
  <div class="au-container">
    <div class="au-film-frame" data-reveal>
      <div class="au-film-chrome">
        <span class="au-film-chrome__rec"><i aria-hidden="true"></i>Atelier film — No. 04</span>
        <span>Bengaluru · 02:14</span>
      </div>
      <figure class="au-film-media">
        <video src="assets/video/joy-necklace.mp4" poster="<?= e($video_poster) ?>" autoplay muted loop playsinline preload="metadata"></video>
        <button class="au-film-toggle" type="button" data-video-toggle aria-pressed="false">Pause film</button>
      </figure>
    </div>
    <div class="au-film-below">
      <div class="au-film-copy" data-reveal>
        <span class="au-eyebrow">The necklace, filmed</span>
        <h2>Every facet,<br><em>examined by hand.</em></h2>
      </div>
      <div class="au-film-notes" data-reveal style="--nx-delay:.1s">
        <p>A close study of the Aria necklace — 18.4 carats of certified diamonds set in white gold, filmed under atelier light before it entered the ledger.</p>
        <p>Four setters work this piece over eleven days: the halo first, then the gallery, then the clasp, and finally a polish that never touches a machine. The film runs unedited.</p>
        <div class="au-button-row"><a class="au-button" href="<?= e(page_url('shop')) ?>">Begin a commission</a><a class="au-text-link au-text-link--light" href="<?= e(page_url('shop')) ?>">Our story ↗</a></div>
      </div>
      <ol class="au-film-meta" data-reveal style="--nx-delay:.15s">
        <li><strong>04</strong><span>setters at the bench</span></li>
        <li><strong>18.4 ct</strong><span>certified white diamonds</span></li>
        <li><strong>11 days</strong><span>from setting to polish</span></li>
      </ol>
    </div>
  </div>
</section>

<?php section_storelist([
    'eyebrow' => 'Visit the house',
    'title' => 'Three <em>boutiques.</em>',
    'link' => ['Plan a visit', page_url('shop')],
    'items' => [
        ['01', 'Bengaluru', '12 Vittal Mallya Road, Ashok Nagar 560001', 'Tuesday to Sunday, 11 am to 7 pm'],
        ['02', 'Mumbai', 'Ground floor, Linking Road, Bandra West 400050', 'Monday to Sunday, 10:30 am to 8 pm'],
        ['03', 'Hyderabad', 'Road no. 12, Banjara Hills 500034', 'Monday to Sunday, 11 am to 8 pm'],
    ],
]); ?>
