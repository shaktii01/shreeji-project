<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/config/config.php';
require_once dirname(__DIR__).'/app/helpers/functions.php';
require_once dirname(__DIR__).'/app/data/content.php';

$slug = trim((string)($_GET['area'] ?? ''));
$areaName = $slug !== '' ? find_area_by_slug($areas, $slug) : null;
$isIndexMode = ($slug === '');
$isNotFound = (!$isIndexMode && $areaName === null);

if ($isNotFound) {
  http_response_code(404);
}

$pageKey = 'portfolio';
$heroPhoneDisplay = preg_replace('/^(\+91)(\d{5})(\d{5})$/', '$1 $2 $3', site_phone()) ?: site_phone();
$pageTitles = ['home'=>'Water Purifier Solutions in Jhansi','services'=>'RO Services & AMC Plans in Jhansi','products'=>'Water Purifiers & RO Products in Jhansi','portfolio'=>'Our Installations & Service Portfolio','testimonials'=>'Customer Reviews & FAQs','contact'=>'Book RO Service in Jhansi'];
$canonicalBase = rtrim(SITE_URL, '/');

if ($areaName !== null) {
  $profile = area_seo_profile($areaName);
  $areaReviews = area_reviews($reviews, $areaName);
  $pageTitle = 'RO Purifier Service in ' . $areaName . ', Jhansi | Sales, Repair & AMC | ' . $settings['site_name'];
  $description = 'RO water purifier sales, installation, repair & AMC maintenance in ' . $areaName . ', Jhansi. Genuine spares, water TDS check & same-day technician visits from ₹250. Call ' . $heroPhoneDisplay . '.';
  $pageUrl = $canonicalBase . area_url($areaName);

  $serviceSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'RO Purifier Service, Installation & Repair in ' . $areaName . ', Jhansi',
    'description' => $description,
    'serviceType' => ['RO Purifier Service', 'RO Water Purifier Repair', 'RO Installation', 'Annual Maintenance (AMC)', 'Water TDS Testing'],
    'provider' => [
      '@type' => 'LocalBusiness',
      'name' => $settings['site_name'],
      'telephone' => site_phone(),
      'url' => $canonicalBase,
      'openingHours' => 'Mo-Su 09:00-20:00',
      'address' => ['@type'=>'PostalAddress','streetAddress'=>$settings['address'],'addressLocality'=>'Jhansi','addressRegion'=>'Uttar Pradesh','postalCode'=>'284003','addressCountry'=>'IN']
    ],
    'areaServed' => [
      ['@type'=>'Place','name'=>$areaName . ', Jhansi, Uttar Pradesh'],
      ['@type'=>'City','name'=>'Jhansi']
    ],
    'url' => $pageUrl
  ];
  $faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn($item) => [
      '@type' => 'Question',
      'name' => $item['q'],
      'acceptedAnswer' => ['@type'=>'Answer','text'=>$item['a']]
    ], $profile['faqs'])
  ];
  $breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
      ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$canonicalBase.'/'],
      ['@type'=>'ListItem','position'=>2,'name'=>'Portfolio & Service Areas','item'=>$canonicalBase.'/portfolio#areas'],
      ['@type'=>'ListItem','position'=>3,'name'=>$areaName.', Jhansi','item'=>$pageUrl]
    ]
  ];
  $flags = JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP;
  $extraHeadHtml =
    '<script type="application/ld+json">'.json_encode($serviceSchema, $flags).'</script>'.
    '<script type="application/ld+json">'.json_encode($faqSchema, $flags).'</script>'.
    '<script type="application/ld+json">'.json_encode($breadcrumbSchema, $flags).'</script>';
} elseif ($isIndexMode) {
  $pageTitle = 'RO Water Purifier Service Areas in Jhansi | ' . $settings['site_name'];
  $description = 'Explore all 12 Jhansi neighbourhoods served by Shree Ji Enterprises for RO water purifier sales, installation, repair and AMC plans.';
  $pageUrl = $canonicalBase . '/service-area';
} else {
  $pageTitle = 'Service Area Not Found | ' . $settings['site_name'];
  $description = 'Browse all Jhansi neighbourhoods covered by Shree Ji Enterprises for RO sales and service.';
  $pageUrl = $canonicalBase . '/service-area';
}

