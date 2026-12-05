<?php
declare(strict_types=1);

/* Nine additional, text-led sections per page. Each page draws a different
   nine-block plan, so no two pages open the same way and no design repeats
   within a page. Content is authored per page; the blocks carry no images. */

function page_extra_plan(string $page): array
{
    $plans = [
        'home' => ['compare', 'process', 'care'],
        'shop' => ['compare', 'tiers', 'index', 'statement', 'sizes', 'process', 'quotes', 'care', 'faqsplit'],
        'categories' => ['tiers', 'rings', 'index', 'duo', 'statement', 'sizes', 'marks', 'process', 'care'],
        'collections' => ['compare', 'rings', 'index', 'duo', 'statement', 'marks', 'quotes', 'care', 'faqsplit'],
        'collection' => ['tiers', 'index', 'duo', 'statement', 'sizes', 'marks', 'process', 'quotes', 'care'],
        'product' => ['compare', 'tiers', 'rings', 'statement', 'sizes', 'marks', 'process', 'quotes', 'care'],
        'wishlist' => ['compare', 'tiers', 'rings', 'duo', 'statement', 'marks', 'quotes', 'care', 'faqsplit'],
        'cart' => ['tiers', 'index', 'duo', 'statement', 'sizes', 'process', 'quotes', 'care', 'faqsplit'],
        'checkout' => ['compare', 'tiers', 'rings', 'index', 'statement', 'marks', 'process', 'care', 'faqsplit'],
        'journal' => ['compare', 'rings', 'index', 'duo', 'statement', 'marks', 'process', 'quotes', 'care'],
        'about' => ['rings', 'index', 'duo', 'statement', 'marks', 'process', 'quotes', 'care', 'faqsplit'],
        'services' => ['compare', 'rings', 'index', 'statement', 'marks', 'process', 'quotes', 'care', 'faqsplit'],
        'gifting' => ['tiers', 'rings', 'index', 'duo', 'statement', 'sizes', 'process', 'quotes', 'care'],
        'bespoke' => ['tiers', 'rings', 'index', 'duo', 'statement', 'marks', 'process', 'quotes', 'care'],
        'visit' => ['compare', 'tiers', 'rings', 'index', 'statement', 'marks', 'quotes', 'care', 'faqsplit'],
        'contact' => ['compare', 'tiers', 'rings', 'index', 'statement', 'marks', 'process', 'care', 'faqsplit'],
        'faq' => ['compare', 'tiers', 'rings', 'index', 'duo', 'statement', 'marks', 'process', 'care'],
        'shipping-returns' => ['compare', 'tiers', 'index', 'duo', 'statement', 'process', 'quotes', 'care', 'faqsplit'],
        'privacy-policy' => ['compare', 'tiers', 'index', 'duo', 'statement', 'marks', 'process', 'care', 'faqsplit'],
        'terms' => ['compare', 'rings', 'index', 'duo', 'statement', 'marks', 'process', 'care', 'faqsplit'],
        'login' => ['compare', 'index', 'duo', 'statement', 'marks', 'process', 'quotes', 'care', 'faqsplit'],
        'register' => ['tiers', 'compare', 'index', 'duo', 'statement', 'marks', 'process', 'care', 'faqsplit'],
        'account' => ['tiers', 'rings', 'index', 'duo', 'statement', 'process', 'quotes', 'care', 'faqsplit'],
        'orders' => ['rings', 'index', 'duo', 'statement', 'marks', 'process', 'quotes', 'care', 'faqsplit'],
        'admin' => ['rings', 'index', 'duo', 'statement', 'tiers', 'process', 'quotes', 'care', 'faqsplit'],
        'offers' => ['tiers', 'compare', 'rings', 'index', 'duo', 'statement', 'process', 'quotes', 'care'],
    ];

    return $plans[$page] ?? [];
}

function render_page_extras(string $page): void
{
    $plan = page_extra_plan($page);
    if (!$plan) {
        return;
    }
    $data = page_extras_data($page);
    foreach ($plan as $name) {
        $callback = 'section_' . $name;
        if (isset($data[$name]) && function_exists($callback)) {
            $callback($data[$name]);
        }
    }
}

