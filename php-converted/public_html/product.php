<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/config/config.php';
require_once dirname(__DIR__).'/app/helpers/functions.php';
require_once dirname(__DIR__).'/app/data/content.php';

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '' && !empty($products)) {
  header('Location: /products', true, 302);
  exit;
}

$found = find_product_by_slug($products, $slug);
if ($found === null) {
  http_response_code(404);
}

$pageKey = 'products';
$heroPhoneDisplay = preg_replace('/^(\+91)(\d{5})(\d{5})$/', '$1 $2 $3', site_phone()) ?: site_phone();
$pageTitles = ['home'=>'Water Purifier Solutions in Jhansi','services'=>'RO Services & AMC Plans in Jhansi','products'=>'Water Purifiers & RO Products in Jhansi','portfolio'=>'Our Installations & Service Portfolio','testimonials'=>'Customer Reviews & FAQs','contact'=>'Book RO Service in Jhansi'];

if ($found !== null) {
  [$productIndex, $rawProduct] = $found;
  $product = product_details($rawProduct, $productIndex);
  $pageTitle = $product['name'] . ' | ' . $settings['site_name'];
  $description = $product['summary'];
  $pageUrl = rtrim(SITE_URL, '/') . product_url($rawProduct, $productIndex);
} else {
  $product = null;
  $pageTitle = 'Product Not Found | ' . $settings['site_name'];
  $description = 'Explore water purifiers, commercial RO systems and genuine spare parts in Jhansi.';
  $pageUrl = rtrim(SITE_URL, '/') . '/products';
}

require dirname(__DIR__).'/app/includes/head.php';
require dirname(__DIR__).'/app/includes/header.php';
?>
<main class="page-main page-product">
<?php if ($product === null): ?>
  <section class="page-hero product-not-found-hero">
    <div class="container">
      <nav class="page-breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/products">Products</a><span aria-hidden="true">/</span><span aria-current="page">Not found</span></nav>
      <span class="eyebrow">Catalog</span>
      <h1>Product not <em>found.</em></h1>
      <p>The product you requested may have been updated or moved. Browse our current purifiers and RO spares below.</p>
      <a class="button button-gold" href="/products">Browse all products →</a>
    </div>
  </section>
