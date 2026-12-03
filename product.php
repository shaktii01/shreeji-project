<?php
declare(strict_types=1);
require_once __DIR__.'/app/config/config.php';
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';

$slugParam = $_GET['slug'] ?? '';
$slug = is_string($slugParam) ? trim($slugParam) : '';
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
$pageTitles = ['home'=>cms_text('product', 'text_c067c6a15fbd'),'services'=>cms_text('product', 'text_e11543770929'),'products'=>cms_text('product', 'text_d06a7104e67f'),'portfolio'=>cms_text('product', 'text_23edc164e2de'),'testimonials'=>cms_text('product', 'text_12ba87ff3ac5'),'contact'=>cms_text('product', 'text_6975275cae6b')];

if ($found !== null) {
  [$productIndex, $rawProduct] = $found;
  $product = product_details($rawProduct, $productIndex);
  $pageTitle = $product['name'] . ' | ' . $settings['site_name'];
  $description = $product['summary'];
  $pageUrl = rtrim(SITE_URL, '/') . product_url($rawProduct, $productIndex);
} else {
  $product = null;
  $pageTitle = cms_text('product', 'text_038712c4e3a5') . $settings['site_name'];
  $description = cms_text('product', 'text_d7a96057be41');
  $pageUrl = rtrim(SITE_URL, '/') . '/products';
}

require __DIR__.'/app/includes/head.php';
require __DIR__.'/app/includes/header.php';
?>
<main class="page-main page-product">
<?php if ($product === null): ?>
  <section class="page-hero product-not-found-hero">
    <div class="container">
      <nav class="page-breadcrumb" aria-label="<?= e(cms_text('product', 'aria-label_2bd873d6c734')) ?>"><a href="<?= e(cms_text('product', 'url_8a5edab28263')) ?>"><?= e(cms_text('product', 'text_3a78695388b3')) ?></a><span aria-hidden="true">/</span><a href="<?= e(cms_text('product', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('product', 'text_4edc8bfafc6b')) ?></a><span aria-hidden="true">/</span><span aria-current="page"><?= e(cms_text('product', 'text_e3ebaa16dd9d')) ?></span></nav>
      <span class="eyebrow"><?= e(cms_text('product', 'text_3877d14889a9')) ?></span>
      <h1><?= e(cms_text('product', 'text_2fc7efa32637')) ?> <em><?= e(cms_text('product', 'text_ddbb38711e20')) ?></em></h1>
      <p><?= e(cms_text('product', 'text_2a6d72281afe')) ?></p>
      <a class="button button-gold" href="<?= e(cms_text('product', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('product', 'text_03abec8073ef')) ?></a>
    </div>
  </section>
