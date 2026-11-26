<?php
/**
 * Content for the "Kids Wear" service page (kids-wear.php).
 * Layout: components/service-page.php
 *
 * NOTE: the photos below are general boutique images – replace them with
 * real photos of kids outfits from the boutique when available.
 */
return [

    /* ── SEO ── */
    'seo' => [
        'title'       => 'Kids Designer Wear in Hyderabad | Eesha Sri Boutique',   // full <title>, keep under ~60 characters
        'description' => 'Custom kids wear in Hyderabad – birthday frocks, pattu langa, long frocks, kids lehengas and mother–daughter twinning outfits in soft, skin-friendly fabrics.',   // keep under ~160 characters
        'keywords'    => [
            'kids wear Hyderabad', 'kids designer wear Hyderabad', 'kids boutique Hyderabad',
            'customized kids clothes', 'girls frocks Hyderabad', 'birthday frock stitching',
            'first birthday dress', 'baby frocks Hyderabad', 'custom kids frocks',
            'pattu langa for kids', 'pattu pavadai stitching', 'kids lehenga choli',
            'girls long frocks', 'kids party wear', 'kids gown stitching',
            'kids ethnic wear Hyderabad', 'half saree for girls', 'cradle ceremony dress',
            'mother daughter matching dresses Hyderabad', 'mother daughter twinning outfits',
        ],
        'og_image'    => 'img/banner02.jpg',
    ],

    /* ── Page banner ── */
    'banner' => [
        'text'  => 'Comfortable, colourful and custom-made outfits for your little ones – for birthdays, festivals and every special moment.',
        'image' => 'img/banner02.jpg',
    ],

    /* ── Intro ── */
    'intro' => [
        'eyebrow'        => 'Little Outfits, Big Smiles',
        'title'          => 'Kids Wear Made',
        'highlight'      => 'With Love & Care',
        'lead'           => 'Your child’s special day deserves an outfit made just for them – one that looks beautiful and feels comfortable all day long.',
        'paragraphs'     => [
            'From a first birthday frock to a traditional pattu langa for a festival, we design and stitch kids wear that is as comfortable as it is pretty. We choose soft, skin-friendly fabrics, add smooth linings and keep embellishments secure, so little ones can play, dance and celebrate without fuss.',
            'Share the occasion, your child’s favourite colours or a picture you love, and we’ll design an outfit that fits perfectly – with a little room to grow. Want to match? We also create mother–daughter twinning outfits for photoshoots and family functions.',
        ],
        'points'         => [
            'Soft, skin-friendly fabrics & linings',
            'Birthday, festive & party outfits',
            'Mother–daughter twinning sets',
            'Extra seam allowance to let out later',
        ],
        'image'          => 'img/banner02.jpg',
        'image_alt'      => 'Designer selecting colourful outfits from a clothing rack',
        'image_position' => '45% center',
        'sub_image'      => 'img/banner03.jpg',
        'sub_image_alt'  => 'Custom outfit design on a mannequin',
        'badge_icon'     => 'bi-balloon-heart',
        'badge'          => ['Made for', 'Little Ones'],
    ],

    /* ── What we make ── */
    'offerings' => [
        'eyebrow'   => 'What We Make',
        'title'     => 'Outfits for',
        'highlight' => 'Every Little Celebration',
        'text'      => 'Traditional, festive or party-ready – designed around your child’s comfort and your occasion.',
        'items'     => [
            ['icon' => 'bi-cake2',                 'title' => 'Birthday Frocks',            'text' => 'Fluffy net, tutu and satin frocks with bows, ruffles and sparkle for the birthday star.'],
            ['icon' => 'bi-flower1',               'title' => 'Pattu Langa & Blouse',       'text' => 'Traditional silk pattu langa (pattu pavadai) with contrast borders for festivals and functions.'],
            ['icon' => 'bi-person-standing-dress', 'title' => 'Long Frocks & Gowns',        'text' => 'Floor-length frocks and gowns in silk, georgette and net with pretty yokes and sleeves.'],
            ['icon' => 'bi-gem',                   'title' => 'Kids Lehenga Choli',         'text' => 'Mini lehengas with light embroidery or Maggam work – just like the grown-ups, but comfier.'],
            ['icon' => 'bi-stars',                 'title' => 'Party Wear',                 'text' => 'Indo-western sets, cape dresses and party gowns for weddings, receptions and celebrations.'],
            ['icon' => 'bi-heart',                 'title' => 'Mother–Daughter Twinning',   'text' => 'Matching outfits for mom and daughter – perfect for photoshoots and family functions.'],
            ['icon' => 'bi-balloon-heart',         'title' => 'Baby Ceremony Outfits',      'text' => 'Soft, gentle outfits for naming ceremonies, cradle ceremonies and first birthdays.'],
            ['icon' => 'bi-sun',                   'title' => 'Everyday & Festive Frocks',  'text' => 'Comfortable cotton and printed frocks for festivals, outings and everyday wear.'],
        ],
    ],

    /* ── Comfort first ── */
    'options' => [
        'eyebrow'   => 'Comfort Comes First',
        'title'     => 'Designed for',
        'highlight' => 'Play & Celebration',
        'image'     => 'img/banner03.jpg',
        'image_alt' => 'Designer reviewing a custom outfit',
        'card'      => ['Custom Fit for Kids', 'Measured to your child’s size'],
        'items'     => [
            ['icon' => 'bi-feather',       'title' => 'Soft Fabrics & Lining', 'text' => 'Cotton linings and gentle fabrics that are kind to delicate skin.'],
            ['icon' => 'bi-shield-check',  'title' => 'Secure Embellishments', 'text' => 'Stones, beads and laces fixed firmly – nothing scratchy on the inside.'],
            ['icon' => 'bi-arrows-expand', 'title' => 'Room to Grow',          'text' => 'Extra seam allowance so the outfit can be let out as your child grows.'],
            ['icon' => 'bi-unlock',        'title' => 'Easy On & Off',         'text' => 'Back zips, buttons and comfortable openings for quick dressing.'],
            ['icon' => 'bi-palette',       'title' => 'Fun Colours & Details', 'text' => 'Bows, ruffles, tutu layers and bright colours your child will love.'],
            ['icon' => 'bi-heart',         'title' => 'Twinning Options',      'text' => 'Matching fabric and design for mother–daughter or sibling outfits.'],
        ],
    ],

    /* ── What to bring ── */
    'bring' => [
        'title' => 'What to Bring',
        'text'  => 'Little ones don’t always enjoy measurements – these help us get the fit right quickly.',
        'items' => [
            'A frock or dress that fits your child well',
            'Your child’s age and the occasion date',
            'Fabric, or your colour preferences (we can help choose)',
            'Reference photos of designs you like',
        ],
    ],

    /* ── FAQs ── */
    'faqs' => [
        ['q' => 'Can you stitch without my child coming for measurements?',  'a' => 'Yes. A well-fitting frock or dress works well for measurements, and you can share your child’s age and height. For fitted or heavy outfits, a quick trial fitting gives the best result.'],
        ['q' => 'Are the outfits comfortable for small children?',          'a' => 'Comfort is our priority. We use soft linings, keep embroidery and stones secure, and avoid anything scratchy on the inside so kids can wear the outfit all day.'],
        ['q' => 'Can you make matching mother–daughter outfits?',           'a' => 'Yes. We design twinning outfits in the same fabric and style – or coordinated colours – for photoshoots, birthdays and family functions.'],
        ['q' => 'Will the outfit still fit in a few months?',               'a' => 'Kids grow fast, so we add extra seam allowance wherever possible. The outfit can then be let out a little later on.'],
        ['q' => 'How early should I order for a birthday or function?',     'a' => 'Simple frocks are quicker, while outfits with embroidery or Maggam work take longer. We confirm the delivery date when you order – for birthdays and functions, please book a few weeks ahead.'],
    ],

    /* ── Related services (by slug) ── */
    'related' => ['long-frocks', 'party-wear', 'customized-designs', 'women-traditional-wear'],

    /* ── Call to action ── */
    'cta' => [
        'title'     => 'Planning a special day for your little one?',
        'highlight' => 'Let’s design their outfit.',
        'text'      => 'Book a free consultation for birthday frocks, pattu langa, twinning outfits and more.',
    ],
];