<?php else: ?>
  <?php
    $galleryUrls = array_map('asset_image_url', $product['images']);
    $isQuotePrice = ($product['price'] === '' || strcasecmp($product['price'], 'Request price') === 0);
    $inquiryMsg = 'Hi, I would like to inquire about ' . $product['name'] . ' (' . $product['type'] . ', ' . $product['capacity'] . '). Please share the best price, warranty and installation details.';
    $relatedProducts = [];
    foreach ($products as $idx => $candidate) {
      if ((int)$idx === $productIndex) continue;
      $relatedProducts[(int)$idx] = $candidate;
      if (count($relatedProducts) >= 3) break;
    }
  ?>
  <section class="product-detail-hero">
    <div class="container">
      <div class="product-detail-topbar">
        <nav class="page-breadcrumb" aria-label="Breadcrumb">
          <a href="/">Home</a><span aria-hidden="true">/</span>
          <a href="/products">Products</a><span aria-hidden="true">/</span>
          <span aria-current="page"><?= e($product['name']) ?></span>
        </nav>
        <a class="product-back-link" href="/products">← Back to products</a>
      </div>

      <div class="product-detail-grid">
        <div class="product-gallery" data-gallery>
          <div class="product-gallery-stage">
            <img id="product-main-image" src="<?= e($galleryUrls[0]) ?>" alt="<?= e($product['name']) ?> — view 1">
            <span class="product-badge"><?= e($product['tag']) ?></span>
            <?php if (count($galleryUrls) > 1): ?>
              <button type="button" class="gallery-nav gallery-prev" aria-label="Previous product photo">‹</button>
              <button type="button" class="gallery-nav gallery-next" aria-label="Next product photo">›</button>
              <span class="gallery-counter" id="gallery-counter">1 / <?= count($galleryUrls) ?></span>
            <?php endif ?>
          </div>
          <?php if (count($galleryUrls) > 1): ?>
            <div class="product-thumbs" role="tablist" aria-label="Product image gallery">
              <?php foreach ($galleryUrls as $gi => $imgUrl): ?>
                <button type="button"
                  class="product-thumb <?= $gi === 0 ? 'is-active' : '' ?>"
                  data-src="<?= e($imgUrl) ?>"
                  data-alt="<?= e($product['name'] . ' — view ' . ($gi + 1)) ?>"
                  data-index="<?= $gi ?>"
                  aria-label="Show image <?= $gi + 1 ?>"
                  aria-selected="<?= $gi === 0 ? 'true' : 'false' ?>">
                  <img src="<?= e($imgUrl) ?>" alt="">
                </button>
              <?php endforeach ?>
            </div>
          <?php endif ?>
        </div>

        <div class="product-summary-panel">
          <div class="product-detail-badges">
            <span class="product-type"><?= e($product['type']) ?></span>
            <span class="product-cap-pill"><?= e($product['capacity']) ?></span>
          </div>
          <h1><?= e($product['name']) ?></h1>
          <p class="product-detail-lead"><?= e($product['summary']) ?></p>

          <div class="product-price-box">
            <div>
              <small><?= $isQuotePrice ? 'Availability & pricing' : 'Indicative price' ?></small>
              <strong><?= $isQuotePrice ? 'Ask for best Jhansi price' : e($product['price']) ?></strong>
            </div>
            <span class="price-box-note">✓ Free water TDS check &amp; quote</span>
          </div>

          <div class="product-highlight-grid">
            <div><small>Ideal for</small><b><?= e($product['ideal_for']) ?></b></div>
            <div><small>Warranty &amp; care</small><b><?= e($product['warranty']) ?></b></div>
            <div><small>Service coverage</small><b>Same-day support in Jhansi</b></div>
            <div><small>Spare parts</small><b>Genuine filters available</b></div>
          </div>

          <div class="product-detail-ctas">
            <a class="button-inquiry button-inquiry-lg" href="<?= e(wa($inquiryMsg)) ?>" target="_blank" rel="noopener noreferrer">
              <svg viewBox="0 0 32 32" width="18" height="18" aria-hidden="true"><path d="M16 4.3a11.3 11.3 0 0 0-9.7 17.1L5 27l5.8-1.3A11.3 11.3 0 1 0 16 4.3Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12.1 10.3c-.3-.7-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.4-1.6 1.5-1.6 3.7s1.6 4.3 1.8 4.6c.2.3 3.1 4.9 7.6 6.1 3.8 1 4.6-.7 5.5-1.4.9-.8 1.1-1.5 1-1.8-.1-.3-.4-.4-.8-.6l-2.6-1.2c-.4-.2-.7-.3-1 .2-.3.4-1.1 1.3-1.4 1.6-.3.3-.5.3-.9.1-.4-.2-1.8-.7-3.4-2.1-1.3-1.1-2.1-2.5-2.4-2.9-.2-.4 0-.6.2-.8l.7-.8c.2-.3.3-.5.5-.8.1-.3.1-.6 0-.8l-1.2-2.9Z" fill="currentColor"/></svg>
              Inquire on WhatsApp
            </a>
            <a class="button button-gold" href="tel:<?= e(site_phone()) ?>">Call <?= e($heroPhoneDisplay) ?></a>
            <a class="button button-outline" href="/contact#booking-form">Book free demo / setup</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section product-info-section">
    <div class="container product-info-layout">
      <div class="product-info-card">
        <span class="eyebrow">Overview &amp; performance</span>
        <h2>About <?= e($product['name']) ?></h2>
        <p class="product-long-desc"><?= e($product['description']) ?></p>

        <h3>Key features &amp; highlights</h3>
        <ul class="product-feature-list">
          <?php foreach ($product['features'] as $feature): ?>
            <li><span aria-hidden="true">✓</span> <?= e($feature) ?></li>
          <?php endforeach ?>
        </ul>
      </div>

      <aside class="product-specs-card">
        <span class="eyebrow">Technical details</span>
        <h2>Specifications</h2>
        <dl class="product-spec-list">
          <?php foreach ($product['specs'] as $specLabel => $specValue): ?>
            <div>
              <dt><?= e((string)$specLabel) ?></dt>
              <dd><?= e((string)$specValue) ?></dd>
            </div>
          <?php endforeach ?>
        </dl>

        <div class="product-support-box">
          <strong>Local Jhansi installation &amp; AMC</strong>
          <p>We test your raw water TDS first, install cleanly and stock genuine replacement filters &amp; membranes year-round.</p>
          <a class="text-link" href="/services#amc">Explore AMC plans →</a>
        </div>
      </aside>
    </div>
  </section>

  <?php if ($relatedProducts): ?>
    <section class="section catalog-section related-products-section">
      <div class="container">
        <div class="related-header">
          <div>
            <span class="eyebrow">More water solutions</span>
            <h2>Explore other products</h2>
          </div>
          <a class="button button-outline" href="/products">View all products →</a>
        </div>
        <div class="product-grid">
          <?php foreach ($relatedProducts as $productIndex => $p): ?>
            <?php require dirname(__DIR__).'/app/includes/product-card.php'; ?>
          <?php endforeach ?>
        </div>
      </div>
    </section>
  <?php endif ?>