<?php else: ?>
  <?php
    $galleryUrls = array_map('asset_image_url', $product['images']);
    $isQuotePrice = ($product['price'] === '' || strcasecmp($product['price'], cms_text('product', 'text_090647400ee2')) === 0);
    $inquiryMsg = cms_text('product', 'text_18a2d938e127') . $product['name'] . ' (' . $product['type'] . ', ' . $product['capacity'] . '). Please share the best price, warranty and installation details.';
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
        <nav class="page-breadcrumb" aria-label="<?= e(cms_text('product', 'aria-label_2bd873d6c734')) ?>">
          <a href="<?= e(cms_text('product', 'url_8a5edab28263')) ?>"><?= e(cms_text('product', 'text_3a78695388b3')) ?></a><span aria-hidden="true">/</span>
          <a href="<?= e(cms_text('product', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('product', 'text_4edc8bfafc6b')) ?></a><span aria-hidden="true">/</span>
          <span aria-current="page"><?= e($product['name']) ?></span>
        </nav>
        <a class="product-back-link" href="<?= e(cms_text('product', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('product', 'text_3ec29b1f2799')) ?></a>
      </div>

      <div class="product-detail-grid">
        <div class="product-gallery" data-gallery>
          <div class="product-gallery-stage">
            <img id="product-main-image" src="<?= e($galleryUrls[0]) ?>" alt="<?= e($product['name']) ?> — view 1">
            <span class="product-badge"><?= e($product['tag']) ?></span>
            <?php if (count($galleryUrls) > 1): ?>
              <button type="button" class="gallery-nav gallery-prev" aria-label="<?= e(cms_text('product', 'aria-label_56bac411aa18')) ?>">‹</button>
              <button type="button" class="gallery-nav gallery-next" aria-label="<?= e(cms_text('product', 'aria-label_e4757e09c48d')) ?>">›</button>
              <span class="gallery-counter" id="gallery-counter"><?= e(cms_text('product', 'text_c9e0a58bb172')) ?> <?= count($galleryUrls) ?></span>
            <?php endif ?>
          </div>
          <?php if (count($galleryUrls) > 1): ?>
            <div class="product-thumbs" role="tablist" aria-label="<?= e(cms_text('product', 'aria-label_7e49c804d41f')) ?>">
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
              <small><?= $isQuotePrice ? e(cms_text('product', 'text_afeaa4d71386')) : e(cms_text('product', 'text_7926b75f4e2d')) ?></small>
              <strong><?= $isQuotePrice ? e(cms_text('product', 'text_3b763cca051d')) : e($product['price']) ?></strong>
            </div>
            <span class="price-box-note"><?= e(cms_text('product', 'text_42a6bc864b44')) ?></span>
          </div>

          <div class="product-highlight-grid">
            <div><small><?= e(cms_text('product', 'text_f7cb5647f0c5')) ?></small><b><?= e($product['ideal_for']) ?></b></div>
            <div><small><?= e(cms_text('product', 'text_a26292d112f1')) ?></small><b><?= e($product['warranty']) ?></b></div>
            <div><small><?= e(cms_text('product', 'text_8b457c88a90d')) ?></small><b><?= e(cms_text('product', 'text_c515c87c6e2a')) ?></b></div>
            <div><small><?= e(cms_text('product', 'text_177b75ded649')) ?></small><b><?= e(cms_text('product', 'text_78dd9057a29b')) ?></b></div>
          </div>

          <div class="product-detail-ctas">
            <a class="button-inquiry button-inquiry-lg" href="<?= e(wa($inquiryMsg)) ?>" target="_blank" rel="noopener noreferrer">
              <svg viewBox="0 0 32 32" width="18" height="18" aria-hidden="true"><path d="M16 4.3a11.3 11.3 0 0 0-9.7 17.1L5 27l5.8-1.3A11.3 11.3 0 1 0 16 4.3Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12.1 10.3c-.3-.7-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.4-1.6 1.5-1.6 3.7s1.6 4.3 1.8 4.6c.2.3 3.1 4.9 7.6 6.1 3.8 1 4.6-.7 5.5-1.4.9-.8 1.1-1.5 1-1.8-.1-.3-.4-.4-.8-.6l-2.6-1.2c-.4-.2-.7-.3-1 .2-.3.4-1.1 1.3-1.4 1.6-.3.3-.5.3-.9.1-.4-.2-1.8-.7-3.4-2.1-1.3-1.1-2.1-2.5-2.4-2.9-.2-.4 0-.6.2-.8l.7-.8c.2-.3.3-.5.5-.8.1-.3.1-.6 0-.8l-1.2-2.9Z" fill="currentColor"/></svg>
              <?= e(cms_text('product', 'text_24cc8c93e4e8')) ?>
            </a>
            <a class="button button-gold" href="<?= e(site_phone_url()) ?>"><?= e(cms_text('product', 'text_d6e645b7d2b2')) ?> <?= e($heroPhoneDisplay) ?></a>
            <a class="button button-outline" href="<?= e(cms_text('product', 'url_30a0ff222f44')) ?>"><?= e(cms_text('product', 'text_f27f875689f4')) ?></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section product-info-section">
    <div class="container product-info-layout">
      <div class="product-info-card">
        <span class="eyebrow"><?= e(cms_text('product', 'text_cad67a5ee935')) ?></span>
        <h2><?= e(cms_text('product', 'text_4efca0d10c5f')) ?> <?= e($product['name']) ?></h2>
        <p class="product-long-desc"><?= e($product['description']) ?></p>

        <h3><?= e(cms_text('product', 'text_b23dfe9d7754')) ?></h3>
        <ul class="product-feature-list">
          <?php foreach ($product['features'] as $feature): ?>
            <li><span aria-hidden="true">✓</span> <?= e($feature) ?></li>
          <?php endforeach ?>
        </ul>
      </div>

      <aside class="product-specs-card">
        <span class="eyebrow"><?= e(cms_text('product', 'text_890ab358a55d')) ?></span>
        <h2><?= e(cms_text('product', 'text_015b4e0a76e5')) ?></h2>
        <dl class="product-spec-list">
          <?php foreach ($product['specs'] as $specLabel => $specValue): ?>
            <div>
              <dt><?= e((string)$specLabel) ?></dt>
              <dd><?= e((string)$specValue) ?></dd>
            </div>
          <?php endforeach ?>
        </dl>

        <div class="product-support-box">
          <strong><?= e(cms_text('product', 'text_281f864a6c0a')) ?></strong>
          <p><?= e(cms_text('product', 'text_6111d6ea2552')) ?></p>
          <a class="text-link" href="<?= e(cms_text('product', 'url_55e62b5cb582')) ?>"><?= e(cms_text('product', 'text_1814e33b578b')) ?></a>
        </div>
      </aside>
    </div>
  </section>

  <?php if ($relatedProducts): ?>
    <section class="section catalog-section related-products-section">
      <div class="container">
        <div class="related-header">
          <div>
            <span class="eyebrow"><?= e(cms_text('product', 'text_d4a49bc88c00')) ?></span>
            <h2><?= e(cms_text('product', 'text_a14448bd0ee0')) ?></h2>
          </div>
          <a class="button button-outline" href="<?= e(cms_text('product', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('product', 'text_f79f9b190368')) ?></a>
        </div>
        <div class="product-grid">
          <?php foreach ($relatedProducts as $productIndex => $p): ?>
            <?php require __DIR__.'/app/includes/product-card.php'; ?>
          <?php endforeach ?>
        </div>
      </div>
    </section>
  <?php endif ?>
<?php endif ?>
</main>
<?php require __DIR__.'/app/includes/footer.php'; ?>
