<?php
/**
 * Content for the "Customized Designs" service page (customized-designs.php).
 * Layout: components/service-page.php – copy this file to create another service page.
 */
return [

    /* ── SEO ── */
    'seo' => [
        'title'       => 'Customized Designer Wear in Hyderabad | Eesha Sri Boutique',   // full <title>, keep under ~60 characters
        'description' => 'Custom-made designer outfits in Hyderabad – bridal blouses, lehengas, gowns, Anarkalis and kids wear, designed around your style and stitched to your size.',   // keep under ~160 characters
        'keywords'    => [
            'customized designs Hyderabad', 'customized designer wear Hyderabad', 'custom dress design Hyderabad',
            'custom made dresses Hyderabad', 'made to measure outfits', 'tailor made dresses Hyderabad',
            'custom stitching Hyderabad', 'customized blouse designs', 'custom bridal wear Hyderabad',
            'custom lehenga design', 'customized party wear', 'customized gowns Hyderabad',
            'custom Anarkali dress', 'customized half saree', 'customized kids wear',
            'personal fashion designer Hyderabad', 'bespoke ethnic wear', 'designer boutique for custom outfits',
            'custom outfit from photo', 'designer stitching near me',
        ],
        'og_image'    => 'img/banner03.jpg',
    ],

    /* ── Page banner ── */
    'banner' => [
        'text'  => 'Outfits designed around your style, your body and your occasion – from first sketch to final fitting.',
        'image' => 'img/banner03.jpg',
    ],

    /* ── Intro ── */
    'intro' => [
        'eyebrow'        => 'Designed Only for You',
        'title'          => 'Your Vision,',
        'highlight'      => 'Our Craftsmanship',
        'lead'           => 'Can’t find the outfit you have in mind? We design it for you – from scratch.',
        'paragraphs'     => [
            'Our Customized Designs service is for anyone who wants an outfit that is truly their own. Bring a picture from Instagram, a rough sketch, a colour you love or just the occasion – our designers help shape it into a complete design that suits your body type, comfort and budget.',
            'We guide you through fabric, colour, neckline, sleeves, embroidery and finishing, take precise measurements and give you a trial fitting before the final touches. The result is an outfit made only for you, that fits the way ready-made clothes never do.',
        ],
        'points'         => [
            'Design from a photo, sketch or idea',
            'Help choosing fabric & colours',
            'Maggam & computer embroidery options',
            'Trial fitting before finishing',
        ],
        'image'          => 'img/banner03.jpg',
        'image_alt'      => 'Designer reviewing a customized outfit on a mannequin',
        'image_position' => '30% center',
        'sub_image'      => 'img/banner01.jpg',
        'sub_image_alt'  => 'Client measurement and fitting session',
        'badge_icon'     => 'bi-palette',
        'badge'          => ['One-of-a-Kind', 'Designs'],
    ],

    /* ── What we customize ── */
    'offerings' => [
        'eyebrow'   => 'What We Customize',
        'title'     => 'Custom Outfits for',
        'highlight' => 'Every Occasion',
        'text'      => 'From bridal wear to everyday elegance – if you can imagine it, we can design it.',
        'items'     => [
            ['icon' => 'bi-gem',                   'title' => 'Bridal Blouses & Lehengas', 'text' => 'Heavy Maggam, zardosi and stone work designed to match your bridal saree or lehenga.'],
            ['icon' => 'bi-stars',                 'title' => 'Gowns & Party Wear',        'text' => 'Reception gowns, cocktail dresses and Indo-western sets in the colours and cuts you love.'],
            ['icon' => 'bi-flower1',               'title' => 'Anarkalis & Suits',         'text' => 'Floor-length Anarkalis, straight suits and sharara sets with custom necklines and borders.'],
            ['icon' => 'bi-heart',                 'title' => 'Half Sarees & Langa Voni',  'text' => 'Traditional half sarees for functions and ceremonies, designed with matching blouses.'],
            ['icon' => 'bi-person-standing-dress', 'title' => 'Long Frocks',               'text' => 'Flowing long frocks in silk, georgette and net with custom yokes and embroidery.'],
            ['icon' => 'bi-balloon-heart',         'title' => 'Kids Outfits',              'text' => 'Birthday frocks, pattu langa and mother–daughter twinning outfits for little ones.'],
            ['icon' => 'bi-layers',                'title' => 'Kurtis & Co-ord Sets',      'text' => 'Everyday and office wear kurtis, co-ord sets and tunics with a designer touch.'],
            ['icon' => 'bi-arrow-repeat',          'title' => 'Saree Redesigns',           'text' => 'Turn an old silk saree into a new lehenga, Anarkali or long frock – full of memories.'],
        ],
    ],

    /* ── Personalize every detail ── */
    'options' => [
        'eyebrow'   => 'Personalize Every Detail',
        'title'     => 'You Choose,',
        'highlight' => 'We Create',
        'image'     => 'img/banner04.jpg',
        'image_alt' => 'Designer finishing a custom gown',
        'card'      => ['Free Design Consultation', 'For every customized order'],
        'items'     => [
            ['icon' => 'bi-palette',      'title' => 'Fabric & Colour',      'text' => 'Silk, georgette, organza, net or cotton – in the shade that suits you best.'],
            ['icon' => 'bi-bezier2',      'title' => 'Neckline & Back',      'text' => 'Boat, sweetheart, high neck, keyhole or deep back with potli buttons.'],
            ['icon' => 'bi-scissors',     'title' => 'Sleeves & Silhouette', 'text' => 'Puff, bell, cold-shoulder or elbow sleeves; flared, A-line or fitted cuts.'],
            ['icon' => 'bi-gem',          'title' => 'Embroidery',           'text' => 'Hand Maggam, computer embroidery, zardosi, mirror or bead work.'],
            ['icon' => 'bi-rulers',       'title' => 'Fit & Comfort',        'text' => 'Padding, lining, hooks or zips and the exact fit you are comfortable in.'],
            ['icon' => 'bi-stars',        'title' => 'Finishing Touches',    'text' => 'Tassels, latkans, laces and borders to complete the look.'],
        ],
    ],

    /* ── What to bring ── */
    'bring' => [
        'title' => 'What to Bring to Your Consultation',
        'text'  => 'Nothing is compulsory – but these help us design faster and more accurately.',
        'items' => [
            'Reference photos or screenshots of designs you like',
            'Your fabric or saree (or we can help you choose)',
            'A well-fitting sample blouse or dress',
            'Your event date, so we can plan the timeline',
        ],
    ],

    /* ── FAQs (also added to search results as FAQ data) ── */
    'faqs' => [
        ['q' => 'Can you design an outfit from a photo I saw online?',     'a' => 'Yes. Share the photo and we will recreate the design or adapt it to suit your body type, fabric and budget. We will also tell you honestly what will and won’t work.'],
        ['q' => 'How much does a customized outfit cost?',                 'a' => 'Pricing depends on the outfit, fabric and amount of embroidery. After the consultation we give you a clear quote before we start, so there are no surprises.'],
        ['q' => 'How long does a customized design take?',                 'a' => 'Simple outfits are quicker, while bridal and heavy embroidery work takes longer. We confirm a delivery date when you place the order – for weddings, please book a few weeks in advance.'],
        ['q' => 'Do I get a trial fitting?',                               'a' => 'Yes. Every customized outfit includes a trial fitting, and we make adjustments before the final finishing.'],
        ['q' => 'Can I see the design before stitching starts?',           'a' => 'Yes. We discuss the design in detail and can share a sketch or reference so you know exactly what to expect.'],
    ],

    /* ── Related services (by slug) ── */
    'related' => ['designer-blouses', 'maggam-work', 'party-wear', 'kids-wear'],

    /* ── Call to action ── */
    'cta' => [
        'title'     => 'Have a design in mind?',
        'highlight' => 'Let’s customize it for you.',
        'text'      => 'Book a free design consultation and get a quote for your customized outfit.',
    ],
];