<?php endif ?>
</main>
<footer class="footer"><div class="container"><div class="footer-main"><div class="footer-about"><a class="brand brand-wordmark footer-wordmark" href="/"><span>ShreeJi</span><small>Enterprises</small></a><p>Local expertise for cleaner water. Serving homes and businesses across Jhansi with purifier sales, installation and care.</p><a class="footer-wa" href="<?= e(wa()) ?>" target="_blank" rel="noopener noreferrer">◉ Chat on WhatsApp</a></div><div class="footer-col"><h3>Explore</h3><?php foreach(['Our services'=>'/services','Purifiers'=>'/products','AMC plans'=>'/services#amc','Service areas'=>'/portfolio#areas','Customer reviews'=>'/testimonials','FAQs'=>'/testimonials#faq'] as $l=>$url): ?><a href="<?= e($url) ?>"><?= e($l) ?></a><?php endforeach ?></div><div class="footer-col"><h3>Our services</h3><?php foreach(array_slice($services,0,5) as $s): ?><a href="/services"><?= e($s['title']) ?></a><?php endforeach ?><a href="/contact#contact">Commercial RO solutions</a></div><div class="footer-col"><h3>Areas we serve</h3><?php foreach($areas as $a): ?><a href="<?= e(area_url($a)) ?>"><?= e($a) ?></a><?php endforeach ?></div><div class="footer-contact"><h3>Here when you need us</h3><a href="tel:<?= e(site_phone()) ?>">☎ <?= e(site_phone()) ?></a><span>◷ Daily, 9:00 AM – 8:00 PM</span><span>⌖ <?= e($settings['address']) ?></span></div></div><div class="footer-bottom"><span>© <?= date('Y') ?> <?= e($settings['site_name']) ?>. All rights reserved.</span><span><?= e($settings['footer_note']) ?></span></div></div></footer><div class="floating-actions" role="group" aria-label="Quick contact"><a class="float-call-pill" href="tel:<?= e(site_phone()) ?>" aria-label="<?= e($settings['hero_phone_label']) ?>: <?= e($heroPhoneDisplay ?? site_phone()) ?>"><span class="float-call-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7.1 3.8 10 3.2l1.7 4.2-2.1 1.7a15.1 15.1 0 0 0 5.3 5.3l1.7-2.1 4.2 1.7-.6 2.9a3 3 0 0 1-3.3 2.4C9.8 18.2 5.8 14.2 4.7 7.1a3 3 0 0 1 2.4-3.3Z"/></svg></span><span class="float-call-copy"><small><?= e($settings['hero_phone_label']) ?></small><strong><?= e($heroPhoneDisplay ?? site_phone()) ?></strong></span><span class="float-call-arrow" aria-hidden="true">&rarr;</span></a><a class="float-whatsapp" href="<?= e(wa()) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 4.3a11.3 11.3 0 0 0-9.7 17.1L5 27l5.8-1.3A11.3 11.3 0 1 0 16 4.3Z"/><path d="M12.1 10.3c-.3-.7-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.4-1.6 1.5-1.6 3.7s1.6 4.3 1.8 4.6c.2.3 3.1 4.9 7.6 6.1 3.8 1 4.6-.7 5.5-1.4.9-.8 1.1-1.5 1-1.8-.1-.3-.4-.4-.8-.6l-2.6-1.2c-.4-.2-.7-.3-1 .2-.3.4-1.1 1.3-1.4 1.6-.3.3-.5.3-.9.1-.4-.2-1.8-.7-3.4-2.1-1.3-1.1-2.1-2.5-2.4-2.9-.2-.4 0-.6.2-.8l.7-.8c.2-.3.3-.5.5-.8.1-.3.1-.6 0-.8l-1.2-2.9Z"/></svg></a></div><script src="/assets/js/main.js" defer></script></body></html>
