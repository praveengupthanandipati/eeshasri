<?php
$page = [
    'id'           => 'about',
    'title'        => 'About Us',
    'description'  => 'Learn about Eesha Sri Boutique, a customized designer boutique in Hyderabad. Our story, mission and the skilled artisans behind our designer blouses, Maggam work, lehengas, party wear and kids wear.',
    'keywords'     => [
        'about Eesha Sri Boutique', 'fashion designer Hyderabad', 'ladies boutique Hyderabad',
        'maggam work artisans', 'designer blouse boutique', 'bridal boutique Hyderabad',
    ],
    'og_image'     => 'img/banner02.jpg',
    'breadcrumb'   => 'About Us',
    'banner_text'  => 'A customized designer boutique in Hyderabad, crafting outfits as unique as you.',
    'banner_image' => 'img/banner02.jpg',
];
require __DIR__ . '/components/init.php';
require __DIR__ . '/components/head.php';
require __DIR__ . '/components/header.php';
?>

    <!-- ================= MAIN ================= -->
    <main id="main">

<?php require __DIR__ . '/components/sections/page-banner.php'; ?>

        <!-- ── Our story ── -->
        <section class="section about">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-right">
                        <div class="about__media">
                            <img src="img/banner03.jpg" class="about__img about__img--main" alt="Designer studying a custom outfit on a mannequin" loading="lazy" style="object-position: 30% center;">
                            <img src="img/banner05.jpg" class="about__img about__img--sub" alt="Embroidered traditional wear" loading="lazy">
                            <div class="about__badge">
                                <i class="bi bi-scissors"></i>
                                <span>Designed &amp;<br>Stitched In-House</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left">
                        <span class="section-eyebrow">Our Story</span>
                        <h2 class="section-title text-start">Crafting Confidence, <span>One Outfit at a Time</span></h2>
                        <p class="lead-text"><?= e($site['name']) ?> began with a simple belief – every woman deserves clothes that are made for her, not just made in her size.</p>
                        <p>What started as a passion for fabrics, colours and fine handwork has grown into a full customized designer studio in <?= e($site['city']) ?>. Today we design and stitch everything from everyday blouses and kurtis to bridal lehengas, party gowns and adorable kids wear.</p>
                        <p>Every order is personal. We listen to your ideas, understand the occasion, suggest what will suit you best and then bring it to life with careful cutting, perfect fittings and detailed Maggam and computer embroidery – all under one roof.</p>

<?php require __DIR__ . '/components/sections/stats.php'; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── Mission / Vision / Promise ── -->
        <section class="section section--tint">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-eyebrow">What Drives Us</span>
                    <h2 class="section-title">Our Mission, Vision <span>&amp; Promise</span></h2>
                </div>

                <div class="row g-4">
<?php foreach ($data['mission'] as $i => $card):
    $isLast = $i === count($data['mission']) - 1; ?>
                    <div class="<?= $isLast ? 'col-md-12' : 'col-md-6' ?> col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 150 ?>">
                        <div class="mvv-card<?= $card['featured'] ? ' mvv-card--featured' : '' ?>">
                            <span class="mvv-card__icon"><i class="bi <?= e($card['icon']) ?>"></i></span>
                            <h3><?= e($card['title']) ?></h3>
                            <p><?= e($card['text']) ?></p>
                        </div>
                    </div>
<?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ── Why choose us ── -->
        <section class="section why">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7 order-2 order-lg-1">
                        <div data-aos="fade-up">
                            <span class="section-eyebrow">Why Choose Us</span>
                            <h2 class="section-title text-start">The Eesha Sri <span>Difference</span></h2>
                        </div>

                        <div class="row g-4 mt-1">
<?php foreach ($data['why_us'] as $i => $item): ?>
                            <div class="col-sm-6" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 100 ?>">
                                <div class="why-item">
                                    <span class="why-item__icon"><i class="bi <?= e($item['icon']) ?>"></i></span>
                                    <div>
                                        <h3><?= e($item['title']) ?></h3>
                                        <p><?= e($item['text']) ?></p>
                                    </div>
                                </div>
                            </div>
<?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-lg-5 order-1 order-lg-2" data-aos="fade-left">
                        <div class="why__media">
                            <img src="img/banner04.jpg" alt="Designer finishing a party gown on a mannequin" loading="lazy">
                            <div class="why__media-card">
                                <i class="bi bi-chat-heart"></i>
                                <div>
                                    <strong>Free Consultation</strong>
                                    <span>For every customized order</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── Our craft ── -->
        <section class="section section--tint">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-eyebrow">Our Craft</span>
                    <h2 class="section-title">What We <span>Specialise In</span></h2>
                    <p class="section-subtitle">A few of the services our clients love most.</p>
                </div>

                <div class="row g-4">
<?php foreach ($data['crafts'] as $i => $craft):
    $service = find_service($data['services'], $craft['slug']);
    if (!$service) continue; ?>
                    <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                        <a href="<?= e(service_url($service['slug'])) ?>" class="craft-card">
                            <img src="<?= e($craft['image']) ?>" alt="<?= e($craft['alt']) ?>" loading="lazy" style="object-position: <?= e($craft['position']) ?>;">
                            <span class="craft-card__body">
                                <strong><?= e($service['title']) ?></strong>
                                <span>Explore <i class="bi bi-arrow-right"></i></span>
                            </span>
                        </a>
                    </div>
<?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ── Designer's note ── -->
        <section class="section designer-note">
            <div class="container">
                <div class="designer-note__box" data-aos="zoom-in">
                    <div class="row align-items-center g-4 g-lg-5">
                        <div class="col-md-5 col-lg-4">
                            <img src="img/banner05.jpg" class="designer-note__img" alt="<?= e($site['name']) ?> designer" loading="lazy">
                        </div>
                        <div class="col-md-7 col-lg-8">
                            <i class="bi bi-quote designer-note__quote"></i>
                            <blockquote>“Every outfit we make carries a story – a wedding, a birthday, a festival, a first. Our job is to make sure you look and feel your best in that moment. That's why we never stop at ‘good enough’.”</blockquote>
                            <p class="designer-note__sign"><strong>Team Eesha Sri</strong><span>Designers &amp; Artisans</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php
$processTint = true;
require __DIR__ . '/components/sections/process.php';

$cta = [
    'title'     => 'Ready to create your dream outfit?',
    'highlight' => "Let's talk.",
    'spaced'    => true,
];
require __DIR__ . '/components/sections/cta.php';
?>

    </main>
    <!-- /MAIN -->

<?php require __DIR__ . '/components/footer.php';