require dirname(__DIR__).'/app/includes/head.php';
require dirname(__DIR__).'/app/includes/header.php';
?>
<main class="page-main page-area">
<?php if ($isNotFound || $isIndexMode): ?>
  <section class="page-hero area-seo-hero">
    <div class="container">
      <nav class="page-breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/portfolio#areas">Portfolio</a><span aria-hidden="true">/</span><span aria-current="page">Service Areas</span></nav>
      <span class="eyebrow"><?= $isNotFound ? 'Area directory' : 'Jhansi local coverage' ?></span>
      <h1><?= $isNotFound ? 'Service area not <em>found.</em>' : 'RO Water Purifier Service <em>Across Jhansi.</em>' ?></h1>
      <p><?= $isNotFound ? 'Select your Jhansi locality below for dedicated RO repair, installation, maintenance and local water quality details.' : 'Select your neighbourhood below to view local water TDS guidance, same-day RO technician support and tailored maintenance details.' ?></p>
      <div class="page-hero-actions">
        <a class="button button-gold" href="tel:<?= e(site_phone()) ?>">Call <?= e($heroPhoneDisplay) ?></a>
        <a class="button button-inquiry" href="<?= e(wa('Hi, I would like to book RO purifier service in Jhansi.')) ?>" target="_blank" rel="noopener noreferrer">Book on WhatsApp</a>
      </div>
    </div>
  </section>

  <section class="section area-directory-section">
    <div class="container">
      <div class="area-directory-grid">
        <?php foreach ($areas as $a): $p = area_seo_profile($a); ?>
          <a class="area-directory-card" href="<?= e(area_url($a)) ?>">
            <span class="area-dir-tag">Jhansi Local Care</span>
            <h2>RO Purifier Service in <?= e($a) ?></h2>
            <p><?= e($p['nearby']) ?></p>
            <span class="area-dir-meta"><?= e($p['response_time']) ?> &rarr;</span>
          </a>
        <?php endforeach ?>
      </div>
    </div>
  </section>
