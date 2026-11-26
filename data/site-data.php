<?php
/**
 * ============================================================
 *  SITE DATA – single source for all repeated content
 * ============================================================
 *  Edit text here and it updates on every page that uses it.
 *  Plain text only – special characters (&, ', <) are escaped
 *  automatically when printed, so write them normally.
 *
 *  Sections:
 *   1. Site / business details     7. Process steps
 *   2. Default SEO                 8. Stats
 *   3. Main navigation             9. Testimonials
 *   4. Services (mega menu,       10. FAQs
 *      cards, footer, forms)      11. Blogs
 *   5. Hero slides                12. Gallery
 *   6. Feature highlights         13. About page (checklist,
 *                                     mission, why-us, crafts)
 * ============================================================
 */

return [

    /* ── 1. Site / business details ─────────────────────── */
    // PLACEHOLDERS: replace phone, WhatsApp, email and hours with real details.
    'site' => [
        'name'        => 'Eesha Sri Boutique',
        'tagline'     => 'Customized Designer Boutique',
        'city'        => 'Hyderabad',
        'region'      => 'Telangana',
        'country'     => 'IN',
        'address'     => 'Eesha Sri Boutique, Hyderabad, Telangana',
        'phone'       => '+91 98765 43210',
        'phone_link'  => '+919876543210',
        'whatsapp'    => '919876543210',          // country code + number, no + or spaces
        'email'       => 'info@eeshasriboutique.com',
        'logo'        => 'img/logo.svg',
        'site_url'    => '',                       // e.g. https://www.example.com (enables canonical URLs)
        'theme_color' => '#ba0470',
        'map_embed'   => 'https://www.google.com/maps?q=Hyderabad,Telangana&output=embed',
        'hours'       => [
            ['days' => 'Mon – Sat', 'time' => '10:00 AM – 8:30 PM'],
            ['days' => 'Sunday',    'time' => 'By appointment'],
        ],
        'about_short' => 'A customized designer boutique in Hyderabad – crafting designer blouses, traditional wear, party wear and kids wear with love and precision.',
        'socials'     => [
            ['label' => 'Instagram', 'icon' => 'bi-instagram', 'url' => '#'],
            ['label' => 'Facebook',  'icon' => 'bi-facebook',  'url' => '#'],
            ['label' => 'YouTube',   'icon' => 'bi-youtube',   'url' => '#'],
            ['label' => 'WhatsApp',  'icon' => 'bi-whatsapp',  'url' => 'whatsapp'],   // 'whatsapp' = auto link
        ],
    ],

    /* ── 2. Default SEO (pages add their own on top) ───── */
    'seo' => [
        'title_suffix' => 'Eesha Sri Boutique, Hyderabad',
        'description'  => 'Eesha Sri Boutique, Hyderabad – customized designer wear stitched to perfection. Designer blouses, Maggam work, computer embroidery, sarees, lehengas with ironing pleats, party wear, kids wear and long frocks.',
        'keywords'     => [
            'Eesha Sri Boutique', 'boutique in Hyderabad', 'customized designer boutique',
            'designer boutique Hyderabad', 'ladies tailor Hyderabad', 'designer blouses',
            'maggam work', 'computer embroidery', 'computer maggam work',
        ],
        'og_image'     => 'img/banner01.jpg',
        'locale'       => 'en_IN',
    ],

    /* ── 3. Main navigation ─────────────────────────────── */
    // 'mega' => true shows the services mega menu under that item.
    'nav' => [
        ['id' => 'home',     'label' => 'Home',     'url' => 'index.php'],
        ['id' => 'about',    'label' => 'About',    'url' => 'about.php'],
        ['id' => 'services', 'label' => 'Services', 'url' => 'index.php#services', 'mega' => true],
        ['id' => 'blogs',    'label' => 'Blogs',    'url' => 'blogs.php'],
        ['id' => 'faq',      'label' => "FAQ's",    'url' => 'faq.php'],
        ['id' => 'gallery',  'label' => 'Gallery',  'url' => 'gallery.php'],
        ['id' => 'contact',  'label' => 'Contact',  'url' => 'contact.php'],
    ],

    /* ── 4. Services ────────────────────────────────────── */
    // slug  → page file (slug.php)
    // short → one line in the mega menu
    // text  → description on service cards
    'services' => [
        ['slug' => 'customized-designs',             'title' => 'Customized Designs',                  'icon' => 'bi-palette',               'short' => 'Made-to-measure, just for you',    'text' => 'Outfits designed from scratch around your style, body type and occasion – sketches, fabric selection and fittings included.'],
        ['slug' => 'kids-wear',                      'title' => 'Kids Wear',                           'icon' => 'bi-balloon-heart',         'short' => 'Frocks & pattu langa',             'text' => 'Comfortable, colourful frocks, pattu langa and party outfits for little ones, stitched in skin-friendly fabrics.'],
        ['slug' => 'party-wear',                     'title' => 'Party Wear',                          'icon' => 'bi-stars',                 'short' => 'Gowns & Indo-western',             'text' => 'Statement gowns, Indo-western sets and cocktail outfits that make you shine at every celebration.'],
        ['slug' => 'women-traditional-wear',         'title' => 'Women Traditional Wear',              'icon' => 'bi-flower1',               'short' => 'Anarkalis, suits & half sarees',   'text' => 'Anarkalis, salwar suits, half sarees and churidars with a graceful blend of tradition and trend.'],
        ['slug' => 'sarees-blouses-design',          'title' => 'Sarees & Blouses Design',             'icon' => 'bi-scissors',              'short' => 'Blouses matched to your saree',    'text' => 'Saree finishing, fall & pico, and blouses designed to complement the colour and weave of your saree.'],
        ['slug' => 'computer-embroidery',            'title' => 'Computer Embroidery',                 'icon' => 'bi-pc-display',            'short' => 'Precise machine patterns',         'text' => 'Precise, repeatable machine embroidery for blouses, dupattas, kurtis and borders in any colour combination.'],
        ['slug' => 'maggam-work',                    'title' => 'Maggam Work',                         'icon' => 'bi-gem',                   'short' => 'Hand embroidery with zardosi',     'text' => 'Traditional hand embroidery with zardosi, beads, stones and kundan – crafted stitch by stitch by skilled artisans.'],
        ['slug' => 'computer-maggam-work',           'title' => 'Computer Maggam Work',                'icon' => 'bi-cpu',                   'short' => 'Rich look, faster delivery',       'text' => 'Rich Maggam-style designs made on computerised machines – an elegant finish with faster delivery.'],
        ['slug' => 'saree-tassels',                  'title' => 'Saree Tassels',                       'icon' => 'bi-feather',               'short' => 'Handmade kuchu designs',           'text' => 'Handmade kuchu and tassel designs with beads, pearls and silk threads to add charm to your saree pallu.'],
        ['slug' => 'lehenga-blouses-ironing-pleats', 'title' => 'Lehenga Blouses with Ironing Pleats', 'icon' => 'bi-layers',                'short' => 'Crisp, graceful drape',            'text' => 'Lehengas with crisp, permanent ironing pleats and matching blouses for a flawless, graceful drape.'],
        ['slug' => 'long-frocks',                    'title' => 'Long Frocks',                         'icon' => 'bi-person-standing-dress', 'short' => 'Flowing festive silhouettes',      'text' => 'Floor-length frocks and gowns in silk, georgette and net – flowing silhouettes for festive occasions.'],
        ['slug' => 'designer-blouses',               'title' => 'Designer Blouses',                    'icon' => 'bi-brush',                 'short' => 'Statement back-neck designs',      'text' => 'Boat neck, high neck, princess cut and statement back-neck designs that turn every saree into a showpiece.'],
    ],

    // Services shown in the footer "Popular Services" list (by slug)
    'footer_services' => [
        'customized-designs', 'designer-blouses', 'maggam-work',
        'computer-embroidery', 'lehenga-blouses-ironing-pleats', 'kids-wear',
    ],

    // Extra choice in enquiry form dropdowns (after the services)
    'enquiry_extra_options' => ['Alterations / Other'],

    /* ── 5. Home hero slides ────────────────────────────── */
    // position = which part of the photo stays visible on small screens
    'hero_slides' => [
        ['image' => 'img/banner01.jpg', 'alt' => "Designer taking a client's fitting at Eesha Sri Boutique", 'position' => '40% center', 'eyebrow' => 'Customized Designer Boutique', 'title' => 'Tailored to You,',   'highlight' => 'Stitched to Perfection',  'text' => 'Personal fittings and precise measurements for outfits that fit like they were made only for you – because they are.', 'button' => 'Book a Consultation', 'link_label' => 'Explore Services',   'link_url' => '#services'],
        ['image' => 'img/banner03.jpg', 'alt' => 'Designer reviewing a custom outfit on a mannequin',        'position' => '55% center', 'eyebrow' => 'Your Idea, Our Design',        'title' => 'From a Sketch to',   'highlight' => 'Your Signature Look',     'text' => 'Share a picture, a sketch or just a dream. Our designers turn it into a one-of-a-kind outfit.',                       'button' => 'Share Your Design',   'link_label' => 'Customized Designs', 'link_url' => 'customized-designs.php'],
        ['image' => 'img/banner05.jpg', 'alt' => 'Woman in embroidered traditional wear browsing designer sarees', 'position' => '35% center', 'eyebrow' => 'Maggam & Embroidery',     'title' => 'Timeless',           'highlight' => 'Traditional Wear',        'text' => 'Sarees, lehengas and designer blouses finished with intricate Maggam and computer embroidery work.',                  'button' => 'Enquire Now',         'link_label' => 'Maggam Work',        'link_url' => 'maggam-work.php'],
        ['image' => 'img/banner04.jpg', 'alt' => 'Designer draping a party gown on a mannequin',             'position' => '60% center', 'eyebrow' => 'Party & Celebration',          'title' => 'Party Wear That',    'highlight' => 'Steals the Spotlight',    'text' => 'Gowns, long frocks and Indo-western outfits designed to make every celebration unforgettable.',                       'button' => 'Plan My Outfit',      'link_label' => 'Party Wear',         'link_url' => 'party-wear.php'],
        ['image' => 'img/banner02.jpg', 'alt' => 'Designer curating a seasonal collection on a clothing rack', 'position' => '45% center', 'eyebrow' => 'For the Whole Family',       'title' => 'Fresh Styles,',      'highlight' => 'Every Season',            'text' => 'Kids wear, long frocks and everyday designer pieces – crafted with care in Hyderabad.',                              'button' => 'Get a Quote',         'link_label' => 'Kids Wear',          'link_url' => 'kids-wear.php'],
    ],

    /* ── 6. Feature highlights (strip under the hero) ───── */
    'features' => [
        ['icon' => 'bi-rulers',         'title' => 'Perfect Fit',        'text' => 'Precise measurements & trial fittings'],
        ['icon' => 'bi-gem',            'title' => 'Handcrafted Detail', 'text' => 'Maggam, zardosi & embroidery'],
        ['icon' => 'bi-calendar-check', 'title' => 'On-Time Delivery',   'text' => 'Committed dates for every order'],
        ['icon' => 'bi-award',          'title' => 'Premium Finish',     'text' => 'Quality linings, neat seams'],
    ],

    /* ── 7. Process steps ───────────────────────────────── */
    'process' => [
        ['icon' => 'bi-chat-heart', 'title' => 'Consultation',      'text' => 'Tell us the occasion, share inspiration and pick your fabric.'],
        ['icon' => 'bi-rulers',     'title' => 'Measurements',      'text' => 'Accurate measurements taken in-store or from a sample garment.'],
        ['icon' => 'bi-scissors',   'title' => 'Design & Stitch',   'text' => 'Cutting, stitching and embroidery by our skilled artisans.'],
        ['icon' => 'bi-bag-heart',  'title' => 'Trial & Delivery',  'text' => 'A final trial, finishing touches and your outfit is ready to wear.'],
    ],

    /* ── 8. Stats ───────────────────────────────────────── */
    'stats' => [
        ['value' => '12',   'label' => 'Specialised Services'],
        ['value' => '100%', 'label' => 'Made to Measure'],
        ['value' => '1:1',  'label' => 'Design Consultation'],
    ],

    /* ── 9. Testimonials ────────────────────────────────── */
    // PLACEHOLDER: replace with real customer reviews before going live.
    'testimonials' => [
        ['name' => 'Sravani', 'service' => 'Bridal Blouse',     'rating' => 5, 'text' => 'The Maggam work on my bridal blouse was stunning and the fit was perfect in the very first trial. Everyone asked where I got it stitched!'],
        ['name' => 'Priya',   'service' => 'Kids Wear',         'rating' => 5, 'text' => "I shared just a screenshot and they designed a beautiful long frock for my daughter's birthday. Comfortable fabric and lovely finishing."],
        ['name' => 'Lakshmi', 'service' => 'Lehenga & Blouse',  'rating' => 5, 'text' => 'My lehenga pleats were crisp and the blouse back-neck design was exactly what I imagined. Delivered on time for the function.'],
    ],

    /* ── 10. FAQs ───────────────────────────────────────── */
    'faqs' => [
        ['q' => 'How long does it take to stitch a customized outfit?',                'a' => 'Timelines depend on the design. Simple blouses and kurtis are quicker, while outfits with Maggam or detailed embroidery take longer. We confirm a delivery date with you when you place the order – for weddings, we recommend booking a few weeks in advance.'],
        ['q' => 'Do I need to bring my own fabric?',                                  'a' => 'You can bring your own fabric or saree, or we can help you choose fabric, lining and accessories that suit your design and budget.'],
        ['q' => 'What is the difference between Maggam work and Computer Maggam work?', 'a' => 'Maggam work is done completely by hand using zardosi, beads and stones, giving a rich, raised finish. Computer Maggam work recreates a similar look on computerised machines – it is quicker and more budget friendly, and can be combined with hand work for extra detail.'],
        ['q' => 'Can I send a sample blouse instead of coming for measurements?',     'a' => 'Yes. A well-fitting sample blouse or dress works well for measurements. For bridal and fitted outfits we recommend an in-store fitting for the best result.'],
        ['q' => 'Do you do alterations?',                                             'a' => 'Yes – every outfit we stitch includes a trial fitting and any small adjustments needed. We also take alteration work for garments stitched elsewhere.'],
        ['q' => 'How do I book a design consultation?',                               'a' => "Click Enquire Now, call us or message us on WhatsApp with your preferred date and time, and we'll confirm your appointment."],
    ],

    /* ── 11. Blogs ──────────────────────────────────────── */
    'blogs' => [
        ['url' => '#', 'image' => 'img/banner03.jpg', 'alt' => 'Designer blouse on a mannequin',  'tag' => 'Blouses',    'date' => '2026-11-10', 'title' => 'Trending Blouse Back-Neck Designs for This Wedding Season',        'excerpt' => 'From potli buttons to sheer yokes – back-neck styles that pair beautifully with silk and designer sarees.'],
        ['url' => '#', 'image' => 'img/banner05.jpg', 'alt' => 'Embroidered traditional outfits', 'tag' => 'Embroidery', 'date' => '2026-10-28', 'title' => 'Maggam Work vs Computer Embroidery: Which Should You Choose?',     'excerpt' => 'A simple guide to the look, cost and delivery time of hand Maggam work and machine embroidery.'],
        ['url' => '#', 'image' => 'img/banner04.jpg', 'alt' => 'Party gown being draped',         'tag' => 'Styling',    'date' => '2026-10-15', 'title' => 'How to Choose the Perfect Lehenga for Your Body Type',            'excerpt' => 'Silhouettes, pleats and fabrics that flatter you – plus why ironing pleats make all the difference.'],
    ],

    /* ── 12. Gallery ────────────────────────────────────── */
    // The first image is shown large on the home page.
    'gallery' => [
        ['image' => 'img/banner01.jpg', 'caption' => 'Personal fitting session'],
        ['image' => 'img/banner03.jpg', 'caption' => 'Designing on the mannequin'],
        ['image' => 'img/banner04.jpg', 'caption' => 'Draping a party gown'],
        ['image' => 'img/banner05.jpg', 'caption' => 'Embroidered traditional wear'],
        ['image' => 'img/banner02.jpg', 'caption' => 'Curating the new collection'],
    ],

    /* ── 13. About page ─────────────────────────────────── */
    'about_checklist' => [
        'One-on-one design consultation',
        'Maggam & computer embroidery in-house',
        'Trial fitting before final finishing',
        'Alterations & on-time delivery',
    ],

    'mission' => [
        ['icon' => 'bi-bullseye',        'title' => 'Our Mission', 'featured' => false, 'text' => 'To create beautifully fitted, thoughtfully designed outfits that make every woman and child feel confident, comfortable and celebrated.'],
        ['icon' => 'bi-eye',             'title' => 'Our Vision',  'featured' => true,  'text' => "To be Hyderabad's most trusted boutique for customized designer wear – known for creativity, honest advice and flawless finishing."],
        ['icon' => 'bi-hand-thumbs-up',  'title' => 'Our Promise', 'featured' => false, 'text' => 'Clear pricing, committed delivery dates and a trial fitting for every outfit – with adjustments until it feels just right.'],
    ],

    'why_us' => [
        ['icon' => 'bi-person-hearts',  'title' => 'Personal Attention', 'text' => 'One-on-one consultation to understand your style and occasion.'],
        ['icon' => 'bi-rulers',         'title' => 'Precise Fitting',    'text' => 'Accurate measurements and a trial before final finishing.'],
        ['icon' => 'bi-gem',            'title' => 'Skilled Artisans',   'text' => 'Hand Maggam, zardosi and stone work done with patience and care.'],
        ['icon' => 'bi-pc-display',     'title' => 'Modern Machines',    'text' => 'Computer embroidery for precise patterns and faster delivery.'],
        ['icon' => 'bi-award',          'title' => 'Quality Finishing',  'text' => 'Neat seams, quality linings and carefully chosen trims.'],
        ['icon' => 'bi-calendar-check', 'title' => 'On-Time Delivery',   'text' => 'A committed delivery date for every order – big or small.'],
    ],

    // Featured services on the About page (slug + photo)
    'crafts' => [
        ['slug' => 'designer-blouses',   'image' => 'img/banner03.jpg', 'alt' => 'Designer blouse on a mannequin',      'position' => 'center'],
        ['slug' => 'maggam-work',        'image' => 'img/banner05.jpg', 'alt' => 'Maggam embroidered traditional wear', 'position' => 'center'],
        ['slug' => 'party-wear',         'image' => 'img/banner04.jpg', 'alt' => 'Party gown being draped',             'position' => 'center'],
        ['slug' => 'customized-designs', 'image' => 'img/banner01.jpg', 'alt' => 'Personal fitting session',            'position' => '40% center'],
    ],
];