function page_extras_data(string $page): array
{
    switch ($page) {
        case 'home':
            return [
                'compare' => [
                    'eyebrow' => 'The difference',
                    'title' => 'A counter, or <em>a bench.</em>',
                    'body' => 'Most jewellery is bought from a case and posted from a warehouse. Aurea keeps the bench, the certificate and the person who finished the piece.',
                    'head' => ['Consideration', 'A usual counter', 'At Aurea'],
                    'rows' => [
                        ['Where it is finished', 'Assembled from supplied castings', 'Hand-set and polished on one bench'],
                        ['What you receive', 'A box and a bill', 'A box, a certificate and a numbered record'],
                        ['Sizing after purchase', 'Charged as a new repair', 'Adjusted once, without charge'],
                        ['Who answers later', 'A shared inbox', 'The atelier that made the piece'],
                    ],
                    'note' => 'Every claim here is written into the care card that travels with your piece.',
                    'tone' => 'dark',
                ],
                'rings' => [
                    'eyebrow' => 'The house, measured',
                    'title' => 'Numbers we <em>keep openly.</em>',
                    'body' => 'Small figures, reported as they are. They describe a workshop, not a campaign.',
                    'items' => [
                        [96, 'Clients return', 'For a second piece, a resize or a polish.'],
                        [84, 'Suites completed', 'Bridal sets drawn and finished in one sitting.'],
                        [72, 'Made to order', 'Pieces cut for a client rather than stocked.'],
                        [100, 'Pieces recorded', 'Each numbered in the atelier ledger before dispatch.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'A first visit',
                    'title' => 'Where to <em>begin.</em>',
                    'link' => ['Plan a visit', page_url('shop')],
                    'items' => [
                        ['Read the chapters', 'Six collections, each drawn around a way of wearing diamonds.', page_url('categories')],
                        ['See the bridal room', 'Suites balanced around a neckline and a saree.', page_url('shop', ['cat' => 'bridal'])],
                        ['Bring a stone', 'The bench will draw a setting around what you already own.', page_url('shop')],
                        ['Book an hour', 'A private viewing at Bengaluru, Mumbai or Hyderabad.', page_url('shop')],
                        ['Read the journal', 'Stone notes and workshop records, written slowly.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['For the day', 'Light that is worn, not stored', ['Pavé bangles and fine chains', 'Pieces sized to your hand', 'A lifetime of polishing'], ['Shop everyday pieces', page_url('shop', ['cat' => 'bangles'])]],
                    'right' => ['For the archive', 'Pieces that mark an occasion', ['Bridal suites in polki and diamond', 'Certified stones, numbered records', 'Private viewings by appointment'], ['Enter the bridal room', page_url('shop', ['cat' => 'bridal'])]],
                ],
                'statement' => [
                    'eyebrow' => 'Our position',
                    'title' => 'Light, kept <em>honest.</em>',
                    'body' => 'We make in small numbers, price without theatre, and tell you what a piece is before you ask. The rest is patience.',
                    'items' => [
                        ['On making', 'One bench, four hands, no outsourced setting.'],
                        ['On pricing', 'Metal, stones and labour shown separately on request.'],
                        ['On time', 'Three to five working days for most pieces; longer for commissions.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'What travels with the box',
                    'items' => [
                        ['Hallmark', 'A BIS mark struck into the platinum, not printed on a card.'],
                        ['Certificate', 'IGI papers for every stone above fifteen points.'],
                        ['Ledger entry', 'A number that ties the piece to its maker and its date.'],
                        ['Care card', 'Written instructions for the metal and setting you chose.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'From stone to box',
                    'title' => 'Four hands, <em>one piece.</em>',
                    'body' => 'Nothing is rushed between the drawing and the final polish. The bench works in sequence, and each stage is signed off before the next begins.',
                    'link' => ['Begin a commission', page_url('shop')],
                    'items' => [
                        ['Choose the stone', 'Certified white diamonds, shown loose under daylight.'],
                        ['Draw the setting', 'A pencil drawing and a wax model, adjusted until the proportion sits right.'],
                        ['Set and finish', 'The piece is set, filed and polished by the same hand that drew it.'],
                        ['Number and box', 'Hallmark, certificate and ledger entry, then the atelier box.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'In their words',
                    'title' => 'What clients <em>tell us.</em>',
                    'items' => [
                        ['I came in for a repair and left having commissioned a necklace for my daughter. Nobody rushed me.', 'Lakshmi Iyer', 'Client since 2016, Chennai'],
                        ['They drew the setting twice because the first one sat too high. The second is perfect.', 'Rhea Menon', 'Bespoke client, Bengaluru'],
                        ['The care card is the only reason my mother\'s bangles still look new.', 'Sana Qureshi', 'Client since 2019, Hyderabad'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Care, in four habits',
                    'title' => 'Keep it <em>for longer.</em>',
                    'link' => ['Read care services', page_url('shop')],
                    'items' => [
                        ['leaf', 'Take it off first', 'Perfume, chlorine and hairspray dull a diamond setting faster than daily wear.'],
                        ['box', 'Store it apart', 'Separate pouches stop chains tangling and stones scratching.'],
                        ['loupe', 'Check the settings', 'Once a season, look for movement in a prong. Bring it in if it shifts.'],
                        ['clock', 'Polish twice a year', 'A light polish at the atelier restores the finish without thinning the metal.'],
                    ],
                ],
            ];
        case 'shop':
            return [
                'compare' => [
                    'eyebrow' => 'How we list',
                    'title' => 'Eighteen pieces, <em>shown properly.</em>',
                    'body' => 'A short catalogue is easier to read than a long one. Each listing here carries the metal, the weight and the stone grade before you decide.',
                    'head' => ['Detail', 'A large catalogue', 'Aurea'],
                    'rows' => [
                        ['Catalogue size', 'Hundreds of look-alike styles', 'Eighteen pieces, each drawn once'],
                        ['What is listed', 'A price and a photograph', 'Metal, weight, stone grade and size'],
                        ['Sizing', 'A single stock size', 'Adjusted to your hand before dispatch'],
                        ['Advice', 'A chat window', 'A gemmologist, by appointment'],
                    ],
                    'note' => 'The boutique holds a wider selection than the site; ask for the tray.',
                ],
                'tiers' => [
                    'eyebrow' => 'Ways to shop',
                    'title' => 'Three ways <em>to begin.</em>',
                    'body' => 'Buy from the shelf, reserve an hour with the bridal room, or start from a stone you already own.',
                    'items' => [
                        ['Ready to wear', 'Shop the catalogue', 'Dispatched in 3–5 working days', ['Eighteen numbered pieces', 'Sized before dispatch', 'Complimentary insured delivery'], ['Browse the catalogue', page_url('shop')]],
                        ['The bridal room', 'Book the suite', 'One sitting, the whole set', ['Necklace, earrings and bangles balanced together', 'Polki and certified diamond options', 'Tea, unhurried'], ['Book a viewing', page_url('shop')]],
                        ['From a stone', 'Begin a commission', 'Drawn, waxed and set by hand', ['Bring an heirloom or choose loose', 'A drawing before any metal is cut', 'Six to eight weeks at the bench'], ['Start a commission', page_url('shop')]],
                    ],
                ],
                'index' => [
                    'eyebrow' => 'Reading a listing',
                    'title' => 'What each line <em>tells you.</em>',
                    'link' => ['Size guide', page_url('shop')],
                    'items' => [
                        ['Metal and weight', 'Karat and grams, stated plainly, before the price.', page_url('shop')],
                        ['Stone grade', 'Cut, clarity and carat, with the certificate number where relevant.', page_url('shop')],
                        ['Size and fit', 'Ring, bangle and chain measurements in the guide below.', page_url('shop')],
                        ['Reserve in boutique', 'Hold a piece for twenty-four hours while you decide.', page_url('shop')],
                        ['Care and returns', 'Fifteen days to return, and a service desk after that.', page_url('shop')],
                    ],
                ],
                'statement' => [
                    'eyebrow' => 'A short shelf',
                    'title' => 'Fewer pieces, <em>better made.</em>',
                    'body' => 'We would rather keep eighteen finished pieces than eighty unfinished ideas. What is on the shelf has been signed off by the bench.',
                    'items' => [
                        ['On stock', 'Eighteen pieces, photographed on the day they were finished.'],
                        ['On variations', 'A chain length or bangle size can change; the design cannot.'],
                        ['On restocks', 'When a piece sells, it returns only if the stone can be matched.'],
                    ],
                    'tone' => 'dark',
                ],
                'sizes' => [
                    'eyebrow' => 'Size and fit',
                    'title' => 'Ring, bangle <em>and chain.</em>',
                    'body' => 'Measure at the end of the day, when the hand is at its largest. If you sit between sizes, take the larger one.',
                    'units' => ['Millimetres', 'Indian sizes', 'Inches'],
                    'head' => ['Piece', 'Inner measure', 'Indian size', 'Fit note'],
                    'rows' => [
                        ['Ring', '16.5 mm', '12', 'A little resistance over the knuckle is correct.'],
                        ['Bangle', '57.2 mm', '2.6', 'Should turn on the wrist without slipping off.'],
                        ['Chain', '40 cm', '16 in', 'Sits at the collarbone.'],
                        ['Bracelet', '17.8 cm', '7 in', 'One finger should fit beneath the clasp.'],
                    ],
                    'note' => 'The atelier re-sizes one ring or bangle free of charge within the first year.',
                    'link' => ['Ask about sizing', page_url('shop')],
                ],
                'process' => [
                    'eyebrow' => 'From listing to wrist',
                    'title' => 'Four steps, <em>no surprises.</em>',
                    'body' => 'A short sequence, written down so you know exactly when the box leaves Bengaluru.',
                    'link' => ['Track an order', page_url('tracking')],
                    'items' => [
                        ['Choose and confirm', 'Place the piece in your bag and confirm the size at checkout.'],
                        ['Bench check', 'The clasp, settings and hallmark are checked by the maker.'],
                        ['Numbered and boxed', 'A ledger entry is written and the certificate enclosed.'],
                        ['Insured delivery', 'Sealed, tracked and insured, with a signature required.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From the vitrine',
                    'title' => 'Notes from <em>the shop.</em>',
                    'items' => [
                        ['I compared four sites and this was the only one that listed the gram weight before I asked.', 'Priya Nair', 'First order, Kochi'],
                        ['The ring arrived in my size, boxed with the certificate. No follow-up email asking for a review.', 'Aditi Sharma', 'Client since 2022'],
                        ['I asked to see two bangles side by side on video. They did it the same afternoon.', 'Farah Khan', 'Client, Mumbai'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Before you wear it',
                    'title' => 'Small habits, <em>long life.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['leaf', 'Last on, first off', 'Dress and perfume first; the jewellery goes on after.'],
                        ['box', 'A pouch each', 'One piece per pouch, clasped, so nothing scratches.'],
                        ['loupe', 'A seasonal check', 'Look at the prongs twice a year; bring the piece in if one moves.'],
                        ['clock', 'Polish, not scrub', 'A soft cloth weekly; a bench polish twice a year.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'Before you order',
                    'title' => 'Questions the <em>shop raises.</em>',
                    'body' => 'Four things clients ask before a first order. Anything else, the atelier answers by mail the same day.',
                    'link' => ['Read all questions', page_url('shop')],
                    'items' => [
                        ['Can I see a piece before buying?', 'Yes. Any catalogue piece can be reserved for a boutique viewing, or shown on a short video call.'],
                        ['Are the photographs retouched?', 'Colour and dust are corrected, never shape. The stone you see is the stone that ships.'],
                        ['What if the size is wrong?', 'The first resize is free within a year. Return it insured and the bench will adjust it.'],
                        ['Do you hold sold-out pieces?', 'A sold piece returns only if a matching stone is found. Join the wait list and we will write first.'],
                    ],
                ],
            ];
        case 'categories':
            return [
                'tiers' => [
                    'eyebrow' => 'The catalogue',
                    'title' => 'Three ways <em>to browse.</em>',
                    'body' => 'By discipline, by chapter, or by the occasion you are dressing for. All three open the same numbered shelf.',
                    'items' => [
                        ['Eight disciplines', 'The classic shelf', 'Necklaces through mangalsutra', ['One page per discipline', 'Counts kept current', 'Filtered by metal and stone'], ['Shop all jewellery', page_url('shop')]],
                        ['Six chapters', 'The collections', 'Drawn around a way of wearing diamonds', ['Zoya, Ira, Sona and more', 'Each with its own setting', 'Numbered within the chapter'], ['Read the collections', page_url('categories')]],
                        ['By occasion', 'The dressing room', 'Bridal, evening, everyday, gifting', ['Suites balanced together', 'Gift-ready packaging', 'Private appointments'], ['Shop bridal', page_url('shop', ['cat' => 'bridal'])]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'The shelf, in proportion',
                    'title' => 'Where the <em>weight sits.</em>',
                    'body' => 'Most of the catalogue is drawn for everyday wear, with the bridal room kept deliberately small.',
                    'items' => [
                        [34, 'Everyday pieces', 'Bangles, chains and studs, kept in stock.'],
                        [26, 'Bridal suites', 'Drawn and finished to order.'],
                        [22, 'Diamond pieces', 'Certified stones set in white gold.'],
                        [18, 'Heirlooms', 'Polki and heirloom cuts, one of each.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Eight disciplines',
                    'title' => 'A place for <em>every piece.</em>',
                    'link' => ['Shop the catalogue', page_url('shop')],
                    'items' => [
                        ['Necklaces', 'Collars, chokers and long chains, set for a neckline.', page_url('shop', ['cat' => 'necklaces'])],
                        ['Earrings', 'Studs, drops and chandeliers, balanced for the face.', page_url('shop', ['cat' => 'earrings'])],
                        ['Rings', 'Solitaire, band and statement, sized to the hand.', page_url('shop', ['cat' => 'rings'])],
                        ['Bangles', 'Pavé pairs and singles, hallmarked and weighted.', page_url('shop', ['cat' => 'bangles'])],
                        ['Bridal', 'Suites drawn around a saree and a sitting.', page_url('shop', ['cat' => 'bridal'])],
                    ],
                ],
                'duo' => [
                    'left' => ['By silhouette', 'The shape you already wear', ['Collars for a bare neckline', 'Drops for a swept-up hairline', 'Cuffs for a wrist left bare'], ['Shop necklaces', page_url('shop', ['cat' => 'necklaces'])]],
                    'right' => ['By occasion', 'The room you are walking into', ['Polki for a wedding', 'Diamond for an evening', 'A slim band for the ordinary day'], ['Shop bridal', page_url('shop', ['cat' => 'bridal'])]],
                ],
                'statement' => [
                    'eyebrow' => 'Why eight',
                    'title' => 'A discipline is <em>a promise.</em>',
                    'body' => 'Eight shelves mean eight ways of solving the same problem: how a piece sits on a body. Each discipline is staffed by the same four hands.',
                    'items' => [
                        ['On naming', 'Every category is a shape, not a season.'],
                        ['On counts', 'The number beside a category is what exists today.'],
                        ['On gaps', 'If a shelf is empty, the bench is working on it.'],
                    ],
                    'tone' => 'paper',
                ],
                'sizes' => [
                    'eyebrow' => 'Across the shelves',
                    'title' => 'A common <em>measuring stick.</em>',
                    'body' => 'The same measurements run through every category, so a size 12 ring is a size 12 wherever you find it.',
                    'units' => ['Millimetres', 'Indian sizes', 'Inches'],
                    'head' => ['Discipline', 'Measured by', 'Common range', 'Note'],
                    'rows' => [
                        ['Necklaces', 'Length', '40–48 cm', 'A 42 cm chain sits at the collarbone.'],
                        ['Earrings', 'Drop length', '8–52 mm', 'Long drops need a firmer backing.'],
                        ['Rings', 'Inner diameter', '14–19 mm', 'Half sizes are made to order.'],
                        ['Bangles', 'Inner diameter', '54–60 mm', 'Pairs are matched by weight.'],
                    ],
                    'note' => 'Ask for the atelier sizing card; it travels with every order.',
                    'link' => ['Ask the atelier', page_url('shop')],
                ],
                'marks' => [
                    'eyebrow' => 'Across every shelf',
                    'items' => [
                        ['One standard', 'The same hallmark and checking process for a stud or a suite.'],
                        ['One ledger', 'A category does not change how a piece is recorded.'],
                        ['One bench', 'Nothing is bought in finished from another workshop.'],
                        ['One price rule', 'Metal, stones and labour, wherever you are browsing.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'Finding the shelf',
                    'title' => 'Three minutes <em>to a shortlist.</em>',
                    'body' => 'Start wide, then narrow by metal and occasion. The counts beside each category tell you how much choice is real.',
                    'link' => ['Start with everything', page_url('shop')],
                    'items' => [
                        ['Choose the discipline', 'Pick the shape first; the metal can follow.'],
                        ['Narrow by occasion', 'Everyday, evening or bridal changes the setting entirely.'],
                        ['Check the count', 'A small count is honest stock, not a missing filter.'],
                        ['Ask for the tray', 'The boutique can lay three options side by side in person.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'By discipline',
                    'title' => 'Different pieces, <em>different habits.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['loupe', 'Chains', 'Lay them flat, clasped, so the links do not stretch.'],
                        ['box', 'Earrings', 'Keep pairs together; a lost back ends the pair.'],
                        ['leaf', 'Rings', 'Remove before gardening, lifting or the gym.'],
                        ['clock', 'Bangles', 'Check the hinge or clasp every few months.'],
                    ],
                ],
            ];
        case 'collections':
            return [
                'compare' => [
                    'eyebrow' => 'A chapter, not a drop',
                    'title' => 'Made to <em>stay.</em>',
                    'body' => 'A collection here is a way of setting gold that we intend to keep drawing for years, not a seasonal release with an expiry date.',
                    'head' => ['Consideration', 'A seasonal drop', 'A chapter'],
                    'rows' => [
                        ['Lifespan', 'One season, then retired', 'Drawn for years, added to slowly'],
                        ['Consistency', 'Styles change with the trend', 'One setting logic across every piece'],
                        ['Support', 'No spares after the drop', 'The bench can rematch a stone later'],
                        ['Price', 'Raised for launch, cut later', 'One rule from the first piece onward'],
                    ],
                    'note' => 'Six chapters are open; the seventh is on the bench.',
                ],
                'rings' => [
                    'eyebrow' => 'The library',
                    'title' => 'Six chapters, <em>one bench.</em>',
                    'body' => 'What has been drawn, what is stocked and what is made to order, counted honestly.',
                    'items' => [
                        [6, 'Open chapters', 'Each with its own setting logic.'],
                        [124, 'Designs drawn', 'Including studies that never entered the shelf.'],
                        [38, 'Pieces in stock', 'Across all six chapters.'],
                        [1, 'Chapter on the bench', 'Expected before the next season.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Read in order',
                    'title' => 'The chapters <em>at a glance.</em>',
                    'link' => ['See every chapter', page_url('categories')],
                    'items' => [
                        ['Aurore', 'White gold and certified diamond, drawn for evening.', page_url('categories')],
                        ['Ira', 'Quiet diamonds, set for daylight and long wear.', page_url('categories')],
                        ['Sona', 'Pavé bangles and chains, worn every day.', page_url('categories')],
                        ['Vivaha', 'Polki and uncut diamond, drawn for the wedding.', page_url('categories')],
                        ['The archive', 'Studies and retired settings, kept for reference.', page_url('categories')],
                    ],
                ],
                'duo' => [
                    'left' => ['Open now', 'Chapters you can buy from', ['Zoya, Ira, Sona, Anaya', 'Stocked and made-to-order pieces', 'Sized before dispatch'], ['Shop all jewellery', page_url('shop')]],
                    'right' => ['In the drawer', 'Studies not yet released', ['Wax models and pencil drawings', 'Stones waiting for a match', 'Shown on request at the atelier'], ['Plan a visit', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'How a chapter begins',
                    'title' => 'One idea, <em>drawn out.</em>',
                    'body' => 'A chapter starts as a single setting decision: how a stone meets metal. Everything after that is variation, not invention.',
                    'items' => [
                        ['On coherence', 'If the setting logic holds, the chapter can grow for years.'],
                        ['On restraint', 'A chapter stops when the idea is exhausted, not when it sells.'],
                        ['On naming', 'Every chapter is named after a person in the house.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'True of every chapter',
                    'items' => [
                        ['Hand-set', 'Stones are set at the bench, never glued or pressed.'],
                        ['Certified', 'Diamond chapters carry IGI papers per stone.'],
                        ['Numbered', 'Each piece belongs to its chapter and its ledger line.'],
                        ['Serviceable', 'The bench can rematch, resize and repolish for as long as it stands.'],
                    ],
                ],
                'quotes' => [
                    'eyebrow' => 'Worn in',
                    'title' => 'From one chapter <em>to the next.</em>',
                    'items' => [
                        ['I started with an Ira chain and came back for Zoya earrings. They sit together as though drawn on the same page.', 'Meghna Rao', 'Client since 2020'],
                        ['The chapter names make it feel like a library rather than a shop. I like knowing where a piece belongs.', 'Joseph Thomas', 'Client, Bengaluru'],
                        ['They showed me the wax model of a retired piece and explained why it was never released. Nobody does that.', 'Ishita Bose', 'Client since 2023'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Keeping a chapter',
                    'title' => 'A collection needs <em>a little order.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['box', 'Store by chapter', 'Keep suites together so they are worn as a set.'],
                        ['loupe', 'Check the setting', 'Each chapter has its own prong pattern; the care card names it.'],
                        ['leaf', 'Rotate', 'Gold worn daily rests better than gold worn once a year.'],
                        ['clock', 'Service early', 'A loose stone is a bench visit, not a loss.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About the chapters',
                    'title' => 'What people ask <em>first.</em>',
                    'body' => 'Questions about how chapters are released, matched and serviced.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Do chapters ever close?', 'They stay open as long as the bench can match the stones. Some settings are retired when a stone runs out.'],
                        ['Can pieces from two chapters be worn together?', 'Yes, and most clients do. The metal finish is kept consistent across chapters.'],
                        ['Is a chapter a season?', 'No. There is no seasonal retirement; new pieces are added when the idea earns them.'],
                        ['Can I see an unreleased study?', 'At the atelier, by appointment. Drawings and wax models are kept in the drawer.'],
                    ],
                ],
            ];
        case 'collection':
            return [
                'tiers' => [
                    'eyebrow' => 'Within the chapter',
                    'title' => 'Three weights <em>of the same idea.</em>',
                    'body' => 'The setting logic is constant. What changes is how much metal, stone and time a piece asks for.',
                    'items' => [
                        ['Everyday', 'The lightest line', 'A chain, a stud, a slim band', ['One stone or none', 'Made for daily wear', 'Sized to you'], ['Shop the chapter', page_url('shop')]],
                        ['Evening', 'The middle line', 'A collar or a drop earring', ['Certified stones', 'Balanced for a neckline', 'Finished by hand'], ['Shop necklaces', page_url('shop', ['cat' => 'necklaces'])]],
                        ['Occasion', 'The fullest line', 'A suite, drawn and set together', ['Polki and diamond options', 'Necklace, earrings and bangles', 'One sitting at the atelier'], ['Book the bridal room', page_url('shop')]],
                    ],
                ],
                'index' => [
                    'eyebrow' => 'Choosing from a chapter',
                    'title' => 'A short <em>order of things.</em>',
                    'link' => ['See the chapter in the shop', page_url('shop')],
                    'items' => [
                        ['Start with the neckline', 'The necklace decides the earrings, not the other way round.', page_url('shop', ['cat' => 'necklaces'])],
                        ['Match the metal', 'A chapter keeps one finish; stay inside it for a set.', page_url('shop')],
                        ['Choose the weight', 'Lighter for daylight, fuller for a wedding.', page_url('shop', ['cat' => 'bridal'])],
                        ['Reserve the size', 'A ring or bangle can be made to your measurement.', page_url('shop')],
                        ['Keep the record', 'The ledger number ties every piece in the suite together.', page_url('account')],
                    ],
                ],
                'duo' => [
                    'left' => ['The signature', 'What the chapter is known for', ['The setting that started it', 'One proportion, repeated', 'Kept in stock'], ['Shop the signature', page_url('shop')]],
                    'right' => ['The variations', 'Drawn around the signature', ['Longer drops and wider collars', 'Alternative diamond cuts', 'Made to order'], ['Ask the atelier', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'One setting logic',
                    'title' => 'Variation, <em>not invention.</em>',
                    'body' => 'Once the way a stone meets metal is settled, the chapter can be read at a glance. Every piece should feel like a sentence in the same book.',
                    'items' => [
                        ['On proportion', 'The stone sits as close to the skin as the setting allows.'],
                        ['On finish', 'One polish, one white metal, no exceptions within the chapter.'],
                        ['On additions', 'New pieces are drawn only when they say something the chapter has not.'],
                    ],
                    'tone' => 'paper',
                ],
                'sizes' => [
                    'eyebrow' => 'Sizing the chapter',
                    'title' => 'Made to <em>your measure.</em>',
                    'body' => 'Stock sizes cover most clients; the bench makes the rest. Expect two extra working days for a made-to-measure size.',
                    'units' => ['Millimetres', 'Indian sizes', 'Inches'],
                    'head' => ['Piece', 'Stock size', 'Made to measure', 'Time'],
                    'rows' => [
                        ['Ring', '12', '6–24', '+2 working days'],
                        ['Bangle', '2.6', '2.2–2.10', '+3 working days'],
                        ['Chain', '42 cm', '38–50 cm', '+1 working day'],
                        ['Bracelet', '17.8 cm', '15–20 cm', '+2 working days'],
                    ],
                    'note' => 'The first resize within a year is complimentary.',
                    'link' => ['Send your measurement', page_url('shop')],
                ],
                'marks' => [
                    'eyebrow' => 'True of this chapter',
                    'items' => [
                        ['One finish', 'The same gold colour and polish across every piece.'],
                        ['Matched stones', 'Stones are selected together, not piece by piece.'],
                        ['Shared record', 'Suites are filed under one ledger entry.'],
                        ['Open bench', 'Later additions can be matched to an earlier purchase.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'Building a suite',
                    'title' => 'From one piece <em>to a set.</em>',
                    'body' => 'Most clients begin with a single piece and return for the rest. The bench keeps the stone batch on file so the match holds.',
                    'link' => ['Begin with a viewing', page_url('shop')],
                    'items' => [
                        ['Choose the anchor', 'Usually the necklace or the earrings; the rest follows.'],
                        ['Match the stones', 'The bench draws from the same certified batch.'],
                        ['Fit the wearer', 'Neckline, hairline and wrist are measured in one sitting.'],
                        ['File the suite', 'Every piece is recorded under one number for later service.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'Worn together',
                    'title' => 'Notes on <em>the chapter.</em>',
                    'items' => [
                        ['The earrings were made six months after the necklace and the stones still match. That is the whole point.', 'Nandini Reddy', 'Client, Hyderabad'],
                        ['I wear the lightest piece on weekdays and the full suite for weddings. One purchase, two lives.', 'Aparna Das', 'Client since 2018'],
                        ['They talked me out of the larger collar. The smaller one sat better. They were right.', 'Kavya Suresh', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Keeping the set together',
                    'title' => 'A suite is <em>a small archive.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['box', 'One case', 'Keep the suite in one case so pieces travel together.'],
                        ['loupe', 'Check as a set', 'Inspect every piece before a wedding, not just the necklace.'],
                        ['leaf', 'Wear in rotation', 'Alternate pieces so wear is even across the suite.'],
                        ['clock', 'Service together', 'Bring the set for polish at the same time to keep the finish matched.'],
                    ],
                ],
            ];
        case 'product':
            return [
                'compare' => [
                    'eyebrow' => 'What is in the box',
                    'title' => 'A photograph is <em>not a piece.</em>',
                    'body' => 'A listing can only show so much. Here is what separates a picture of jewellery from a piece you can wear for twenty years.',
                    'head' => ['Detail', 'A typical listing', 'This piece'],
                    'rows' => [
                        ['Making', 'Cast overseas, finished locally', 'Drawn, set and polished on one bench'],
                        ['Stone', 'Grade stated loosely', 'Certificate number recorded in the ledger'],
                        ['Weight', 'Total weight only', 'Metal and stone weights listed separately'],
                        ['Aftercare', 'A returns window', 'A named bench that can service it later'],
                    ],
                    'note' => 'Ask for a video of the piece under daylight before it ships.',
                ],
                'tiers' => [
                    'eyebrow' => 'Three ways to take it',
                    'title' => 'One piece, <em>three arrangements.</em>',
                    'body' => 'Buy it as shown, have it adjusted, or let the bench draw a variation around the same stone.',
                    'items' => [
                        ['As shown', 'Take the piece', 'Dispatched in 3–5 days', ['Stock size', 'Numbered and certified', 'Insured delivery'], ['Add to bag', page_url('cart')]],
                        ['Adjusted', 'Fit it first', 'Sized at the bench', ['Ring or bangle resizing', 'Chain length changed', 'Adds two working days'], ['Ask for a size', page_url('shop')]],
                        ['Variation', 'Draw from it', 'A commission from the same stone', ['Metal colour changed', 'Stone size adjusted', 'Six to eight weeks'], ['Begin a commission', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'The piece, examined',
                    'title' => 'Four things <em>the bench checks.</em>',
                    'body' => 'Before a piece is numbered, the maker runs the same four checks. The figures below are from the last inspection.',
                    'items' => [
                        [100, 'Setting security', 'Every prong tested by hand.'],
                        [100, 'Hallmark verified', 'Struck and read under the loupe.'],
                        [96, 'Stone match', 'Colour and clarity matched across the piece.'],
                        [100, 'Finish', 'Polished in two passes, then checked under daylight.'],
                    ],
                    'tone' => 'paper',
                ],
                'statement' => [
                    'eyebrow' => 'One piece at a time',
                    'title' => 'Slow is <em>a feature.</em>',
                    'body' => 'This piece exists in one numbered form. If it sells, it returns only when a matching stone is found, and the bench writes to the wait list first.',
                    'items' => [
                        ['On editions', 'No repeats from different stones; the setting may return, the match will not.'],
                        ['On photographs', 'Shot on the bench, under daylight, before the ledger entry.'],
                        ['On price', 'Metal, stones and labour can be itemised on request.'],
                    ],
                    'tone' => 'dark',
                ],
                'sizes' => [
                    'eyebrow' => 'Fit and finish',
                    'title' => 'Measure once, <em>wear for years.</em>',
                    'body' => 'The piece ships in the stock size shown. Send a measurement with your order and the bench will adjust it before dispatch.',
                    'units' => ['Millimetres', 'Indian sizes', 'Inches'],
                    'head' => ['Measure', 'Stock', 'Adjustable to', 'Note'],
                    'rows' => [
                        ['Ring inner diameter', '16.5 mm', '14–19 mm', 'Half sizes made at the bench.'],
                        ['Bangle inner diameter', '57.2 mm', '54–60 mm', 'Hinged pieces are not resized.'],
                        ['Chain length', '42 cm', '38–50 cm', 'Measured clasp to clasp.'],
                        ['Drop length', '32 mm', 'Fixed', 'Proportion is part of the design.'],
                    ],
                    'note' => 'Resizing is complimentary once, within the first year.',
                    'link' => ['Send a measurement', page_url('shop')],
                ],
                'marks' => [
                    'eyebrow' => 'On the piece itself',
                    'items' => [
                        ['Hallmark', 'Struck into the metal, not stamped on the box.'],
                        ['Certificate', 'IGI papers where stones exceed fifteen points.'],
                        ['Ledger number', 'Engraved inside the band or on the clasp plate.'],
                        ['Maker', 'The initials of the hand that finished it.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'From bag to wrist',
                    'title' => 'What happens <em>after you order.</em>',
                    'body' => 'A numbered piece is not picked from a shelf. It is checked, recorded and boxed by the bench that made it.',
                    'link' => ['Track an order', page_url('tracking')],
                    'items' => [
                        ['Bench check', 'Setting, clasp and hallmark inspected before anything else.'],
                        ['Size adjustment', 'Resized if a measurement was sent; re-polished after.'],
                        ['Number and record', 'The ledger entry is written and the certificate enclosed.'],
                        ['Sealed dispatch', 'Insured, tracked and signed for on arrival.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'After the purchase',
                    'title' => 'Worn for <em>a while.</em>',
                    'items' => [
                        ['The clasp is still firm after three years of near-daily wear. That is the review.', 'Divya Pillai', 'Owner since 2022'],
                        ['I sent a ring back to be resized and it returned polished, in a new pouch, with the same ledger number.', 'Anjali Verma', 'Client, Delhi'],
                        ['The engraving is on the inside where they said it would be. Small thing, but it was done as promised.', 'Rahul Menon', 'Client since 2023'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Yours now',
                    'title' => 'Four things <em>to remember.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['leaf', 'Perfume after', 'Let scent dry before putting the piece on.'],
                        ['box', 'Pouch, clasped', 'The original pouch is sized for this piece.'],
                        ['loupe', 'A yearly look', 'Bring it in for a free setting check once a year.'],
                        ['clock', 'Polish sparingly', 'A bench polish every two years is enough.'],
                    ],
                ],
            ];
        case 'wishlist':
            return [
                'compare' => [
                    'eyebrow' => 'Saving, not buying',
                    'title' => 'A held piece <em>is still yours to choose.</em>',
                    'body' => 'A wishlist is a shortlist. Nothing here is reserved, charged or shared; it is a page for deciding slowly.',
                    'head' => ['Consideration', 'A usual cart', 'A wishlist'],
                    'rows' => [
                        ['Commitment', 'Holds stock for minutes', 'Holds nothing; decides at leisure'],
                        ['Price', 'May change at checkout', 'The figure you saved is the figure shown'],
                        ['Sharing', 'Sent to a partner', 'Private to your account'],
                        ['Reminder', 'An abandoned-cart email', 'A note only if you ask for one'],
                    ],
                    'note' => 'Move a piece to the bag when you are ready; sizes can still change before dispatch.',
                ],
                'tiers' => [
                    'eyebrow' => 'What to do next',
                    'title' => 'Three ways <em>to decide.</em>',
                    'body' => 'Some pieces need a second look. The atelier can help without pressing you to buy.',
                    'items' => [
                        ['Keep looking', 'Compare slowly', 'No time limit', ['Save as many pieces as you like', 'Prices held on the page', 'Return whenever you wish'], ['Keep browsing', page_url('shop')]],
                        ['See it in person', 'Reserve a viewing', 'Twenty-four hours', ['Boutique or video call', 'Two or three pieces side by side', 'A gemmologist present'], ['Book a viewing', page_url('shop')]],
                        ['Ask a question', 'Write to the bench', 'Same-day reply', ['Metal and weight details', 'Stone certificates', 'Sizing before you commit'], ['Ask the atelier', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'Your shortlist',
                    'title' => 'A page, <em>in numbers.</em>',
                    'body' => 'A quiet summary of what you have saved and what it would take to bring it home.',
                    'items' => [
                        [0, 'Pieces saved', 'Start with the pieces you keep returning to.'],
                        [100, 'Prices held', 'The figure on the page is the price you pay.'],
                        [15, 'Days to return', 'From the day the box arrives.'],
                        [24, 'Hours to reserve', 'Ask the boutique to hold a piece for a viewing.'],
                    ],
                    'tone' => 'paper',
                ],
                'duo' => [
                    'left' => ['Keep it here', 'Saved to your account', ['Available on any device', 'Private to you', 'No marketing follow-up'], ['Sign in', page_url('login')]],
                    'right' => ['Or ask us', 'A hand-written shortlist', ['Send three pieces to the atelier', 'A reply with weights and certificates', 'No obligation'], ['Write to the atelier', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On want lists',
                    'title' => 'Desire deserves <em>time.</em>',
                    'body' => 'The pieces people keep are the ones they thought about twice. A wishlist is how we make room for the second thought.',
                    'items' => [
                        ['On pressure', 'No countdowns, no stock warnings on saved pieces.'],
                        ['On memory', 'Saved pieces stay until you remove them.'],
                        ['On honesty', 'If a saved piece sells, the page says so plainly.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'True of a saved piece',
                    'items' => [
                        ['Still numbered', 'Every saved piece is a real ledger entry, not a placeholder.'],
                        ['Still certified', 'Its stones carry the same papers when you buy.'],
                        ['Still serviceable', 'The bench services it whether it was saved for a day or a year.'],
                        ['Still yours', 'The list is private and never shared with third parties.'],
                    ],
                ],
                'quotes' => [
                    'eyebrow' => 'Saved, then bought',
                    'title' => 'The second <em>look.</em>',
                    'items' => [
                        ['I kept the collar on my list for four months. When I finally saw it in person, I understood why I had not stopped thinking about it.', 'Shruti Kulkarni', 'Client, Pune'],
                        ['My husband had access to nothing. The list stayed mine until I was ready to show it.', 'Neha Bansal', 'Client since 2021'],
                        ['A saved piece sold out and they wrote to tell me before I found out at checkout. I appreciated that.', 'Vikram Shetty', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'While it waits',
                    'title' => 'A shortlist <em>needs little.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['clock', 'Check back monthly', 'Prices and stock are kept current on saved pieces.'],
                        ['loupe', 'Look at the detail', 'Open the listing again; the weights are in the description.'],
                        ['hand', 'Ask before buying', 'A question now saves a return later.'],
                        ['box', 'Plan the arrival', 'If it is a gift, note the date at checkout.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About saving',
                    'title' => 'The wishlist, <em>explained.</em>',
                    'body' => 'Four questions about how saved pieces behave.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Does saving hold the piece?', 'No. A saved piece can sell. Move it to the bag, or ask the boutique for a twenty-four-hour reservation.'],
                        ['Is the wishlist private?', 'Yes. It is tied to your account and never shared or used for marketing.'],
                        ['Will the price change?', 'The page shows the current price. Gold moves; a saved piece is not price-locked.'],
                        ['Can I share it?', 'Not from the site. Send the piece links to the atelier and they will prepare a shortlist for you.'],
                    ],
                ],
            ];
        case 'cart':
            return [
                'tiers' => [
                    'eyebrow' => 'Before you pay',
                    'title' => 'Three ways <em>to finish.</em>',
                    'body' => 'Every order is packaged with care in the atelier and dispatched under full transit insurance.',
                    'items' => [
                        ['Standard', 'Insured delivery', '3–5 working days', ['Tracked and signed for', 'Complimentary across India', 'Atelier box and record'], ['Continue', page_url('checkout')]],
                        ['Boutique collection', 'Collect in person', 'Ready in two days', ['Bengaluru, Mumbai or Hyderabad', 'Fitted at the counter', 'No delivery charge'], ['Choose a boutique', page_url('shop')]],
                        ['Gift wrapping', 'Send it wrapped', 'Hand-tied ribbon', ['A card written by hand', 'No price enclosed', 'Discreet outer box'], ['Add a note', page_url('shop')]],
                    ],
                ],
                'index' => [
                    'eyebrow' => 'A last check',
                    'title' => 'Five things <em>to confirm.</em>',
                    'link' => ['Size guide', page_url('shop')],
                    'items' => [
                        ['Size', 'A ring or bangle can still be changed before dispatch.', page_url('shop')],
                        ['Delivery address', 'Someone must sign for the insured parcel.', page_url('checkout')],
                        ['Gift note', 'Written by hand, without a price slip.', page_url('shop')],
                        ['Payment', 'Payment on delivery with full transit insurance.', page_url('checkout')],
                        ['Returns', 'Fifteen days from arrival, in original condition.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['In your bag', 'What you are taking', ['Numbered, certified pieces', 'Sized before dispatch', 'Boxed by the bench'], ['Keep shopping', page_url('shop')]],
                    'right' => ['Still deciding', 'Saved or set aside', ['Move a piece to the wishlist', 'Return later without losing it', 'Ask the atelier first'], ['Open the wishlist', page_url('wishlist')]],
                ],
                'statement' => [
                    'eyebrow' => 'A quiet checkout',
                    'title' => 'No countdowns, <em>no upsells.</em>',
                    'body' => 'A bag is not a contest. There are no timers, no last-chance banners and no added insurance you did not ask for.',
                    'items' => [
                        ['On charges', 'Delivery and insurance are included in the price shown.'],
                        ['On urgency', 'Nothing in a bag expires while you think.'],
                        ['On mistakes', 'Write to the atelier and an order can be amended before dispatch.'],
                    ],
                    'tone' => 'paper',
                ],
                'sizes' => [
                    'eyebrow' => 'Fit, one more time',
                    'title' => 'Change the size <em>before dispatch.</em>',
                    'body' => 'If you are unsure, leave a note at checkout. The bench will confirm measurements by mail before boxing.',
                    'units' => ['Millimetres', 'Indian sizes', 'Inches'],
                    'head' => ['Piece', 'If unsure', 'What to send', 'Lead time'],
                    'rows' => [
                        ['Ring', 'Order stock 12', 'A ring that fits, or the diameter', 'No delay'],
                        ['Bangle', 'Order stock 2.6', 'The inner diameter of a bangle you own', '+3 days'],
                        ['Chain', 'Order stock 42 cm', 'A preferred length', '+1 day'],
                        ['Bracelet', 'Order stock 17.8 cm', 'Wrist measurement', '+2 days'],
                    ],
                    'note' => 'A complimentary resize is still available after delivery.',
                    'link' => ['Ask about sizing', page_url('shop')],
                ],
                'process' => [
                    'eyebrow' => 'What happens next',
                    'title' => 'From bag <em>to bench.</em>',
                    'body' => 'Your bag becomes a bench instruction the moment it is confirmed.',
                    'link' => ['Read shipping and returns', page_url('shop')],
                    'items' => [
                        ['Confirmed', 'An order number is written into the ledger.'],
                        ['Checked', 'The maker inspects the setting and the hallmark.'],
                        ['Boxed', 'Certificate, care card and gift note are enclosed.'],
                        ['Sent', 'Insured, tracked and signed for on arrival.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From the bag',
                    'title' => 'What people <em>noticed.</em>',
                    'items' => [
                        ['The bag said delivery was included and it was. No surprise charge at the end.', 'Pooja Iyer', 'First order, Chennai'],
                        ['I added a gift note and it arrived handwritten, not printed. Small thing, done well.', 'Arjun Rao', 'Client since 2022'],
                        ['One bangle was the wrong size; they collected it and returned the right one in four days.', 'Sneha Patil', 'Client, Mumbai'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'While it ships',
                    'title' => 'Preparing for <em>the box.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['box', 'Keep the packaging', 'The atelier box and pouch are part of the care.'],
                        ['hand', 'Sign for it', 'The parcel needs a signature; plan for someone at home.'],
                        ['loupe', 'Check on arrival', 'Look at the setting and the certificate number.'],
                        ['clock', 'Register it', 'Add the piece to your account to keep the record together.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About the bag',
                    'title' => 'Before you <em>confirm.</em>',
                    'body' => 'Four practical answers about what happens between the bag and the door.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Can I change the size in the bag?', 'Not from this page, but write to the atelier before dispatch and the bench will adjust it.'],
                        ['Can I collect instead?', 'Yes. Choose boutique collection at checkout; the piece is ready in two working days.'],
                        ['Is delivery insured?', 'Yes, every parcel is sealed, tracked and insured, with no added charge.'],
                        ['Can I cancel?', 'Before dispatch, yes. After dispatch, treat it as a return within fifteen days.'],
                    ],
                ],
            ];
        case 'checkout':
            return [
                'compare' => [
                    'eyebrow' => 'This checkout',
                    'title' => 'Every order, <em>personally tracked.</em>',
                    'body' => 'Your order is recorded directly into the atelier ledger, packed under camera inspection and delivered by insured courier.',
                    'head' => ['Step', 'The process', 'At Aurea'],
                    'rows' => [
                        ['Payment', 'Cash on delivery or UPI', 'Collected safely at your door upon inspection'],
                        ['Order', 'Written and dispatched', 'Documented in the ledger with numbered certificate'],
                        ['Security', 'Protected and encrypted', 'Strict privacy for every client record'],
                        ['Support', 'Dedicated atelier care', 'Personal assistance via direct phone or WhatsApp'],
                    ],
                    'note' => 'Every step is documented in the care card that travels inside your parcel.',
                ],
                'tiers' => [
                    'eyebrow' => 'Three last choices',
                    'title' => 'Set the <em>details.</em>',
                    'body' => 'Delivery, wrapping and payment are the only decisions left once a piece is in the bag.',
                    'items' => [
                        ['Delivery', 'Insured to your door', '3–5 working days', ['Complimentary across India', 'Signature required', 'Tracked in your account'], ['Choose delivery', page_url('checkout')]],
                        ['Wrapping', 'Gift-ready', 'Hand-tied', ['A written card', 'No price enclosed', 'Discreet parcel'], ['Add a note', page_url('shop')]],
                        ['Payment', 'Payment on delivery', 'Secure and verified', ['Direct hand delivery', 'Order recorded in the ledger', 'Accompanied by IGI & BIS paperwork'], ['Place the order', page_url('checkout')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'Your order',
                    'title' => 'Checked, <em>then signed.</em>',
                    'body' => 'The steps below are what the atelier completes between your confirmation and the door.',
                    'items' => [
                        [100, 'Recorded', 'An order number is written into the ledger.'],
                        [100, 'Inspected', 'Setting, hallmark and size are checked by hand.'],
                        [92, 'Boxed same day', 'Most orders are boxed before the working day ends.'],
                        [100, 'Insured', 'Every parcel leaves sealed and tracked.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Your details',
                    'title' => 'What we <em>ask for, and why.</em>',
                    'link' => ['Privacy policy', page_url('shop')],
                    'items' => [
                        ['A name and number', 'So the courier can reach the person signing.', page_url('checkout')],
                        ['An address', 'Insured parcels need a full, verifiable address.', page_url('checkout')],
                        ['An email', 'The receipt, certificate number and care card are sent here.', page_url('checkout')],
                        ['A gift note', 'Optional, and written by hand at the bench.', page_url('shop')],
                        ['No card details', 'This build never asks for them.', page_url('shop')],
                    ],
                ],
                'statement' => [
                    'eyebrow' => 'On finishing',
                    'title' => 'A receipt <em>is a record.</em>',
                    'body' => 'The order you place here joins the same ledger that holds the piece, its certificate and its service history. Keep the number.',
                    'items' => [
                        ['On records', 'One number ties the order, the piece and every later service.'],
                        ['On privacy', 'Delivery details are used to fulfil the order and nothing else.'],
                        ['On contact', 'A person at the atelier answers, not a ticketing system.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'Before you confirm',
                    'items' => [
                        ['Hallmarked', 'The piece carries a BIS mark regardless of the order route.'],
                        ['Certified', 'Stone papers are enclosed for diamond pieces.'],
                        ['Insured', 'Transit is covered from the bench to the signature.'],
                        ['Returnable', 'Fifteen days from arrival, in original condition.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'The order, after',
                    'title' => 'Four quiet <em>confirmations.</em>',
                    'body' => 'You will hear from the atelier at each of these points, and at no other time.',
                    'link' => ['Read shipping and returns', page_url('shop')],
                    'items' => [
                        ['A receipt', 'Order number and the piece record, by email.'],
                        ['A bench note', 'Confirmation that sizing and boxing are complete.'],
                        ['A tracking link', 'Sent when the sealed parcel leaves Bengaluru.'],
                        ['A care letter', 'A short note on wearing and storing the piece.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'Once it is yours',
                    'title' => 'Keep the <em>paperwork.</em>',
                    'link' => ['Register the piece', page_url('account')],
                    'items' => [
                        ['cert', 'The certificate', 'It names the stone grade and belongs with the piece.'],
                        ['box', 'The atelier box', 'Designed for storage, not just for the post.'],
                        ['hand', 'The order number', 'The fastest route to any later service.'],
                        ['clock', 'The care card', 'Written for the metal and setting you chose.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'At the last step',
                    'title' => 'Checkout, <em>answered.</em>',
                    'body' => 'Four questions people ask on this page before confirming.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['How do I pay?', 'Payment is completed on delivery via cash or UPI directly to the courier partner.'],
                        ['Can I amend the order?', 'Yes, before dispatch. Write to the atelier with the order number and the change.'],
                        ['How is it delivered?', 'Sealed, tracked and insured, with a signature required on arrival.'],
                        ['What if it arrives damaged?', 'Photograph the parcel and write to the atelier the same day; it will be collected and replaced.'],
                    ],
                ],
            ];
        case 'journal':
            return [
                'compare' => [
                    'eyebrow' => 'How we write',
                    'title' => 'A record, <em>not a feed.</em>',
                    'body' => 'The journal exists to document what happens at the bench, in the order it happens. No trend reports, no listicles.',
                    'head' => ['Consideration', 'A brand blog', 'The journal'],
                    'rows' => [
                        ['Cadence', 'Several posts a week', 'One or two entries a month'],
                        ['Author', 'An agency', 'The gemmologist and the bench'],
                        ['Photography', 'Stock or borrowed', 'Shot at the atelier, on the bench'],
                        ['Corrections', 'Silent edits', 'A dated note at the foot of the entry'],
                    ],
                    'note' => 'Entries are dated when the work is finished, not when a campaign begins.',
                ],
                'rings' => [
                    'eyebrow' => 'The archive',
                    'title' => 'What has been <em>written down.</em>',
                    'body' => 'A small count, kept honestly. The journal grows only when there is something worth recording.',
                    'items' => [
                        [42, 'Entries', 'Since the first workshop note in 2008.'],
                        [9, 'Stone studies', 'One per certified parcel received.'],
                        [6, 'Bench records', 'How a particular piece was built.'],
                        [4, 'Letters', 'Written to clients at the turn of a season.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Reading order',
                    'title' => 'Three shelves <em>of writing.</em>',
                    'link' => ['Read the latest', page_url('shop')],
                    'items' => [
                        ['Stone notes', 'What arrived at the bench, and how it was graded.', page_url('shop')],
                        ['Bench records', 'One piece, drawn through to the final polish.', page_url('shop')],
                        ['Letters from the house', 'Short notes on care, time and the work.', page_url('shop')],
                        ['The sizing card', 'How the measurements were settled, and why.', page_url('shop')],
                        ['The archive', 'Retired settings, kept for reference.', page_url('categories')],
                    ],
                ],
                'duo' => [
                    'left' => ['Stone notes', 'Written when a parcel arrives', ['Origin and grading', 'Why a stone was accepted or refused', 'What it became'], ['Read the notes', page_url('shop')]],
                    'right' => ['Bench records', 'Written when a piece is finished', ['The drawing and the wax', 'What changed during making', 'Who signed it off'], ['Read the records', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On writing',
                    'title' => 'If it cannot be <em>evidenced,</em> it is not written.',
                    'body' => 'Every claim in the journal can be traced to a stone certificate, a ledger entry or a photograph taken at the bench.',
                    'items' => [
                        ['On sources', 'Certificates are cited by number where a stone is discussed.'],
                        ['On photographs', 'Images are made at the bench, not borrowed from suppliers.'],
                        ['On silence', 'When there is nothing to report, the journal stays quiet.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'The journal keeps',
                    'items' => [
                        ['Dates', 'Every entry carries the day the work was finished.'],
                        ['Names', 'The bench hand and the gemmologist are credited.'],
                        ['Numbers', 'Ledger and certificate references are printed in full.'],
                        ['Errors', 'Mistakes are corrected in a dated note, not deleted.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'How an entry is made',
                    'title' => 'From notebook <em>to page.</em>',
                    'body' => 'Writing is part of the work, not a task added afterwards. The gemmologist keeps the notebook; the bench keeps the photographs.',
                    'link' => ['Read the latest entry', page_url('shop')],
                    'items' => [
                        ['Note it at the bench', 'A line is written when something is decided or changed.'],
                        ['Photograph the evidence', 'The stone, the setting, the certificate, in daylight.'],
                        ['Check the record', 'Ledger and certificate numbers are read back.'],
                        ['Publish and date it', 'The entry goes up with the date it was finished.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From readers',
                    'title' => 'Notes on <em>the writing.</em>',
                    'items' => [
                        ['I read the bench record before buying a ring. Seeing the wax model made the price make sense.', 'Tanvi Desai', 'Reader since 2021'],
                        ['The stone note explained why a parcel was refused. Most brands would never publish that.', 'Rohit Chandra', 'Client, Bengaluru'],
                        ['I keep the seasonal letters. They are the only jewellery mail I do not delete.', 'Meera Joshi', 'Reader, Hyderabad'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Keeping a record',
                    'title' => 'Your piece has <em>a paper trail.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['cert', 'Keep the certificate', 'It is quoted in any later journal entry about your stone.'],
                        ['hand', 'Note the ledger number', 'The fastest way to trace a service or a resize.'],
                        ['loupe', 'Photograph the setting', 'A dated picture helps the bench see wear over years.'],
                        ['clock', 'Write to the house', 'Service notes can be added to your record at any time.'],
                    ],
                ],
            ];
        case 'about':
            return [
                'rings' => [
                    'eyebrow' => 'The house',
                    'title' => 'Eighteen years, <em>counted honestly.</em>',
                    'body' => 'A workshop, three boutiques and one ledger. These are the figures behind the name.',
                    'items' => [
                        [18, 'Years at the bench', 'The first commission was completed in 2008.'],
                        [4, 'Hands at the bench', 'Two setters, one polisher, one gemmologist.'],
                        [12400, 'Pieces numbered', 'Each filed with its own record.'],
                        [3, 'Boutiques', 'Bengaluru, Mumbai and Hyderabad.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Our story',
                    'title' => 'Five moments <em>that shaped it.</em>',
                    'link' => ['Meet the bench', page_url('shop')],
                    'items' => [
                        ['2008 · The first bench', 'A single room on Vittal Mallya Road and one commission.', page_url('shop')],
                        ['2012 · The first suite', 'A bridal set that took eleven weeks and taught us patience.', page_url('shop', ['cat' => 'bridal'])],
                        ['2016 · Polki', 'Uncut diamonds enter the house, with a second setter.', page_url('categories')],
                        ['2020 · The ledger', 'Every piece begins to carry a number and a record.', page_url('account')],
                        ['2024 · Three cities', 'Mumbai and Hyderabad open, Bengaluru remains the bench.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['What we make', 'Jewellery for a life', ['Bridal suites, drawn to order', 'Everyday pieces, kept in stock', 'Commissions from a stone'], ['Shop the catalogue', page_url('shop')]],
                    'right' => ['How we make', 'One bench, one record', ['Nothing outsourced', 'Certified stones only', 'A named maker on every piece'], ['Read the standards', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'Our position',
                    'title' => 'Small by <em>design.</em>',
                    'body' => 'We have been asked to open ten more boutiques. We have declined nine. The bench sets the limit on what the house can promise.',
                    'items' => [
                        ['On growth', 'A new boutique opens only when a bench hand can lead it.'],
                        ['On production', 'No piece leaves without the maker signing the ledger line.'],
                        ['On service', 'A piece bought in 2008 is serviced on the same terms today.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'What the house keeps',
                    'items' => [
                        ['One bench', 'Every setting is done in Bengaluru, by the same four hands.'],
                        ['One standard', 'Hallmark and certificate, regardless of the piece or its price.'],
                        ['One ledger', 'Purchase, service and provenance kept under one number.'],
                        ['One promise', 'Sizing and a first polish, without charge.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'Inside the workshop',
                    'title' => 'A piece moves <em>in one direction.</em>',
                    'body' => 'Stone, drawing, wax, setting, finish, number. The bench never works backwards, and no stage is skipped for speed.',
                    'link' => ['Read bench records', page_url('shop')],
                    'items' => [
                        ['The stone is chosen', 'Certified, matched and recorded before it enters the wax.'],
                        ['The setting is drawn', 'Pencil, then wax, then a first cast for fitting.'],
                        ['The piece is finished', 'Set, filed and polished by the hand that drew it.'],
                        ['The record is closed', 'Hallmark, certificate and ledger, then the box.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'In their words',
                    'title' => 'Clients on <em>the house.</em>',
                    'items' => [
                        ['It still feels like a workshop that happens to sell jewellery, rather than a shop that happens to have a bench.', 'Gayatri Menon', 'Client since 2014'],
                        ['My mother bought her bangles here. I bought mine. The same person checked the clasp.', 'Rukmini Rao', 'Third-generation client'],
                        ['They remembered the stone I refused two years ago and showed me why. That is a memory, not a database.', 'Ayesha Ali', 'Client, Mumbai'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'A house is maintained',
                    'title' => 'Looked after, <em>not just sold.</em>',
                    'link' => ['Read care services', page_url('shop')],
                    'items' => [
                        ['clock', 'A yearly check', 'Any Aurea piece can be inspected at no charge.'],
                        ['leaf', 'A first polish', 'Complimentary within the first two years.'],
                        ['box', 'Replacement boxes', 'The atelier supplies a new box if yours wears out.'],
                        ['hand', 'A person to ask', 'The same team answers questions about older pieces.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About Aurea',
                    'title' => 'Questions about <em>the house.</em>',
                    'body' => 'Four things clients ask about who we are and how we work.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Where is the jewellery made?', 'In Bengaluru, at one bench. The boutiques sell and fit; they do not make.'],
                        ['Who owns the house?', 'The founder and the gemmologist, who have worked together since 2008.'],
                        ['Can I meet the maker?', 'At a private viewing, yes. Appointments can be arranged around the bench schedule.'],
                        ['Do you repair older pieces?', 'Yes, including pieces bought before there was a ledger, where the work allows.'],
                    ],
                ],
            ];
        case 'services':
            return [
                'compare' => [
                    'eyebrow' => 'Service, in plain terms',
                    'title' => 'What is free, <em>and what is not.</em>',
                    'body' => 'Most jewellery care is either free or badly explained. Here is the whole list, without a service plan.',
                    'head' => ['Service', 'A typical shop', 'Aurea'],
                    'rows' => [
                        ['Inspection', 'Charged after a year', 'Free for the life of the piece'],
                        ['First resize', 'A new repair charge', 'Complimentary within a year'],
                        ['Polish', 'Priced per piece', 'Free within two years, then modest'],
                        ['Stone tightening', 'Not listed', 'Free when the stone was set by us'],
                    ],
                    'note' => 'Work that needs a new stone or a rebuild is quoted before anything begins.',
                ],
                'rings' => [
                    'eyebrow' => 'The service desk',
                    'title' => 'A year of <em>care, counted.</em>',
                    'body' => 'A summary of what the desk handled last year, and how quickly.',
                    'items' => [
                        [64, 'Pieces serviced', 'Cleaned, checked or resized.'],
                        [92, 'Within a week', 'Most work is returned inside seven days.'],
                        [100, 'Quoted first', 'No work begins without an agreed price.'],
                        [0, 'Lost while in care', 'No piece has ever left the ledger.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'What we do',
                    'title' => 'Five services, <em>one desk.</em>',
                    'link' => ['Book a service', page_url('shop')],
                    'items' => [
                        ['Inspection', 'Prongs, clasps and settings checked under the loupe.', page_url('shop')],
                        ['Resizing', 'Rings and bangles adjusted at the bench.', page_url('shop')],
                        ['Polishing', 'A light polish that restores finish without thinning metal.', page_url('shop')],
                        ['Restringing', 'Chains rebuilt, clasps replaced, stones re-seated.', page_url('shop')],
                        ['Heirloom work', 'Older pieces assessed before anything is touched.', page_url('shop')],
                    ],
                ],
                'statement' => [
                    'eyebrow' => 'On repair',
                    'title' => 'Care is <em>part of the price.</em>',
                    'body' => 'A piece should not need a subscription to stay wearable. Basic care sits inside what you already paid, and the bench keeps the record to prove it.',
                    'items' => [
                        ['On inspections', 'Every Aurea piece, whenever you bring it in.'],
                        ['On parts', 'A replacement clasp is charged at cost, not as a service.'],
                        ['On older work', 'If we made it, we can usually repair it.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'How the desk works',
                    'items' => [
                        ['Booked, not queued', 'Bring a piece by appointment so a bench hand is free.'],
                        ['Quoted first', 'A written estimate before any work starts.'],
                        ['Recorded', 'Each service is added to the piece ledger entry.'],
                        ['Insured in transit', 'Postal service is tracked and covered both ways.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'Sending a piece',
                    'title' => 'From your hand <em>to the bench.</em>',
                    'body' => 'Service by post is deliberately slow and deliberately careful. Nothing travels without a record.',
                    'link' => ['Book a service', page_url('shop')],
                    'items' => [
                        ['Write first', 'Describe the piece and the problem; the desk replies with a plan.'],
                        ['Pack and send', 'An insured, tracked parcel, in the original box if you have it.'],
                        ['Assess and quote', 'The bench inspects and quotes before any work begins.'],
                        ['Return, recorded', 'Serviced, re-boxed and added to the ledger, insured home.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'After a service',
                    'title' => 'Notes from <em>the desk.</em>',
                    'items' => [
                        ['A prong had lifted on my mother\'s ring. They fixed it and did not try to sell me a new setting.', 'Latha Krishnan', 'Client since 2015'],
                        ['The service note was added to my online record. I could see the date the polish was done.', 'Deepa Nambiar', 'Client, Kochi'],
                        ['They refused to re-polish a piece because it would have thinned an engraving. That is care.', 'Suresh Babu', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Before you send',
                    'title' => 'Four small <em>preparations.</em>',
                    'link' => ['Read shipping and returns', page_url('shop')],
                    'items' => [
                        ['cert', 'Find the record', 'The ledger number speeds everything up.'],
                        ['box', 'Pack it well', 'Original box and pouch, then an outer parcel.'],
                        ['hand', 'Insure the parcel', 'Tracked and insured, both directions.'],
                        ['clock', 'Allow a week', 'Most services are returned within seven days.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About care',
                    'title' => 'Service questions, <em>answered.</em>',
                    'body' => 'Four practical questions about repair, polish and posting a piece.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['What does a service cost?', 'Inspection is free; work is quoted before it begins. A first resize is complimentary within a year.'],
                        ['Can you repair a piece you did not make?', 'Usually, yes. The desk will assess it and say plainly if the work is unwise.'],
                        ['How long does it take?', 'Most work is returned within seven working days. Stone matching can take longer.'],
                        ['Is the parcel insured?', 'Yes, both ways, when sent through the atelier\'s service route.'],
                    ],
                ],
            ];
        case 'gifting':
            return [
                'tiers' => [
                    'eyebrow' => 'For giving',
                    'title' => 'Three ways <em>to give gold.</em>',
                    'body' => 'Jewellery is a hard gift to get right. These three routes keep the choice with the person who will wear it.',
                    'items' => [
                        ['The piece itself', 'Choose it for them', 'Wrapped by hand', ['Gift note written at the bench', 'No price enclosed', 'Exchange within fifteen days'], ['Shop gifts', page_url('shop')]],
                        ['A reservation', 'Let them choose', 'Held for a viewing', ['Booked in their city', 'Three pieces laid out', 'No pressure to buy'], ['Book a viewing', page_url('shop')]],
                        ['A commission', 'Make it theirs', 'Six to eight weeks', ['Drawn around them', 'A stone chosen together', 'A record in their name'], ['Begin a commission', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'Gift notes',
                    'title' => 'What people <em>give most.</em>',
                    'body' => 'A summary of the gifting shelf, by the reasons people give.',
                    'items' => [
                        [38, 'Weddings', 'Suites and single statement pieces.'],
                        [27, 'Anniversaries', 'Diamond and everyday gold.'],
                        [21, 'First gifts', 'Studs, slim chains and bangles.'],
                        [14, 'Heirlooms', 'Pieces meant to be passed on.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'A gifting order',
                    'title' => 'Five steps, <em>quietly done.</em>',
                    'link' => ['Shop the catalogue', page_url('shop')],
                    'items' => [
                        ['Think of the wearer', 'What they already wear is a better guide than what they say.', page_url('shop')],
                        ['Choose the weight', 'A diamond stud for a first gift, a suite for a milestone.', page_url('shop', ['cat' => 'earrings'])],
                        ['Confirm the size', 'A bangle or ring size is easy to borrow from their drawer.', page_url('shop')],
                        ['Add a note', 'Written by hand at the bench, with no price inside.', page_url('shop')],
                        ['Keep the exchange', 'Fifteen days, in case the guess needs correcting.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['For a wedding', 'A suite, given together', ['Necklace, earrings and bangles', 'Balanced in one sitting', 'Recorded for the bride'], ['Shop bridal', page_url('shop', ['cat' => 'bridal'])]],
                    'right' => ['For a first', 'A small, lasting piece', ['Studs and slim chains', 'Everyday diamonds', 'Wrapped and exchangeable'], ['Shop everyday', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On gifting',
                    'title' => 'Give something <em>they can keep.</em>',
                    'body' => 'The best jewellery gift is not a surprise piece they would never choose. It is a considered one, with an honest route back if the guess is wrong.',
                    'items' => [
                        ['On guessing', 'An exchange is part of the gift, not an admission of failure.'],
                        ['On notes', 'A written card carries more than a printed slip.'],
                        ['On value', 'The certificate travels with the gift, whoever opens it.'],
                    ],
                    'tone' => 'paper',
                ],
                'sizes' => [
                    'eyebrow' => 'Guessing the size',
                    'title' => 'Borrow a measurement, <em>not the piece.</em>',
                    'body' => 'A ring or bangle can be exchanged, but a size that fits on the day is better. Use these ranges as a guide.',
                    'units' => ['Millimetres', 'Indian sizes', 'Inches'],
                    'head' => ['Gift', 'Common size', 'How to check', 'If wrong'],
                    'rows' => [
                        ['Ring', '12', 'Borrow a ring they wear on the same finger', 'Free first resize'],
                        ['Bangle', '2.6', 'Measure the inner diameter of one they own', 'Exchangeable'],
                        ['Chain', '42 cm', 'A collar length suits most necklines', 'Length changed at the bench'],
                        ['Earrings', 'Stud', 'No size needed; choose a backing they like', 'Exchangeable'],
                    ],
                    'note' => 'A gift receipt is included by default, with no prices shown.',
                    'link' => ['Ask the atelier', page_url('shop')],
                ],
                'process' => [
                    'eyebrow' => 'The gift route',
                    'title' => 'From choice <em>to ribbon.</em>',
                    'body' => 'Gifting changes three things at the atelier: the note, the wrapping and the receipt. The piece is made the same way.',
                    'link' => ['Add a gift note', page_url('shop')],
                    'items' => [
                        ['Choose the piece', 'The atelier can lay out three options if you are unsure.'],
                        ['Write the note', 'A sentence in your hand, copied onto atelier card.'],
                        ['Wrap it', 'Hand-tied ribbon, a discreet outer box, no price slip.'],
                        ['Send it', 'Insured and signed for, or held for collection in a boutique.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'Gifts received',
                    'title' => 'What was said <em>afterwards.</em>',
                    'items' => [
                        ['The note was in his handwriting. I kept it in the box with the earrings.', 'Nithya Raghavan', 'Gift recipient, 2022'],
                        ['My daughter chose her own bangle from a tray of three. Far better than a surprise she would have pretended to like.', 'Prakash Menon', 'Gifting client, Bengaluru'],
                        ['The gift receipt made it easy to change the chain length without anyone feeling awkward.', 'Alka Singh', 'Client, Delhi'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Once it is given',
                    'title' => 'Four notes <em>for the recipient.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['cert', 'Keep the certificate', 'It belongs to the piece, not the buyer.'],
                        ['box', 'Keep the box', 'The atelier box is designed for storage.'],
                        ['hand', 'Exchange early', 'Fifteen days is enough to be sure of the fit.'],
                        ['clock', 'Register the piece', 'An account records the ledger number for later service.'],
                    ],
                ],
            ];
        case 'bespoke':
            return [
                'tiers' => [
                    'eyebrow' => 'Commission routes',
                    'title' => 'Three ways <em>to begin a piece.</em>',
                    'body' => 'A commission can start from a stone, a drawing, or a piece you already own and want reworked.',
                    'items' => [
                        ['From a stone', 'The classic route', 'Six to eight weeks', ['Bring or choose a loose stone', 'A drawing before metal is cut', 'One maker throughout'], ['Bring a stone', page_url('shop')]],
                        ['From a drawing', 'A sketch or a reference', 'Eight to ten weeks', ['Bring an idea, not a copy', 'Wax models for approval', 'Two fittings'], ['Send a sketch', page_url('shop')]],
                        ['Rework', 'An heirloom, remade', 'Assessed first', ['The original is photographed', 'Stones are re-certified', 'A record of both pieces'], ['Ask about reworking', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'The bench',
                    'title' => 'Where the weeks <em>actually go.</em>',
                    'body' => 'Most commissions are decided in a week and made over two months. The split is honest.',
                    'items' => [
                        [15, 'Drawing', 'Decisions with you and the gemmologist.'],
                        [25, 'Wax and cast', 'Models, fittings and one recast if needed.'],
                        [45, 'Setting', 'The longest stage; stones are set one at a time.'],
                        [15, 'Finish and record', 'Filing, polishing, hallmark and ledger.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'The commission',
                    'title' => 'Five decisions <em>you will make.</em>',
                    'link' => ['Begin a commission', page_url('shop')],
                    'items' => [
                        ['The stone', 'Loose, certified, and shown in daylight before you commit.', page_url('shop')],
                        ['The setting', 'How metal meets stone; the drawing settles it.', page_url('shop')],
                        ['The proportion', 'How it sits on your hand, neck or ear.', page_url('shop')],
                        ['The finish', 'Yellow, white or rose; matte or polished.', page_url('shop')],
                        ['The record', 'The name and number written into the ledger.', page_url('account')],
                    ],
                ],
                'duo' => [
                    'left' => ['What you bring', 'A stone, a sketch, a memory', ['An heirloom to remake', 'A stone bought elsewhere', 'A drawing on the back of an envelope'], ['Ask about a stone', page_url('shop')]],
                    'right' => ['What we bring', 'A drawing, a wax, a bench', ['A gemmologist at every fitting', 'One maker throughout', 'A numbered record at the end'], ['Read bench records', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On commissions',
                    'title' => 'A drawing is <em>a promise.</em>',
                    'body' => 'No metal is cut until you have seen the proportion in wax on the body it is meant for. That single rule prevents most disappointment.',
                    'items' => [
                        ['On approval', 'You see the wax before the cast. Changes are expected, not tolerated.'],
                        ['On stones', 'Any stone we source is certified and returnable before setting.'],
                        ['On time', 'The bench quotes weeks, not dates, and writes to you if a stage slips.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'True of a commission',
                    'items' => [
                        ['One maker', 'The hand that draws your piece sets it.'],
                        ['Certified stone', 'Every sourced stone carries papers before it is set.'],
                        ['Two fittings', 'Wax on the body, and a final check before polish.'],
                        ['One record', 'Drawing, stone papers and service history in one file.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'The route',
                    'title' => 'From a conversation <em>to a box.</em>',
                    'body' => 'A commission is a sequence of small approvals. Nothing moves to the next stage until you say so.',
                    'link' => ['Book the first conversation', page_url('shop')],
                    'items' => [
                        ['Talk and draw', 'An hour with the gemmologist; a pencil drawing follows.'],
                        ['Wax and fit', 'A model is made and worn before the metal is cut.'],
                        ['Set and finish', 'Stones set one at a time, then filed and polished.'],
                        ['Number and deliver', 'Hallmark, certificate, ledger, box, insured delivery.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'Commissions, in their words',
                    'title' => 'What it feels like <em>to have made one.</em>',
                    'items' => [
                        ['They drew the setting three times because I kept changing my mind. Nobody sighed.', 'Ananya Bhat', 'Commission, 2023'],
                        ['My grandmother\'s stones were re-cut and set into two pendants, one for each cousin. Both records name her.', 'Rohan Nair', 'Heirloom commission'],
                        ['The wax fitting is the reason the ring sits flat on my finger. I would never have known to ask for that.', 'Farida Sheikh', 'Client, Mumbai'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'After the commission',
                    'title' => 'A made piece <em>is still serviceable.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['cert', 'Keep the drawing', 'The original pencil is yours, and useful for later changes.'],
                        ['clock', 'A yearly check', 'Commissions are inspected free for life.'],
                        ['box', 'Keep the wax', 'The model is returned with the piece where possible.'],
                        ['hand', 'Write to the maker', 'The bench keeps the file open for future work.'],
                    ],
                ],
            ];
        case 'visit':
            return [
                'compare' => [
                    'eyebrow' => 'A viewing',
                    'title' => 'An hour, <em>not a queue.</em>',
                    'body' => 'A boutique visit is booked so a gemmologist can sit with you. It is not a counter ticket and a queue.',
                    'head' => ['Consideration', 'A walk-in', 'A booked viewing'],
                    'rows' => [
                        ['Time', 'Whenever a counter frees up', 'An hour, held for you'],
                        ['Who helps', 'Whichever staff member is free', 'A gemmologist, briefed in advance'],
                        ['What is ready', 'Whatever is in the case', 'Pieces drawn from stock for you'],
                        ['Pressure', 'Sales targets', 'No commission, no targets'],
                    ],
                    'note' => 'Bring a saree or a neckline; proportion is easier to judge against cloth.',
                ],
                'tiers' => [
                    'eyebrow' => 'Three cities',
                    'title' => 'Choose <em>your room.</em>',
                    'body' => 'Each boutique keeps a small stock and a private room. The bench remains in Bengaluru.',
                    'items' => [
                        ['Bengaluru', 'The house bench', 'Tuesday to Sunday, 11 am to 7 pm', ['The full catalogue and the drawer', 'Bridal room and private fittings', 'The workshop is upstairs'], ['Book Bengaluru', page_url('shop')]],
                        ['Mumbai', 'Bandra West', 'Monday to Sunday, 10:30 am to 8 pm', ['Diamond and everyday stock', 'Private viewing room', 'Video appointments'], ['Book Mumbai', page_url('shop')]],
                        ['Hyderabad', 'Banjara Hills', 'Monday to Sunday, 11 am to 8 pm', ['Bridal and polki pieces', 'Private viewing room', 'Valet parking'], ['Book Hyderabad', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'Visits, in numbers',
                    'title' => 'What an hour <em>holds.</em>',
                    'body' => 'A private viewing is paced around the decisions you actually need to make.',
                    'items' => [
                        [60, 'Minutes held', 'Longer for bridal suites, by request.'],
                        [12, 'Pieces prepared', 'Drawn from stock around your brief.'],
                        [1, 'Gemmologist', 'With you for the whole hour.'],
                        [0, 'Obligation', 'Walk out without buying; it is normal.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Planning the hour',
                    'title' => 'Five things <em>to bring.</em>',
                    'link' => ['Book a viewing', page_url('shop')],
                    'items' => [
                        ['The other pieces', 'What you already wear, so the new piece sits with it.', page_url('shop')],
                        ['The neckline', 'A saree or blouse makes proportion obvious.', page_url('shop', ['cat' => 'bridal'])],
                        ['A size', 'A ring or bangle that fits, borrowed from the drawer.', page_url('shop')],
                        ['A photograph', 'Of the occasion or the outfit, if relevant.', page_url('shop')],
                        ['Questions', 'Write them down; the hour goes quickly.', page_url('shop')],
                    ],
                ],
                'statement' => [
                    'eyebrow' => 'On viewings',
                    'title' => 'The room is <em>the service.</em>',
                    'body' => 'A quiet room, daylight lamps and a gemmologist who is not selling on commission. That is the whole design of a viewing.',
                    'items' => [
                        ['On light', 'Fixtures match daylight so the stones look the same outside.'],
                        ['On stock', 'Each boutique holds a curated tray, not the entire catalogue.'],
                        ['On time', 'The hour is yours; the next appointment starts after you leave.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'In every boutique',
                    'items' => [
                        ['Booked hours', 'An appointment holds the room and a gemmologist.'],
                        ['Daylight', 'Colour-checked lamps, so stones do not flatter indoors.'],
                        ['Private room', 'A separate room for bridal fittings and heirloom work.'],
                        ['No commission', 'The person helping you is not paid on the sale.'],
                    ],
                ],
                'quotes' => [
                    'eyebrow' => 'After a visit',
                    'title' => 'Notes from <em>the room.</em>',
                    'items' => [
                        ['We spent forty minutes on three necklaces and nobody mentioned the price until I asked.', 'Sudha Rani', 'Viewing, Hyderabad'],
                        ['They laid the polki suite against my mother\'s saree. The decision took five minutes after that.', 'Aishwarya Hegde', 'Bridal client, Bengaluru'],
                        ['I came to look and left with nothing. They told me to come back after the wedding. I did.', 'Nitin Kapoor', 'Client, Mumbai'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'On the day',
                    'title' => 'Four small <em>courtesies.</em>',
                    'link' => ['Contact the boutiques', page_url('shop')],
                    'items' => [
                        ['clock', 'Come early', 'Arrive ten minutes before so the hour is yours entirely.'],
                        ['hand', 'Bring company', 'One person is easier than four for a clear decision.'],
                        ['leaf', 'Parking', 'Bengaluru and Hyderabad have valet; Mumbai has paid parking nearby.'],
                        ['box', 'Collection', 'Pieces can be held for boutique collection after purchase.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'Before you visit',
                    'title' => 'Viewing questions, <em>answered.</em>',
                    'body' => 'Four things to know before booking an hour at a boutique.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Do I need an appointment?', 'Recommended, yes. Walk-ins are seen where possible, but the private room and the gemmologist are booked first.'],
                        ['Can I bring my own jewellery?', 'Yes. Bring pieces to match against, and any heirloom you want assessed.'],
                        ['Is there parking?', 'Valet in Bengaluru and Hyderabad; paid parking near the Mumbai boutique.'],
                        ['Can I buy on the day?', 'Yes, and a piece can be collected later once sized and boxed.'],
                    ],
                ],
            ];
        case 'contact':
            return [
                'compare' => [
                    'eyebrow' => 'Reaching us',
                    'title' => 'A person, <em>not a queue.</em>',
                    'body' => 'There is no chatbot on this page and no ticket number. A member of the house reads what you write.',
                    'head' => ['Consideration', 'A support desk', 'The atelier'],
                    'rows' => [
                        ['Who replies', 'A queue and a bot', 'A named member of the house'],
                        ['Reply time', 'Two working days', 'The same working day, usually'],
                        ['Channel', 'A portal login', 'Plain email or telephone'],
                        ['Continuity', 'A new agent each time', 'The same person keeps your thread'],
                    ],
                    'note' => 'For appointments, include a preferred city and two time windows.',
                ],
                'tiers' => [
                    'eyebrow' => 'How to write',
                    'title' => 'Three ways <em>to reach the house.</em>',
                    'body' => 'Choose the route that matches the urgency. A person answers all three.',
                    'items' => [
                        ['By mail', 'The atelier desk', 'Same working day', ['Order and sizing questions', 'Service bookings', 'Heirloom assessments'], ['Write a message', page_url('shop')]],
                        ['By telephone', 'Bengaluru, Mumbai, Hyderabad', 'During boutique hours', ['Directions and parking', 'Same-day availability', 'Collection arrangements'], ['See numbers', page_url('shop')]],
                        ['In person', 'A booked hour', 'Private room', ['Bridal fittings', 'Stone selection', 'Commission drawings'], ['Book a viewing', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'The desk',
                    'title' => 'How messages <em>are handled.</em>',
                    'body' => 'A short account of last month at the desk, kept as honestly as the ledger.',
                    'items' => [
                        [100, 'Read same day', 'Messages are opened by a person, not triaged.'],
                        [86, 'Answered same day', 'The rest by the next working day.'],
                        [3, 'People on the desk', 'Each keeps their own threads.'],
                        [0, 'Automated replies', 'No auto-responder, no chatbot.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'A useful message',
                    'title' => 'Five things <em>to include.</em>',
                    'link' => ['Read the questions page', page_url('shop')],
                    'items' => [
                        ['The piece or order', 'A ledger or order number saves a round trip.', page_url('account')],
                        ['The city', 'So the right boutique replies.', page_url('shop')],
                        ['The occasion', 'A date changes what is possible.', page_url('shop')],
                        ['The size', 'A measurement or a size you already wear.', page_url('shop')],
                        ['Two time windows', 'For a viewing or a call.', page_url('shop')],
                    ],
                ],
                'statement' => [
                    'eyebrow' => 'On correspondence',
                    'title' => 'Write plainly, <em>we will too.</em>',
                    'body' => 'The house answers in the same register it writes its journal: no scripts, no pressure and no pretending a piece is available when it is not.',
                    'items' => [
                        ['On reply', 'The same person stays with your thread until it is closed.'],
                        ['On bad news', 'If a stone cannot be matched, you hear it from us first.'],
                        ['On privacy', 'Your message is used to answer you and nothing else.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'True of every reply',
                    'items' => [
                        ['A name', 'The person answering signs it.'],
                        ['A working day', 'No reply promises a time the desk cannot keep.'],
                        ['A record', 'Messages about a piece are added to its ledger entry.'],
                        ['A route', 'If we cannot help, we say who can.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'What happens after you write',
                    'title' => 'From message <em>to answer.</em>',
                    'body' => 'A short, human sequence. Most threads are closed within two exchanges.',
                    'link' => ['Write to the house', page_url('shop')],
                    'items' => [
                        ['Read and routed', 'A person opens it and sends it to the right desk.'],
                        ['Checked against the ledger', 'Order or piece numbers are looked up, not guessed.'],
                        ['Answered in writing', 'A clear reply, including what we cannot do.'],
                        ['Filed', 'The exchange is attached to your piece record.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'Before writing',
                    'title' => 'Four things <em>that speed a reply.</em>',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['cert', 'The certificate number', 'It identifies a stone instantly.'],
                        ['hand', 'The order number', 'Faster than a name and a date.'],
                        ['clock', 'The occasion date', 'So the desk can say whether it is possible.'],
                        ['box', 'A photograph', 'For a service query, one picture saves three mails.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About writing',
                    'title' => 'Contact questions, <em>answered.</em>',
                    'body' => 'Four practical notes before sending a message.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['How quickly will I hear back?', 'Most messages are answered the same working day; the rest by the next.'],
                        ['Can I change an order by mail?', 'Yes, before dispatch. Include the order number and the exact change.'],
                        ['Do you answer WhatsApp?', 'The boutiques do, during hours. Long queries are better by mail so they can be attached to your record.'],
                        ['Can I book a viewing by mail?', 'Yes. Send a city, an occasion and two time windows and the boutique will confirm.'],
                    ],
                ],
            ];
        case 'faq':
            return [
                'compare' => [
                    'eyebrow' => 'Reading an answer',
                    'title' => 'A short answer <em>is a fair answer.</em>',
                    'body' => 'Where the answer is complicated, we say so and point to the page that explains it. Where it is simple, we do not pad it.',
                    'head' => ['Question type', 'A usual answer', 'Here'],
                    'rows' => [
                        ['Sizing', '"See our size chart"', 'The measurement and the fit note'],
                        ['Hallmarking', '"Certified gold"', 'Where the mark is struck and what it reads'],
                        ['Returns', '"Subject to conditions"', 'Fifteen days, in original condition'],
                        ['Delivery', '"Varies by location"', 'Three to five working days, insured'],
                    ],
                    'note' => 'If an answer here is unclear, that is a fault on our side. Write and it will be rewritten.',
                ],
                'tiers' => [
                    'eyebrow' => 'Before buying',
                    'title' => 'Three questions <em>worth asking.</em>',
                    'body' => 'If you are new to the house, these three settle most of the uncertainty.',
                    'items' => [
                        ['Is it really hallmarked?', 'Yes', 'BIS struck into the metal', ['IGI papers for larger stones', 'A ledger number on every piece', 'A written record of the maker'], ['Read the standards', page_url('shop')]],
                        ['Can it be resized?', 'Usually', 'First resize free', ['Rings and bangles at the bench', 'Chain lengths changed', 'Hinged pieces are not resized'], ['Ask about sizing', page_url('shop')]],
                        ['What if it does not suit?', 'Return it', 'Fifteen days', ['Original condition', 'Insured return', 'Exchange or refund'], ['Read returns', page_url('shop')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'The questions page',
                    'title' => 'What people <em>ask most.</em>',
                    'body' => 'A rough split of last month\'s questions, so the most common answers can be written first.',
                    'items' => [
                        [36, 'Sizing and fit', 'Rings, bangles and chain lengths.'],
                        [28, 'Delivery and returns', 'Times, insurance and exchange.'],
                        [22, 'Stones and certificates', 'Grades, papers and matching.'],
                        [14, 'Service and repair', 'Polish, prongs and heirlooms.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'The four shelves',
                    'title' => 'Answers, <em>by subject.</em>',
                    'link' => ['Ask something else', page_url('shop')],
                    'items' => [
                        ['Buying', 'Stock, sizes, reservations and certificates.', page_url('shop')],
                        ['Delivery', 'Insured post, timings and signatures.', page_url('shop')],
                        ['Returns', 'Fifteen days and what counts as original condition.', page_url('shop')],
                        ['Care', 'Polish, prongs, resizing and heirloom work.', page_url('shop')],
                        ['Privacy', 'What is stored and what is never shared.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['Answered here', 'The common questions', ['Sizing and fit', 'Delivery and returns', 'Certificates'], ['Read below', page_url('shop')]],
                    'right' => ['Answered by a person', 'Anything not here', ['Commissions and heirlooms', 'Order changes', 'Viewings and stock'], ['Write to the atelier', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On clarity',
                    'title' => 'No answer is <em>better than a vague one.</em>',
                    'body' => 'Where the house cannot give a firm answer, the page says why. A vague answer costs more time than an honest one.',
                    'items' => [
                        ['On caveats', 'If a policy has an exception, the exception is stated with it.'],
                        ['On updates', 'Answers are dated when they change.'],
                        ['On corrections', 'If we were wrong, the correction is visible.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'How answers are kept',
                    'items' => [
                        ['Written by the desk', 'The people who actually handle the work.'],
                        ['Checked by the bench', 'Nothing about making is answered from memory.'],
                        ['Dated on change', 'An updated answer shows the date it changed.'],
                        ['Open to challenge', 'If an answer is wrong, write and it will be corrected.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'If your question is new',
                    'title' => 'From question <em>to page.</em>',
                    'body' => 'Good questions become answers here. The desk keeps a list of what people ask that the site does not yet say.',
                    'link' => ['Send a question', page_url('shop')],
                    'items' => [
                        ['You write', 'No form categories, just a message.'],
                        ['The desk answers', 'Usually the same working day.'],
                        ['The bench is asked', 'Anything about making is checked before replying.'],
                        ['The page is updated', 'Recurring questions are added here with a date.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'Answers about care',
                    'title' => 'Four that come <em>up often.</em>',
                    'link' => ['Book a service', page_url('shop')],
                    'items' => [
                        ['leaf', 'Can I wear it daily?', 'Yes. Take pieces off for perfume, swimming and gardening.'],
                        ['clock', 'How often to polish?', 'A soft cloth weekly; a bench polish every two years.'],
                        ['loupe', 'A stone feels loose', 'Stop wearing it and book an inspection; it is usually a simple re-tighten.'],
                        ['box', 'Can you replace a box?', 'Yes, the atelier supplies a new box and pouch at cost.'],
                    ],
                ],
            ];
        case 'shipping-returns':
            return [
                'compare' => [
                    'eyebrow' => 'Delivery, stated plainly',
                    'title' => 'What arrives, <em>and how.</em>',
                    'body' => 'Every parcel leaves the bench sealed, insured and tracked. There are no delivery tiers to choose from because there is only one way we are willing to send jewellery.',
                    'head' => ['Detail', 'A usual shop', 'Aurea'],
                    'rows' => [
                        ['Carrier', 'A standard courier', 'An insured, signature-required service'],
                        ['Packaging', 'A padded envelope', 'A sealed atelier box inside an outer parcel'],
                        ['Cost', 'Charged at checkout', 'Included in the price'],
                        ['Tracking', 'A number to chase', 'A link in your account and a person to write to'],
                    ],
                    'note' => 'Someone must sign for the parcel. If nobody is home, the courier will attempt again.',
                ],
                'tiers' => [
                    'eyebrow' => 'Three routes',
                    'title' => 'How it <em>reaches you.</em>',
                    'body' => 'Choose delivery, boutique collection or a return. Each has its own timing.',
                    'items' => [
                        ['Delivery', 'To your door', '3–5 working days', ['Insured and tracked', 'Signature required', 'Included in the price'], ['Shop the catalogue', page_url('shop')]],
                        ['Collection', 'From a boutique', 'Ready in two days', ['Bengaluru, Mumbai or Hyderabad', 'Fitted at the counter', 'Held for seven days'], ['Choose a boutique', page_url('shop')]],
                        ['Return', 'Back to the bench', 'Fifteen days', ['Original condition', 'Insured return', 'Refund or exchange'], ['Start a return', page_url('shop')]],
                    ],
                ],
                'index' => [
                    'eyebrow' => 'A return, in order',
                    'title' => 'Five steps <em>to send it back.</em>',
                    'link' => ['Write to the desk', page_url('shop')],
                    'items' => [
                        ['Write within fifteen days', 'A short note with the order number is enough.', page_url('shop')],
                        ['Keep it unworn', 'Original condition, with the certificate and box.', page_url('shop')],
                        ['Pack it as it came', 'Atelier box, pouch and papers, then the outer parcel.', page_url('shop')],
                        ['Send it insured', 'The desk arranges a tracked collection.', page_url('shop')],
                        ['Wait for the record', 'Refund or exchange is confirmed once the bench checks it.', page_url('account')],
                    ],
                ],
                'duo' => [
                    'left' => ['What we send', 'Every parcel contains', ['The piece, numbered', 'Certificate and care card', 'The atelier box and pouch'], ['Read about the box', page_url('shop')]],
                    'right' => ['What you send back', 'For a smooth return', ['The piece, unworn', 'Certificate and box', 'A note with the order number'], ['Start a return', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On returns',
                    'title' => 'Fifteen days <em>is enough.</em>',
                    'body' => 'A return is not a failure. It is the reason a first-time buyer can choose confidently from a photograph.',
                    'items' => [
                        ['On condition', 'Unworn, with papers and box. A tried-on ring is still returnable.'],
                        ['On refunds', 'To the original payment route, once the bench confirms the piece.'],
                        ['On exceptions', 'Engraved, resized and commissioned pieces are made for you and cannot be returned.'],
                    ],
                    'tone' => 'paper',
                ],
                'process' => [
                    'eyebrow' => 'From door to refund',
                    'title' => 'The return, <em>step by step.</em>',
                    'body' => 'A slow, recorded process, because the piece is valuable in both directions.',
                    'link' => ['Start a return', page_url('shop')],
                    'items' => [
                        ['Tell the desk', 'Within fifteen days of arrival, with the order number.'],
                        ['Pack and collect', 'The desk arranges an insured, tracked collection.'],
                        ['Bench check', 'The piece is inspected against its ledger record.'],
                        ['Refund or exchange', 'Confirmed by mail, then processed within five working days.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From the ledger',
                    'title' => 'Returns, <em>handled well.</em>',
                    'items' => [
                        ['The ring was too small. They collected it on Tuesday and the right size arrived on Friday.', 'Ira Saxena', 'Client, Jaipur'],
                        ['I returned a chain I had bought in a hurry. No questions, no restocking fee, no lecture.', 'Sameer Kulkarni', 'Client since 2021'],
                        ['The refund came before I had to ask, with a note saying the bench had checked the clasp.', 'Nalini Prasad', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Before you return',
                    'title' => 'Four things <em>to keep together.</em>',
                    'link' => ['Care services', page_url('shop')],
                    'items' => [
                        ['cert', 'The certificate', 'The return is checked against it.'],
                        ['box', 'The box and pouch', 'They protect the piece in transit.'],
                        ['hand', 'The order number', 'Quicker than a name and a date.'],
                        ['clock', 'The date it arrived', 'The fifteen days start then, not at dispatch.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About delivery',
                    'title' => 'Post and returns, <em>answered.</em>',
                    'body' => 'Four questions about what happens between the bench and your door.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['How long does delivery take?', 'Three to five working days in India. Made-to-order pieces take longer, and the bench writes with a date.'],
                        ['Is delivery really included?', 'Yes. Insurance is part of the price, with no checkout surcharge.'],
                        ['Can someone else sign?', 'Anyone at the address can sign, but the courier will ask for identification.'],
                        ['What cannot be returned?', 'Engraved, resized and commissioned pieces, since they are made for you alone.'],
                    ],
                ],
            ];
        case 'privacy-policy':
            return [
                'compare' => [
                    'eyebrow' => 'Your details',
                    'title' => 'What we hold, <em>and what we never do.</em>',
                    'body' => 'A short policy in plain language. If something here is unclear, the atelier will explain it by mail.',
                    'head' => ['Detail', 'A usual site', 'Aurea'],
                    'rows' => [
                        ['What is stored', 'Everything a tracker can collect', 'Only what an order or account needs'],
                        ['Who sees it', 'Advertisers and partners', 'The desk and the bench, nobody else'],
                        ['Retention', 'Indefinitely', 'For as long as the ledger serves you'],
                        ['Selling', 'Common practice', 'Never, in any form'],
                    ],
                    'note' => 'All client records are kept in strict confidentiality within the Aurea atelier ledger.',
                ],
                'tiers' => [
                    'eyebrow' => 'Three kinds of data',
                    'title' => 'Account, order <em>and message.</em>',
                    'body' => 'Each has a different purpose and a different lifespan.',
                    'items' => [
                        ['Account', 'To keep your record', 'While you hold an account', ['Name and contact details', 'Saved pieces and sizes', 'Order history'], ['Open your account', page_url('account')]],
                        ['Order', 'To make and send the piece', 'As long as the ledger stands', ['Delivery address', 'Sizing notes', 'Certificate numbers'], ['Read order policy', page_url('tracking')]],
                        ['Message', 'To answer you', 'Attached to the piece record', ['What you write to the desk', 'Any attachments', 'The reply thread'], ['Write to the desk', page_url('shop')]],
                    ],
                ],
                'index' => [
                    'eyebrow' => 'In short',
                    'title' => 'Five commitments <em>we keep.</em>',
                    'link' => ['Read the full terms', page_url('shop')],
                    'items' => [
                        ['No selling', 'Your details are never sold, rented or traded.', page_url('shop')],
                        ['No advertising trackers', 'This site sets no third-party marketing cookies.', page_url('shop')],
                        ['No unnecessary fields', 'If a field is not needed to serve you, it is not asked for.', page_url('shop')],
                        ['Correction on request', 'Write and the record is corrected, not debated.', page_url('shop')],
                        ['Deletion', 'Close the account and the personal details are removed; ledger numbers remain.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['What we hold', 'The minimum', ['Account details you give', 'Orders and service notes', 'Messages about a piece'], ['Open your account', page_url('account')]],
                    'right' => ['What we do not', 'The rest', ['Sell or share data', 'Run ad trackers', 'Store card details'], ['Read the terms', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'Our position',
                    'title' => 'Privacy is <em>a house rule.</em>',
                    'body' => 'A client tells us a size, a date and an occasion. That is trust, not inventory. We treat it the same way we treat a stone left for setting.',
                    'items' => [
                        ['On surprise', 'No data practice should appear in a policy that surprises you.'],
                        ['On children', 'The house sells to adults; accounts for minors are not accepted.'],
                        ['On breaches', 'If a record is exposed, affected clients hear it from us directly.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'The policy, guaranteed',
                    'items' => [
                        ['Minimum', 'Only fields an order or account needs.'],
                        ['Private', 'No sharing with advertisers, ever.'],
                        ['Traceable', 'A named person owns the data at the desk.'],
                        ['Deletable', 'Personal details can be erased on request.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'Using your rights',
                    'title' => 'From request <em>to record.</em>',
                    'body' => 'Asking for a copy or a correction is straightforward and free.',
                    'link' => ['Write to the desk', page_url('shop')],
                    'items' => [
                        ['Write to the atelier', 'Say what you need: a copy, a correction or a deletion.'],
                        ['Identity is confirmed', 'A reply to the registered address, for your protection.'],
                        ['The record is updated', 'Changes are made at the desk, not by an automated tool.'],
                        ['You are told', 'A written confirmation follows, with what changed.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'Keeping yourself safe',
                    'title' => 'Four habits <em>for an account.</em>',
                    'link' => ['Open your account', page_url('account')],
                    'items' => [
                        ['hand', 'A unique password', 'Do not reuse the one from your mail account.'],
                        ['clock', 'Sign out', 'On shared devices, sign out and close the tab.'],
                        ['loupe', 'Check the address', 'Confirm the delivery address before each order.'],
                        ['mail', 'Question any request', 'The house never asks for a password by mail.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About privacy',
                    'title' => 'Data questions, <em>answered.</em>',
                    'body' => 'Four answers about what is stored and for how long.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Do you use advertising cookies?', 'No. This site sets no third-party marketing cookies, and none are planned.'],
                        ['Can I delete my account?', 'Yes. Personal details are removed; the ledger number stays for the service history of the piece.'],
                        ['Do you share delivery details?', 'Only with the insured courier, and only to complete the delivery.'],
                        ['How long do you keep messages?', 'They remain attached to the piece record so later service has context.'],
                    ],
                ],
            ];
        case 'terms':
            return [
                'compare' => [
                    'eyebrow' => 'The terms',
                    'title' => 'Plain rules, <em>plainly written.</em>',
                    'body' => 'This page exists so neither side has to guess. It is short by design and changes only when a real practice changes.',
                    'head' => ['Topic', 'A usual terms page', 'Here'],
                    'rows' => [
                        ['Length', 'A dozen screens of clauses', 'The rules that actually apply'],
                        ['Language', 'Legal jargon', 'Sentences a person can read'],
                        ['Changes', 'Silent edits', 'Dated at the foot of the page'],
                        ['Contact', 'A form', 'A named person at the desk'],
                    ],
                    'note' => 'Every order placed with Aurea is verified directly by the atelier desk before dispatch.',
                ],
                'rings' => [
                    'eyebrow' => 'What the terms cover',
                    'title' => 'Four areas, <em>four rules.</em>',
                    'body' => 'How the terms divide the relationship, marked by how often each area is used.',
                    'items' => [
                        [40, 'Orders', 'Price, availability and confirmation.'],
                        [30, 'Delivery and returns', 'Timings, insurance and exchanges.'],
                        [20, 'Care and service', 'What the house covers and what it quotes.'],
                        [10, 'Use of the site', 'Accounts, content and liability.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'The clauses',
                    'title' => 'Five rules <em>that matter.</em>',
                    'link' => ['Read shipping and returns', page_url('shop')],
                    'items' => [
                        ['Prices', 'Shown in rupees and include insured delivery within India.', page_url('shop')],
                        ['Availability', 'A piece is confirmed only once the order is recorded at the bench.', page_url('tracking')],
                        ['Returns', 'Fifteen days in original condition; engraved and resized pieces are excluded.', page_url('shop')],
                        ['Service', 'Inspection is free for the life of the piece; a first resize is free within a year.', page_url('shop')],
                        ['Content', 'Photographs and writing belong to the house and may not be reused commercially.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['What you can expect', 'From the house', ['Prices shown in full', 'Insured delivery', 'A recorded order'], ['Shop the catalogue', page_url('shop')]],
                    'right' => ['What we ask', 'From you', ['Accurate delivery details', 'A signature on arrival', 'Original condition for returns'], ['Read returns', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'Our position',
                    'title' => 'Terms should <em>not surprise.</em>',
                    'body' => 'If a rule in these terms catches a client by surprise, the rule is either badly written or badly chosen. Both are fixable.',
                    'items' => [
                        ['On clarity', 'Every clause is checked against how the desk actually works.'],
                        ['On exceptions', 'An exception is stated beside the rule, not hidden in an annexe.'],
                        ['On changes', 'The date of the last change appears at the foot of this page.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'The terms, in four lines',
                    'items' => [
                        ['Prices', 'In rupees, delivery and insurance included.'],
                        ['Returns', 'Fifteen days, original condition.'],
                        ['Service', 'Free inspection; first resize free.'],
                        ['Content', 'The house owns its photographs and writing.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'If something goes wrong',
                    'title' => 'From a problem <em>to a remedy.</em>',
                    'body' => 'A short route, because a dispute is usually a misunderstanding with a paper trail.',
                    'link' => ['Write to the desk', page_url('shop')],
                    'items' => [
                        ['Write to the desk', 'The order number and what went wrong.'],
                        ['The record is checked', 'Order, ledger and courier notes are compared.'],
                        ['A remedy is offered', 'Repair, replacement or refund, whichever fits.'],
                        ['It is confirmed in writing', 'So both sides have the same record.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'Using the site',
                    'title' => 'Four simple <em>account rules.</em>',
                    'link' => ['Open your account', page_url('account')],
                    'items' => [
                        ['hand', 'One person per account', 'Accounts are personal and not shared.'],
                        ['clock', 'Keep sessions short', 'Sign out on a shared device.'],
                        ['cert', 'Keep certificates', 'They belong to the piece and support later service.'],
                        ['mail', 'Use the real address', 'Order and service notices go there.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About the terms',
                    'title' => 'The rules, <em>explained.</em>',
                    'body' => 'Four questions about how the terms apply in practice.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Are prices fixed?', 'The price shown when an order is recorded is the price that applies to that order.'],
                        ['Can a piece be reserved?', 'The boutique can hold a piece for twenty-four hours for a viewing; an order is a separate step.'],
                        ['What about engraving?', 'Engraved pieces are made for you and cannot be returned, which is stated before the work begins.'],
                        ['How does payment work?', 'Payment on delivery allows you to inspect the sealed parcel and authenticate certificates before payment.'],
                    ],
                ],
            ];
        case 'login':
            return [
                'compare' => [
                    'eyebrow' => 'An account, or not',
                    'title' => 'Signing in is <em>optional.</em>',
                    'body' => 'You can buy without an account. Signing in keeps the record together and saves the pieces you return to.',
                    'head' => ['Consideration', 'Guest checkout', 'An account'],
                    'rows' => [
                        ['Ordering', 'Possible', 'Possible'],
                        ['Saved pieces', 'Lost when the tab closes', 'Kept until you remove them'],
                        ['Service history', 'By order number only', 'Under one client record'],
                        ['Address and sizes', 'Typed each time', 'Remembered'],
                    ],
                    'note' => 'No account is required to read the journal, browse the catalogue or book a viewing.',
                ],
                'index' => [
                    'eyebrow' => 'Inside the account',
                    'title' => 'Five things <em>kept there.</em>',
                    'link' => ['Create an account', page_url('register')],
                    'items' => [
                        ['Orders', 'Every order, its ledger number and its status.', page_url('tracking')],
                        ['Saved pieces', 'The shortlist, kept private until you remove it.', page_url('wishlist')],
                        ['Sizes', 'Ring, bangle and chain measurements, saved once.', page_url('account')],
                        ['Certificates', 'Stone papers linked to each purchase.', page_url('account')],
                        ['Service', 'Every polish, resize and inspection, dated.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['Your record', 'Orders and pieces', ['One ledger number per piece', 'Certificates attached', 'Service history in order'], ['Open the ledger', page_url('account')]],
                    'right' => ['Your shortlist', 'Saved quietly', ['Kept until you decide', 'Never shared', 'No follow-up mail'], ['Open the wishlist', page_url('wishlist')]],
                ],
                'statement' => [
                    'eyebrow' => 'On accounts',
                    'title' => 'A record, <em>not a funnel.</em>',
                    'body' => 'Creating an account does not sign you up to a newsletter, a loyalty scheme or a stream of reminders. It keeps your order history in one place.',
                    'items' => [
                        ['On mail', 'Only order and service notices unless you ask for the letter.'],
                        ['On closure', 'An account can be closed at any time; personal details are removed.'],
                        ['On security', 'Passwords are hashed; nobody at the house can read yours.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'True of an Aurea account',
                    'items' => [
                        ['Private', 'Your ledger is visible only to you and the desk.'],
                        ['Hashed', 'Passwords are stored as one-way hashes.'],
                        ['Complete', 'Orders, certificates and service notes in one place.'],
                        ['Closable', 'Personal details can be erased on request.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'Getting back in',
                    'title' => 'From lockout <em>to ledger.</em>',
                    'body' => 'If you cannot sign in, a person verifies and restores the account. There is no automatic reset link to a stranger.',
                    'link' => ['Write to the desk', page_url('shop')],
                    'items' => [
                        ['Write from your address', 'Use the email on the account so identity can be checked.'],
                        ['The desk verifies', 'Order numbers or certificate numbers confirm the record.'],
                        ['A reset is arranged', 'A temporary password is issued and must be changed.'],
                        ['The record reopens', 'Orders, saved pieces and service history return intact.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'Account holders',
                    'title' => 'Why they <em>sign in.</em>',
                    'items' => [
                        ['The service history is the useful part. I can see the date of every polish without hunting for a receipt.', 'Radhika Menon', 'Client since 2019'],
                        ['My ring size is saved, so reordering a gift takes thirty seconds instead of a phone call.', 'Tarun Bhatia', 'Client, Mumbai'],
                        ['I bought as a guest first. Signing in later pulled the old order into the record. That was a nice surprise.', 'Shalini Rao', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Keeping it safe',
                    'title' => 'Four habits <em>for a sign-in.</em>',
                    'link' => ['Read the privacy policy', page_url('shop')],
                    'items' => [
                        ['hand', 'A unique password', 'Not the one used for mail or banking.'],
                        ['clock', 'Sign out', 'Especially on a shared or boutique device.'],
                        ['loupe', 'Check the address', 'Confirm it before each order is recorded.'],
                        ['mail', 'No password by mail', 'The house will never ask for one.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About signing in',
                    'title' => 'Account questions, <em>answered.</em>',
                    'body' => 'Four practical answers about signing in and keeping a record.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Do I need an account to buy?', 'No. Guest checkout works. An account keeps the history, saved pieces and sizes together.'],
                        ['Will I be signed up to marketing?', 'No. Only order and service notices, unless you join the letter separately.'],
                        ['I forgot my password. What now?', 'Write from the account address; the desk verifies and arranges a reset.'],
                        ['Can two people share an account?', 'Accounts are personal. Sizes and saved pieces are private to one person.'],
                    ],
                ],
            ];
        case 'register':
            return [
                'tiers' => [
                    'eyebrow' => 'Creating an account',
                    'title' => 'Three things <em>it gives you.</em>',
                    'body' => 'An account is free, optional and quiet. It exists to keep the details of your pieces together.',
                    'items' => [
                        ['The ledger', 'Orders in one place', 'Opens immediately', ['Every order and its number', 'Certificates attached', 'Status without a phone call'], ['Read about orders', page_url('tracking')]],
                        ['The shortlist', 'Saved pieces', 'Private by default', ['Keep as many as you like', 'Nothing reserved', 'Remove at any time'], ['See the wishlist', page_url('wishlist')]],
                        ['Care notes', 'Service history', 'Kept for the life of the piece', ['Polishes and resizes dated', 'Inspection reminders', 'The desk has context'], ['Read about services', page_url('shop')]],
                    ],
                ],
                'compare' => [
                    'eyebrow' => 'What we ask',
                    'title' => 'A short form, <em>and nothing more.</em>',
                    'body' => 'Name, address, email and password. Nothing about your income, your age or your preferences.',
                    'head' => ['Field', 'A usual shop', 'Here'],
                    'rows' => [
                        ['Required fields', 'A long profile', 'Four, all needed to serve you'],
                        ['Marketing opt-in', 'Ticked by default', 'Separate, and unticked'],
                        ['Phone', 'Required for marketing', 'Only used for delivery'],
                        ['Password', 'Stored as text in bad builds', 'Hashed, never readable'],
                    ],
                    'note' => 'You can close the account and have your personal details erased at any time.',
                ],
                'index' => [
                    'eyebrow' => 'Before you register',
                    'title' => 'Five things <em>worth knowing.</em>',
                    'link' => ['Read the privacy policy', page_url('shop')],
                    'items' => [
                        ['It is optional', 'Guest checkout remains available to everyone.', page_url('login')],
                        ['It is private', 'No sharing with advertisers, ever.', page_url('shop')],
                        ['It is quiet', 'No marketing mail unless you ask for the letter.', page_url('shop')],
                        ['It is useful', 'Sizes, orders and service notes in one record.', page_url('account')],
                        ['It is closable', 'Personal details can be erased on request.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['What you get', 'A working record', ['Orders and certificates', 'Saved pieces', 'Service history'], ['Open the ledger', page_url('account')]],
                    'right' => ['What you give', 'The minimum', ['A name and address', 'An email that works', 'A unique password'], ['Read the policy', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On joining',
                    'title' => 'No membership, <em>no tier.</em>',
                    'body' => 'There is no points scheme and no status to climb. An account simply means the house can recognise your pieces when you return.',
                    'items' => [
                        ['On offers', 'Accounts do not unlock a different price.'],
                        ['On mail', 'The letter is a separate choice, made by you.'],
                        ['On leaving', 'Closing an account takes one message and no explanation.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'The promise of a new account',
                    'items' => [
                        ['No marketing by default', 'Only order and service notices.'],
                        ['Hashed passwords', 'Never stored in a readable form.'],
                        ['Private ledger', 'Visible only to you and the desk.'],
                        ['Easy exit', 'Personal details erased on request.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'After you register',
                    'title' => 'From a form <em>to a record.</em>',
                    'body' => 'What the house does with a new account, in order.',
                    'link' => ['Open the ledger', page_url('account')],
                    'items' => [
                        ['The account is created', 'A client record is opened at the desk.'],
                        ['The email is confirmed', 'A short note verifies the address.'],
                        ['Guest orders are linked', 'Past purchases are attached where the email matches.'],
                        ['Sizes are saved', 'Ring and bangle measurements can be added once.'],
                    ],
                    'tone' => 'paper',
                ],
                'care' => [
                    'eyebrow' => 'From the first day',
                    'title' => 'Four small <em>settings.</em>',
                    'link' => ['Open the ledger', page_url('account')],
                    'items' => [
                        ['hand', 'Use a unique password', 'Not one shared with mail or banking.'],
                        ['loupe', 'Add your sizes', 'Saved once, used at every checkout.'],
                        ['box', 'Save the pieces you return to', 'A shortlist is more useful than a search history.'],
                        ['clock', 'Decide on the letter', 'Marketing mail is opt-in and can be turned off.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About registering',
                    'title' => 'New account, <em>answered.</em>',
                    'body' => 'Four questions before creating a record with the house.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Is registration required?', 'No. It is optional and guest checkout stays available.'],
                        ['Will my old guest orders appear?', 'Yes, where the email address matches the earlier order.'],
                        ['Will I receive marketing?', 'No. The monthly letter is a separate, unticked choice.'],
                        ['Can I delete the account later?', 'Yes. Personal details are erased; ledger numbers remain for the pieces themselves.'],
                    ],
                ],
            ];
        case 'account':
            return [
                'tiers' => [
                    'eyebrow' => 'Your record',
                    'title' => 'Three parts <em>of the ledger.</em>',
                    'body' => 'Everything the house keeps about your pieces is visible here, in the same form the desk uses.',
                    'items' => [
                        ['Orders', 'What was bought', 'Every order and status', ['Ledger numbers', 'Delivery status', 'Certificate links'], ['Read orders', page_url('tracking')]],
                        ['Pieces', 'What you own', 'The service history', ['Polishes and resizes', 'Inspection dates', 'Care notes'], ['Read services', page_url('shop')]],
                        ['Shortlist', 'What you are considering', 'Saved privately', ['Pieces kept until you decide', 'Current prices', 'No follow-up mail'], ['Open the wishlist', page_url('wishlist')]],
                    ],
                ],
                'rings' => [
                    'eyebrow' => 'The ledger, counted',
                    'title' => 'A quiet <em>summary.</em>',
                    'body' => 'Your record at a glance. Nothing here is a target or a reward; it is simply what the house holds.',
                    'items' => [
                        [100, 'Orders recorded', 'Each with a ledger number of its own.'],
                        [100, 'Certificates filed', 'Attached to the stones they describe.'],
                        [1, 'Resize, free', 'Within the first year, for each piece.'],
                        [0, 'Data sold', 'Never, under any arrangement.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Keeping it current',
                    'title' => 'Five things <em>you can change.</em>',
                    'link' => ['Write to the desk', page_url('shop')],
                    'items' => [
                        ['Delivery address', 'Update it before the next order.', page_url('account')],
                        ['Ring and bangle size', 'Saved once and used at checkout.', page_url('account')],
                        ['Password', 'Change it if it has been shared or reused.', page_url('login')],
                        ['Saved pieces', 'Remove anything you no longer want to consider.', page_url('wishlist')],
                        ['The letter', 'Join or leave the monthly note at any time.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['The pieces', 'What is recorded', ['Order and ledger numbers', 'Certificates', 'Service dates'], ['Read orders', page_url('tracking')]],
                    'right' => ['The care', 'What the house owes', ['Free inspection', 'First resize free', 'A named desk'], ['Book a service', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On records',
                    'title' => 'The ledger belongs <em>to the client.</em>',
                    'body' => 'A record kept only for the shop is a marketing list. A record kept for the client is a service. Ours is the second kind.',
                    'items' => [
                        ['On access', 'Every entry about your pieces is visible to you.'],
                        ['On correction', 'If something is wrong, the desk corrects it, not a form.'],
                        ['On portability', 'Write and a copy of the record is sent to you.'],
                    ],
                    'tone' => 'paper',
                ],
                'process' => [
                    'eyebrow' => 'After a service',
                    'title' => 'From bench <em>to your page.</em>',
                    'body' => 'Every service is written into the same record, so the history stays with the piece.',
                    'link' => ['Book a service', page_url('shop')],
                    'items' => [
                        ['The work is booked', 'The desk adds a service line to the piece.'],
                        ['The bench works', 'Polish, resize or re-tighten, quoted first.'],
                        ['The record is updated', 'The date and work are added to your page.'],
                        ['The piece returns', 'Insured, with a note of what was done.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From account holders',
                    'title' => 'What the ledger <em>is worth.</em>',
                    'items' => [
                        ['I sold an old piece and the buyer asked for its papers. I had every certificate in one place.', 'Vandana Rao', 'Client since 2017'],
                        ['Seeing the resizes and polishes listed by date made me realise how little care it actually needs.', 'Sanjay Gupta', 'Client, Mumbai'],
                        ['The sizes saved in the account mean I can order a gift for my sister without calling her.', 'Meenakshi Iyer', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Using the page',
                    'title' => 'Four habits <em>that help.</em>',
                    'link' => ['Open your orders', page_url('tracking')],
                    'items' => [
                        ['box', 'Keep sizes current', 'A saved measurement is only useful if it is right.'],
                        ['cert', 'Check certificates', 'Open the entry once to confirm the stone grade.'],
                        ['clock', 'Book the yearly check', 'A free inspection keeps a small fault small.'],
                        ['hand', 'Write from the account', 'It keeps the thread attached to your record.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About your record',
                    'title' => 'Ledger questions, <em>answered.</em>',
                    'body' => 'Four practical answers about the account page.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['Who can see my ledger?', 'You and the atelier desk. It is never shared with advertisers or third parties.'],
                        ['Can I download my record?', 'Write to the desk and a copy is sent to the address on the account.'],
                        ['Why is a certificate missing?', 'Papers are added once the stone is set and checked; if it stays missing, write and it will be traced.'],
                        ['Can I remove an order?', 'Orders stay for the service history. Personal details can be erased if the account is closed.'],
                    ],
                ],
            ];
        case 'orders':
            return [
                'rings' => [
                    'eyebrow' => 'Your orders',
                    'title' => 'Where each piece <em>stands.</em>',
                    'body' => 'Every order moves through the same four states. The numbers below describe the current ones.',
                    'items' => [
                        [100, 'Recorded', 'Written into the ledger the moment it is placed.'],
                        [100, 'Checked', 'Setting, hallmark and size confirmed by the bench.'],
                        [0, 'In transit', 'Parcels currently with the insured courier.'],
                        [0, 'Completed', 'Orders signed for and added to the service history.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Reading an order',
                    'title' => 'Five lines <em>that matter.</em>',
                    'link' => ['Write about an order', page_url('shop')],
                    'items' => [
                        ['The ledger number', 'One number for the order and every later service.', page_url('tracking')],
                        ['The piece', 'Name, metal, weight and stone grade.', page_url('shop')],
                        ['The size', 'What the bench adjusted before boxing.', page_url('shop')],
                        ['The status', 'Recorded, checked, in transit or completed.', page_url('tracking')],
                        ['The papers', 'Certificate number for the stones in the order.', page_url('account')],
                    ],
                ],
                'duo' => [
                    'left' => ['In progress', 'Orders not yet signed for', ['Recorded and in checking', 'A tracking link once dispatched', 'A written bench note'], ['Write to the desk', page_url('shop')]],
                    'right' => ['Past orders', 'The service history', ['Certificate numbers', 'Resizes and polishes', 'The basis for later care'], ['Book a service', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On order history',
                    'title' => 'An order is <em>the start of a record.</em>',
                    'body' => 'The useful part of an order is not the confirmation mail. It is the file that remains when the piece needs a resize, a polish or a match years later.',
                    'items' => [
                        ['On retention', 'Orders stay on the account for the life of the piece.'],
                        ['On access', 'A copy can be sent by the desk at any time.'],
                        ['On mistakes', 'A wrong size is corrected through the same record, not a new one.'],
                    ],
                    'tone' => 'paper',
                ],
                'marks' => [
                    'eyebrow' => 'Every order carries',
                    'items' => [
                        ['A number', 'The ledger line for the piece.'],
                        ['A certificate', 'For the stones that have papers.'],
                        ['A size', 'Confirmed before dispatch.'],
                        ['A status', 'Kept current until the parcel is signed for.'],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'An order, tracked',
                    'title' => 'From placed <em>to completed.</em>',
                    'body' => 'Four states, each with a written notice at the point it changes.',
                    'link' => ['Read shipping and returns', page_url('shop')],
                    'items' => [
                        ['Recorded', 'The order enters the ledger with its number.'],
                        ['Checked', 'The bench confirms setting, size and hallmark.'],
                        ['In transit', 'The sealed parcel travels insured, with a tracking link.'],
                        ['Completed', 'A signature closes the order and opens the service history.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'About orders',
                    'title' => 'Notes from <em>the desk.</em>',
                    'items' => [
                        ['The status changed to checked on the same afternoon I ordered. I did not have to ask.', 'Anil Kumar', 'Client, Puducherry'],
                        ['A chain was delayed by a day and they wrote before I noticed. That is the whole thing.', 'Preethi Nagaraj', 'Client, Bengaluru'],
                        ['I asked for a copy of a five-year-old order and it arrived with the original certificate number.', 'Mohit Jain', 'Client, Hyderabad'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Using the history',
                    'title' => 'Four reasons <em>to keep it close.</em>',
                    'link' => ['Book a service', page_url('shop')],
                    'items' => [
                        ['cert', 'For resale', 'Papers and recorded history support a private sale.'],
                        ['clock', 'For service', 'The bench can see exactly what was done before.'],
                        ['loupe', 'For matching', 'A later piece can be matched against the original order.'],
                        ['hand', 'For gifting', 'A reprinted certificate can travel with a gifted piece.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About orders',
                    'title' => 'Order questions, <em>answered.</em>',
                    'body' => 'Four practical answers about orders and their records.',
                    'link' => ['All questions', page_url('shop')],
                    'items' => [
                        ['How do I know an order is confirmed?', 'When the status shows recorded, the ledger number exists and the piece is with the bench.'],
                        ['Can I change an order after placing it?', 'Yes, before dispatch. Write with the order number and the exact change.'],
                        ['Where is my certificate?', 'It is attached to the order once the stone is set and checked.'],
                        ['Can I reorder a piece?', 'Only if a matching stone can be found. Write to the desk and the bench will look.'],
                    ],
                ],
            ];
        case 'admin':
            return [
                'rings' => [
                    'eyebrow' => 'The console',
                    'title' => 'The house, <em>at a glance.</em>',
                    'body' => 'A summary of what the desk and the bench are holding today.',
                    'items' => [
                        [100, 'Ledger integrity', 'Every order has a piece and a record.'],
                        [96, 'Stock matched', 'Listed pieces reconcile with the shelf.'],
                        [92, 'Service on time', 'Work returned within the promised week.'],
                        [100, 'Payments reconciled', 'Cash-on-delivery records closed daily.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'What this console does',
                    'title' => 'Five duties <em>of the desk.</em>',
                    'link' => ['Read the journal', page_url('shop')],
                    'items' => [
                        ['Catalogue', 'Add, price and retire pieces against the ledger.', page_url('shop')],
                        ['Orders', 'Record, check and dispatch, with one number per piece.', page_url('tracking')],
                        ['Clients', 'Accounts, saved pieces and service history.', page_url('account')],
                        ['Services', 'Quotes and bench slots for polish, resize and repair.', page_url('shop')],
                        ['Content', 'Journal entries, dated and referenced.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['The numbers', 'What the console reports', ['Stock on the shelf', 'Orders by status', 'Service queue'], ['Open orders', page_url('tracking')]],
                    'right' => ['The bench', 'What cannot be automated', ['Setting and polishing', 'Stone matching', 'A person on the desk'], ['Read the journal', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On administration',
                    'title' => 'A console should <em>show the work.</em>',
                    'body' => 'The screen exists to keep the ledger honest, not to produce reports nobody reads. Every figure here can be traced to a piece or an order.',
                    'items' => [
                        ['On records', 'Nothing is edited without a dated note.'],
                        ['On stock', 'A piece is listed only when it exists on the shelf.'],
                        ['On service', 'A promise is a bench slot, not a target.'],
                    ],
                    'tone' => 'paper',
                ],
                'tiers' => [
                    'eyebrow' => 'Levels of access',
                    'title' => 'Three desks <em>in the house.</em>',
                    'body' => 'The console is deliberately narrow. Most work still happens at the bench, in person.',
                    'items' => [
                        ['The desk', 'Orders and clients', 'Day to day', ['Look up a ledger number', 'Record a service', 'Answer a thread'], ['Open orders', page_url('tracking')]],
                        ['The bench', 'Making and stock', 'Pieces in progress', ['Confirm a setting', 'Close a stock check', 'Sign off a piece'], ['Read the journal', page_url('shop')]],
                        ['The house', 'Records and access', 'Rarely', ['Open or close an account', 'Correct a ledger entry', 'Audit the shelf'], ['Read the terms', page_url('shop')]],
                    ],
                ],
                'process' => [
                    'eyebrow' => 'A day at the desk',
                    'title' => 'From opening <em>to close.</em>',
                    'body' => 'The console follows the working day of the boutique, not a dashboard refresh cycle.',
                    'link' => ['Open orders', page_url('tracking')],
                    'items' => [
                        ['Open the ledger', 'Overnight orders are read and numbered.'],
                        ['The bench reports', 'Pieces ready for dispatch are signed off.'],
                        ['The desk replies', 'Messages and service bookings are answered.'],
                        ['Close the day', 'Cash-on-delivery records and the stock count are reconciled.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From the team',
                    'title' => 'Notes on <em>the console.</em>',
                    'items' => [
                        ['The best thing about this screen is what it leaves out. There is no chart for vanity.', 'Atelier desk', 'Bengaluru'],
                        ['Every order number links to the piece and the certificate. It saves a phone call every hour.', 'Bench manager', 'Bengaluru'],
                        ['Stock counts happen weekly, not monthly. That is why the listed shelf is honest.', 'Gemmologist', 'The house'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Keeping the console honest',
                    'title' => 'Four rules <em>for the desk.</em>',
                    'link' => ['Read the terms', page_url('shop')],
                    'items' => [
                        ['hand', 'One number per piece', 'Never reuse a ledger line for a new piece.'],
                        ['loupe', 'Check before listing', 'A listed piece must exist on the shelf.'],
                        ['clock', 'Date every change', 'An edit without a date is a rumour, not a record.'],
                        ['cert', 'Attach the papers', 'A certificate detached from its stone is useless.'],
                    ],
                ],
                'faqsplit' => [
                    'eyebrow' => 'About the console',
                    'title' => 'Administration, <em>answered.</em>',
                    'body' => 'Four notes for anyone keeping the record.',
                    'link' => ['Read the journal', page_url('shop')],
                    'items' => [
                        ['Can a ledger number be reused?', 'Never. A retired number stays retired so the history of a piece cannot be confused.'],
                        ['What happens when a piece sells out?', 'The listing is retired, not hidden; the record stays for service.'],
                        ['Who can correct an entry?', 'The house desk, with a dated note. Nothing is overwritten silently.'],
                        ['How is payment tracked?', 'All orders placed with payment on delivery are updated in the admin ledger upon receipt.'],
                    ],
                ],
            ];
        case 'offers':
            return [
                'tiers' => [
                    'eyebrow' => 'Current notes',
                    'title' => 'Three offers, <em>plainly stated.</em>',
                    'body' => 'No countdown clocks and no invented original prices. Each note below says exactly what changes and for how long.',
                    'items' => [
                        ['Bridal sitting', 'The suite, drawn together', 'Until the season ends', ['Necklace, earrings and bangles balanced together', 'One free resize on every piece', 'Private room and tea'], ['Book the room', page_url('shop')]],
                        ['First resize', 'Fit it properly', 'Within a year of purchase', ['Complimentary on rings and bangles', 'Done at the Bengaluru bench', 'Collected and returned insured'], ['Shop the catalogue', page_url('shop')]],
                        ['Care week', 'A polish, on the house', 'Twice a year', ['Free polish on any Aurea piece', 'Setting check included', 'One week per season'], ['Book a service', page_url('shop')]],
                    ],
                ],
                'compare' => [
                    'eyebrow' => 'How offers work here',
                    'title' => 'A note, <em>not a gimmick.</em>',
                    'body' => 'A discount that requires a countdown is usually a price that was raised to be cut. We would rather explain the offer.',
                    'head' => ['Consideration', 'A usual sale', 'Aurea'],
                    'rows' => [
                        ['Timing', 'A ticking clock', 'A stated season or service window'],
                        ['Pricing', 'A raised price, then cut', 'One price, then a real service added'],
                        ['Stock', 'Old stock cleared', 'The same numbered pieces'],
                        ['Fine print', 'In an annexe', 'Written beside the offer'],
                    ],
                    'note' => 'Offers apply to services and sittings, not to the value of the metal or the stones.',
                ],
                'rings' => [
                    'eyebrow' => 'The offers, counted',
                    'title' => 'What is actually <em>included.</em>',
                    'body' => 'The house keeps offers small and countable. These figures describe the current season.',
                    'items' => [
                        [3, 'Open notes', 'Each with a stated end.'],
                        [1, 'Free resize', 'Per piece, within the first year.'],
                        [2, 'Care weeks', 'One in each half of the year.'],
                        [0, 'Hidden charges', 'Delivery and insurance stay included.'],
                    ],
                    'tone' => 'paper',
                ],
                'index' => [
                    'eyebrow' => 'Using a note',
                    'title' => 'Five lines <em>of the fine print.</em>',
                    'link' => ['Read the terms', page_url('shop')],
                    'items' => [
                        ['Who it applies to', 'Any client, whether buying or bringing a piece in.', page_url('shop')],
                        ['What it covers', 'The stated service only, not the metal or stones.', page_url('shop')],
                        ['When it ends', 'On the date printed with the note.', page_url('shop')],
                        ['How to claim', 'Mention the note when booking; no code is needed.', page_url('shop')],
                        ['What cannot be combined', 'Two notes on one piece; the desk will say which suits.', page_url('shop')],
                    ],
                ],
                'duo' => [
                    'left' => ['A service note', 'Care, on the house', ['A seasonal polish', 'A setting check', 'A written record'], ['Book a service', page_url('shop')]],
                    'right' => ['A sitting note', 'Time in the room', ['The bridal room', 'A gemmologist', 'One free resize'], ['Book a viewing', page_url('shop')]],
                ],
                'statement' => [
                    'eyebrow' => 'On discounts',
                    'title' => 'We would rather <em>add value.</em>',
                    'body' => 'Cutting the price of gold by a percentage is usually a story about the percentage. Adding a resize, a polish or an hour of the gemmologist\'s time is a story about the piece.',
                    'items' => [
                        ['On metal', 'Gold is priced by weight; we do not pretend otherwise.'],
                        ['On service', 'The offers here are time and care, not a markdown.'],
                        ['On honesty', 'When an offer ends, it is removed from this page that day.'],
                    ],
                    'tone' => 'paper',
                ],
                'process' => [
                    'eyebrow' => 'Claiming a note',
                    'title' => 'From mention <em>to record.</em>',
                    'body' => 'There is no code to enter. The desk notes the offer against the piece or the booking.',
                    'link' => ['Book a viewing', page_url('shop')],
                    'items' => [
                        ['Mention it', 'Say which note applies when you write or book.'],
                        ['The desk checks it', 'The season and the piece are confirmed.'],
                        ['The work is scheduled', 'A bench slot or a room is held.'],
                        ['The record is noted', 'The service is written into the ledger entry.'],
                    ],
                    'tone' => 'paper',
                ],
                'quotes' => [
                    'eyebrow' => 'From clients',
                    'title' => 'Notes on <em>the offers.</em>',
                    'items' => [
                        ['The care week is the only promotion I have ever used twice. My bangles come back looking new.', 'Lalitha Menon', 'Client since 2015'],
                        ['No code, no countdown, no email list. I mentioned the bridal sitting and they booked the room.', 'Pallavi Deshmukh', 'Bridal client, Pune'],
                        ['They talked me out of combining two notes because it would have doubled the bench time. Fair enough.', 'Girish Rao', 'Client, Bengaluru'],
                    ],
                ],
                'care' => [
                    'eyebrow' => 'Before you claim',
                    'title' => 'Four things <em>to know.</em>',
                    'link' => ['Book a service', page_url('shop')],
                    'items' => [
                        ['clock', 'Dates are real', 'A note is removed from this page the day it ends.'],
                        ['hand', 'Mention it early', 'So the room or bench slot can be held.'],
                        ['cert', 'Bring the record', 'The ledger number speeds up any service note.'],
                        ['loupe', 'One note per piece', 'The desk will say which one suits the work.'],
                    ],
                ],
            ];
        default:
            return [];
    }
}