<?php else: ?>
  <?php
    $areaWaMsg = 'Hi, I am in ' . $areaName . ', Jhansi and would like to book an RO purifier service / inquiry.';
    $relatedAreaNames = [];
    foreach (($profile['related_slugs'] ?? []) as $relSlug) {
      $match = find_area_by_slug($areas, $relSlug);
      if ($match !== null && $match !== $areaName) $relatedAreaNames[] = $match;
    }
    $otherAreas = array_values(array_filter($areas, static fn($a) => $a !== $areaName && !in_array($a, $relatedAreaNames, true)));
  ?>
  <section class="page-hero area-seo-hero">
    <div class="container">
      <nav class="page-breadcrumb" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span>
        <a href="/portfolio#areas">Portfolio</a><span aria-hidden="true">/</span>
        <a href="/service-area">Service Areas</a><span aria-hidden="true">/</span>
        <span aria-current="page"><?= e($areaName) ?>, Jhansi</span>
      </nav>
      <span class="eyebrow">Doorstep Water Purifier Store &amp; Service &middot; <?= e($areaName) ?>, Jhansi</span>
      <h1>RO Purifier Service in <em><?= e($areaName) ?>, Jhansi.</em></h1>
      <p><?= e($profile['intro']) ?></p>
      <div class="page-hero-actions">
        <a class="button button-gold" href="tel:<?= e(site_phone()) ?>">Call <?= e($heroPhoneDisplay) ?></a>
        <a class="button button-inquiry" href="<?= e(wa($areaWaMsg)) ?>" target="_blank" rel="noopener noreferrer">WhatsApp in <?= e($areaName) ?></a>
        <a class="button button-outline" href="/products">Explore Purifiers &rarr;</a>
      </div>
      <div class="page-hero-note">
        <span aria-hidden="true">&#10022;</span> <?= e($profile['response_time']) ?> <i></i>
        <span aria-hidden="true">&#10003;</span> Service from ₹250 <i></i>
        <span aria-hidden="true">&#10003;</span> Genuine parts &amp; TDS check
      </div>
    </div>
  </section>

  <section class="section area-pillars-section" id="local-services">
    <div class="container">
      <div class="area-section-head">
        <span class="eyebrow">Core services in <?= e($areaName) ?></span>
        <h2>RO Repair, Installation &amp; <em>Maintenance in <?= e($areaName) ?></em></h2>
        <p>Transparent quotes, trained local technicians and multi-brand expertise across <?= e($areaName) ?>, Jhansi.</p>
      </div>

      <div class="area-pillars-grid">
        <article class="area-pillar-card">
          <span class="area-pillar-num">01</span>
          <div class="area-pillar-head">
            <h3>RO Repair &amp; Troubleshooting</h3>
            <span>Starts ₹250</span>
          </div>
          <p><?= e($profile['repair_note']) ?></p>
          <ul>
            <li>&#10003; Leakage, low flow &amp; pump repair</li>
            <li>&#10003; All major brands serviced</li>
            <li>&#10003; Raw vs. pure TDS check included</li>
          </ul>
          <a class="area-pillar-link" href="<?= e(wa('Hi, I need RO repair in ' . $areaName . ', Jhansi.')) ?>" target="_blank" rel="noopener noreferrer">Book repair in <?= e($areaName) ?> &rarr;</a>
        </article>

        <article class="area-pillar-card area-pillar-featured">
          <span class="area-pillar-num">02</span>
          <div class="area-pillar-head">
            <h3>RO Installation &amp; Sales</h3>
            <span>From ₹350</span>
          </div>
          <p><?= e($profile['install_note']) ?></p>
          <ul>
            <li>&#10003; New purifier &amp; online-purchase setup</li>
            <li>&#10003; RO uninstallation &amp; home shifting</li>
            <li>&#10003; Domestic &amp; commercial models</li>
          </ul>
          <a class="area-pillar-link" href="<?= e(wa('Hi, I need RO installation / new purifier in ' . $areaName . ', Jhansi.')) ?>" target="_blank" rel="noopener noreferrer">Book installation in <?= e($areaName) ?> &rarr;</a>
        </article>

        <article class="area-pillar-card">
          <span class="area-pillar-num">03</span>
          <div class="area-pillar-head">
            <h3>AMC &amp; Filter Maintenance</h3>
            <span>From ₹1,499/yr</span>
          </div>
          <p><?= e($profile['maintenance_note']) ?></p>
          <ul>
            <li>&#10003; Genuine spun, carbon &amp; RO membranes</li>
            <li>&#10003; Scheduled preventive visits</li>
            <li>&#10003; Priority breakdown support</li>
          </ul>
          <a class="area-pillar-link" href="<?= e(wa('Hi, I want AMC / filter maintenance details for ' . $areaName . ', Jhansi.')) ?>" target="_blank" rel="noopener noreferrer">Ask about AMC in <?= e($areaName) ?> &rarr;</a>
        </article>
      </div>
    </div>
  </section>

  <section class="section area-profile-section" id="local-coverage">
    <div class="container">
      <div class="area-section-head">
        <span class="eyebrow">Local service coverage</span>
        <h2>Water Quality &amp; Coverage in <em><?= e($areaName) ?>, Jhansi</em></h2>
        <p>Sub-localities &amp; landmarks covered: <?= e($profile['nearby']) ?>.</p>
      </div>
      <div class="area-info-grid">
        <article class="area-info-card">
          <small>Local Water Supply</small>
          <h3><?= e($profile['water_source']) ?></h3>
          <p>We measure raw inlet TDS at your kitchen tap before advising any filter or purifier.</p>
        </article>
        <article class="area-info-card">
          <small>Typical TDS Range</small>
          <h3><?= e($profile['tds_range']) ?></h3>
          <p>Matched membrane selection prevents premature scaling and keeps water taste sweet.</p>
        </article>
        <article class="area-info-card">
          <small>Recommended Purifier</small>
          <h3><?= e($profile['recommended']) ?></h3>
          <p>Available in compact wall-mounted, alkaline and commercial capacities.</p>
        </article>
        <article class="area-info-card">
          <small>Technician Availability</small>
          <h3><?= e($profile['response_time']) ?></h3>
          <p>Open daily 9:00 AM – 8:00 PM across <?= e($areaName) ?> and nearby lanes.</p>
        </article>
      </div>
    </div>
  </section>

  <?php
    $areaSlugKey = area_slug($areaName);
    $areaProductIndices = match ($areaSlugKey) {
      'medical-college-road', 'bundelkhand-university', 'kanpur-road', 'sadar-bazar' => [0, 1, 3],
      'gwalior-road' => [0, 4, 1],
      default => [0, 1, 2],
    };
    $areaProducts = [];
    foreach ($areaProductIndices as $idx) {
      if (isset($products[$idx])) $areaProducts[$idx] = $products[$idx];
    }
    if (!$areaProducts) $areaProducts = array_slice($products, 0, 3, true);
  ?>
  <section class="section area-products-section" id="local-products">
    <div class="container">
      <div class="area-section-head">
        <span class="eyebrow">Available in <?= e($areaName) ?></span>
        <h2>Recommended Water Purifiers for <em><?= e($areaName) ?></em></h2>
        <p>Delivered and installed in <?= e($areaName) ?>, Jhansi with raw water TDS testing and local warranty support.</p>
      </div>
      <div class="product-grid">
        <?php foreach ($areaProducts as $productIndex => $p): ?>
          <?php require dirname(__DIR__).'/app/includes/product-card.php'; ?>
        <?php endforeach ?>
      </div>
      <div class="catalog-more">
        <a class="button button-gold" href="/products">View all purifiers &amp; spares &rarr;</a>
      </div>
    </div>
  </section>

  <?php if (!empty($areaReviews)): ?>
    <section class="section area-reviews-section" id="local-reviews">
      <div class="container">
        <div class="area-section-head">
          <span class="eyebrow">Verified local feedback</span>
          <h2>Customer Reviews from <em><?= e($areaName) ?></em></h2>
          <p>Shared by homeowners and businesses we have served in <?= e($areaName) ?>, Jhansi.</p>
        </div>
        <div class="area-reviews-grid">
          <?php foreach ($areaReviews as $rev): ?>
            <article class="area-review-card">
              <div class="area-review-top">
                <span class="area-review-avatar"><?= e(strtoupper(substr(trim((string)$rev['name']), 0, 1) ?: 'S')) ?></span>
                <div>
                  <strong><?= e((string)$rev['name']) ?></strong>
                  <small><?= e((string)$rev['area']) ?></small>
                </div>
                <span class="area-review-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
              </div>
              <p>“<?= e((string)$rev['text']) ?>”</p>
              <span class="area-review-time"><?= e((string)($rev['time'] ?? 'Local customer')) ?></span>
            </article>
          <?php endforeach ?>
        </div>
      </div>
    </section>
  <?php endif ?>

  <section class="faq-section section area-faq-section" id="area-faq">
    <div class="container faq-layout">
      <div class="faq-intro">
        <span class="eyebrow"><?= e($areaName) ?> FAQs</span>
        <h2>Frequently asked questions in <em><?= e($areaName) ?></em></h2>
        <p>Need immediate RO assistance in <?= e($areaName) ?>, Jhansi? Call or message our local team directly.</p>
        <div class="area-faq-ctas">
          <a class="button button-gold" href="tel:<?= e(site_phone()) ?>">Call <?= e($heroPhoneDisplay) ?></a>
          <a class="button button-inquiry" href="<?= e(wa($areaWaMsg)) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us &rarr;</a>
        </div>
      </div>
      <div class="faq-list">
        <?php foreach ($profile['faqs'] as $i => $f): ?>
          <article class="faq-item <?= $i === 0 ? 'faq-open' : '' ?>">
            <button type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
              <span><?= e($f['q']) ?></span>
              <span>&#8964;</span>
            </button>
            <p <?= $i === 0 ? '' : 'hidden' ?>><?= e($f['a']) ?></p>
          </article>
        <?php endforeach ?>
      </div>
    </div>
  </section>

  <section class="section area-nearby-section">
    <div class="container">
      <div class="area-nearby-box">
        <div>
          <span class="eyebrow">Related Jhansi service areas</span>
          <h2>Explore nearby <em>Jhansi localities</em></h2>
        </div>
        <?php if ($relatedAreaNames): ?>
          <div class="area-nearby-group">
            <small>Closest to <?= e($areaName) ?>:</small>
            <div class="area-nearby-links">
              <?php foreach ($relatedAreaNames as $rel): ?>
                <a class="is-nearby" href="<?= e(area_url($rel)) ?>">RO Service in <?= e($rel) ?> &rarr;</a>
              <?php endforeach ?>
            </div>
          </div>
        <?php endif ?>
        <div class="area-nearby-group">
          <small>All Jhansi service zones:</small>
          <div class="area-nearby-links">
            <?php foreach ($otherAreas as $other): ?>
              <a href="<?= e(area_url($other)) ?>"><?= e($other) ?> &rarr;</a>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif ?>
