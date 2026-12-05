<?php
declare(strict_types=1);

/**
 * Page banners — the one place to edit the copy, links and image for every
 * page banner. The height of every banner is set once in assets/css/style.css
 * with --banner-height.
 *
 * "image" accepts any file name inside assets/images/products, banners,
 * categories or logo — for example 'banners/diamond-hero-solitaire.jpg'.
 * Pages pass only their live values (counts, product name, price) through
 * page_banner(); everything else comes from this table.
 */
function banner_definitions(): array
{
    return [
        'shop' => [
            'variant' => 'compact',
            'eyebrow' => 'The Aurea boutique',
            'title' => 'All jewellery, <em>chosen for you.</em>',
            'body' => 'Composed in Bengaluru, set by a single hand, and hallmarked for a lifetime.',
            'links' => [['View categories', page_url('categories')]],
            'image' => 'banners/diamond-hero-solitaire.jpg',
            'alt' => 'A platinum solitaire ring with a white diamond on black glass',
        ],
        'categories' => [
            'variant' => 'split',
            'eyebrow' => 'The index',
            'title' => 'Find your <em>form.</em>',
            'body' => 'Eight ways into the atelier. Every creation is made to order and finished by hand.',
            'links' => [['Browse all jewellery', page_url('shop')], ['Track an order', page_url('tracking'), true]],
            'image' => 'banners/diamond-bridal-necklace-dark-display.jpg',
            'alt' => 'A white diamond necklace and earrings displayed on black',
        ],
        'product' => [
            'variant' => 'center',
            'image' => 'categories/diamond-cat-bridal.jpg',
            'alt' => 'A platinum bridal set with white diamonds on an ivory bust',
        ],
        'wishlist' => [
            'variant' => 'compact',
            'eyebrow' => 'Kept close',
            'title' => 'Your <em>wishlist.</em>',
            'body' => 'A place for pieces you would like to return to.',
            'links' => [['Continue browsing', page_url('shop')]],
            'image' => 'categories/diamond-tennis-bracelet-model.jpg',
            'alt' => 'A white diamond tennis bracelet on the wrist',
        ],
        'cart' => [
            'variant' => 'compact',
            'eyebrow' => 'Your atelier box',
            'title' => 'Your <em>bag.</em>',
            'body' => 'Every order is wrapped by hand and sent fully insured.',
            'links' => [['Continue browsing', page_url('shop')]],
            'image' => 'banners/diamond-necklace-black-display.jpg',
            'alt' => 'A platinum necklace set with white diamonds on black silk',
        ],
        'checkout' => [
            'variant' => 'compact',
            'eyebrow' => 'A few final details',
            'title' => 'Make it <em>yours.</em>',
            'body' => 'Complimentary insured delivery across India, usually within three to five working days.',
            'image' => 'banners/diamond-craft-poster.jpg',
            'alt' => 'A jeweller setting a white diamond into platinum at the bench',
        ],
        'contact' => [
            'variant' => 'compact',
            'eyebrow' => 'Write to the house',
            'title' => 'A person, <em>not a queue.</em>',
            'body' => 'Tell us about the piece, the date or the question. A member of the atelier replies the same working day.',
            'links' => [['Track an order', page_url('tracking')]],
            'image' => 'banners/diamond-craft-poster.jpg',
            'alt' => 'A jeweller setting a white diamond into platinum at the bench',
        ],
        'tracking' => [
            'variant' => 'center',
            'eyebrow' => 'The client ledger',
            'title' => 'Track your <em>order.</em>',
            'body' => 'Enter the order number from your confirmation email, and the email address used at checkout.',
            'image' => 'banners/diamond-necklace-model-portrait.jpg',
            'alt' => 'A model wearing a diamond necklace in portrait light',
        ],
        'order' => [
            'variant' => 'compact',
            'eyebrow' => 'Recorded in the ledger',
            'title' => 'Order <em>confirmed.</em>',
            'body' => 'The numbered record is issued. The atelier now checks the piece before it is wrapped.',
            'image' => 'banners/diamond-craft-poster.jpg',
            'alt' => 'A jeweller setting a white diamond into platinum at the bench',
        ],
        'returns' => [
            'variant' => 'compact',
            'eyebrow' => 'Care after the box',
            'title' => 'Returns, <em>without friction.</em>',
            'body' => 'Fifteen days to change your mind, with insured pickup arranged by the atelier.',
            'links' => [['Track an order', page_url('tracking'), true]],
            'image' => 'categories/diamond-tennis-bracelet-model.jpg',
            'alt' => 'A white diamond tennis bracelet worn on the wrist',
        ],
        'account' => [
            'variant' => 'split',
            'eyebrow' => 'The client ledger',
            'title' => 'Hello, <em>there.</em>',
            'body' => 'Your details, your orders and the care history of every piece, held in one place.',
            'image' => 'products/bridal-diamond-necklace-portrait.jpg',
            'alt' => 'A model wearing a white diamond necklace and earrings',
            'links' => [['Track orders', page_url('tracking'), true]],
        ],
    ];
}

function page_banner(string $page, array $overrides = []): void
{
    $banner = array_replace(banner_definitions()[$page] ?? [], $overrides);
    $banner['priority'] = $banner['priority'] ?? true;
    section_banner($banner);
}