</main>
<footer class="footer"><div class="container"><div class="footer-main"><div class="footer-about"><a class="brand brand-wordmark footer-wordmark" href="/"><span>ShreeJi</span><small>Enterprises</small></a><p>Local expertise for cleaner water. Serving homes and businesses across Jhansi with purifier sales, installation and care.</p><a class="footer-wa" href="<?= e(wa()) ?>" target="_blank" rel="noopener noreferrer">◉ Chat on WhatsApp</a></div><div class="footer-col"><h3>Explore</h3><?php foreach(['Our services'=>'/services','Purifiers'=>'/products','AMC plans'=>'/services#amc','Service areas'=>'/portfolio#areas','Customer reviews'=>'/testimonials','FAQs'=>'/testimonials#faq'] as $l=>$url): ?><a href="<?= e($url) ?>"><?= e($l) ?></a><?php endforeach ?></div><div class="footer-col"><h3>Our services</h3><?php foreach(array_slice($services,0,5) as $s): ?><a href="/services"><?= e($s['title']) ?></a><?php endforeach ?><a href="/contact#contact">Commercial RO solutions</a></div><div class="footer-col"><h3>Areas we serve</h3><?php foreach($areas as $a): ?><a href="<?= e(area_url($a)) ?>"><?= e($a) ?></a><?php endforeach ?></div><div class="footer-contact"><h3>Here when you need us</h3><a href="tel:<?= e(site_phone()) ?>">☎ <?= e(site_phone()) ?></a><span>◷ Daily, 9:00 AM – 8:00 PM</span><span>⌖ <?= e($settings['address']) ?></span></div></div><div class="footer-bottom"><span>© <?= date('Y') ?> <?= e($settings['site_name']) ?>. All rights reserved.</span><span><?= e($settings['footer_note']) ?></span></div></div></footer><div class="floating-actions" role="group" aria-label="Quick contact"><a class="float-call-pill" href="tel:<?= e(site_phone()) ?>" aria-label="<?= e($settings['hero_phone_label']) ?>: <?= e($heroPhoneDisplay ?? site_phone()) ?>"><span class="float-call-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7.1 3.8 10 3.2l1.7 4.2-2.1 1.7a15.1 15.1 0 0 0 5.3 5.3l1.7-2.1 4.2 1.7-.6 2.9a3 3 0 0 1-3.3 2.4C9.8 18.2 5.8 14.2 4.7 7.1a3 3 0 0 1 2.4-3.3Z"/></svg></span><span class="float-call-copy"><small><?= e($settings['hero_phone_label']) ?></small><strong><?= e($heroPhoneDisplay ?? site_phone()) ?></strong></span><span class="float-call-arrow" aria-hidden="true">&rarr;</span></a><a class="float-whatsapp" href="<?= e(wa()) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 4.3a11.3 11.3 0 0 0-9.7 17.1L5 27l5.8-1.3A11.3 11.3 0 1 0 16 4.3Z"/><path d="M12.1 10.3c-.3-.7-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.4-1.6 1.5-1.6 3.7s1.6 4.3 1.8 4.6c.2.3 3.1 4.9 7.6 6.1 3.8 1 4.6-.7 5.5-1.4.9-.8 1.1-1.5 1-1.8-.1-.3-.4-.4-.8-.6l-2.6-1.2c-.4-.2-.7-.3-1 .2-.3.4-1.1 1.3-1.4 1.6-.3.3-.5.3-.9.1-.4-.2-1.8-.7-3.4-2.1-1.3-1.1-2.1-2.5-2.4-2.9-.2-.4 0-.6.2-.8l.7-.8c.2-.3.3-.5.5-.8.1-.3.1-.6 0-.8l-1.2-2.9Z"/></svg></a></div><script src="/assets/js/main.js" defer></script></body></html>
