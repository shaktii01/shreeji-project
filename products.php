<?php
declare(strict_types=1);
require_once __DIR__.'/app/config/config.php';
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';
$pageKey='products'; $heroPhoneDisplay=preg_replace('/^(\\+91)(\\d{5})(\\d{5})$/','$1 $2 $3',site_phone()) ?: site_phone(); $pageDetails=$content['page_details']['products']; $pageTitles=['home'=>cms_text('products', 'text_c067c6a15fbd'),'services'=>cms_text('products', 'text_e11543770929'),'products'=>cms_text('products', 'text_d06a7104e67f'),'portfolio'=>cms_text('products', 'text_23edc164e2de'),'testimonials'=>cms_text('products', 'text_12ba87ff3ac5'),'contact'=>cms_text('products', 'text_6975275cae6b')];
require __DIR__.'/app/includes/head.php'; require __DIR__.'/app/includes/header.php';
function heading(string $eyebrow,string $title,string $accent,string $desc): void { ?><div class="section-heading"><span class="eyebrow"><?= e($eyebrow) ?></span><h2><?= e($title) ?> <em><?= e($accent) ?></em></h2><span class="heading-mark"></span><p><?= e($desc) ?></p></div><?php }
?>
<main class="page-main page-products">
<section class="page-hero"><div class="container"><nav class="page-breadcrumb" aria-label="<?= e(cms_text('products', 'aria-label_2bd873d6c734')) ?>"><a href="<?= e(cms_text('products', 'url_8a5edab28263')) ?>"><?= e(cms_text('products', 'text_3a78695388b3')) ?></a><span aria-hidden="true">/</span><span aria-current="page"><?= e(cms_text('products', 'text_4edc8bfafc6b')) ?></span></nav><span class="eyebrow"><?= e($settings['page_products_eyebrow']) ?></span><h1><?= e($settings['page_products_title']) ?> <em><?= e($settings['page_products_accent']) ?></em></h1><p><?= e($settings['page_products_intro']) ?></p><div class="page-hero-actions"><a class="button button-inquiry" href="<?= e(wa(cms_text('products', 'text_efb51bf1705e'))) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('products', 'text_7a43f716436b')) ?></a><a class="button button-gold" href="<?= e(cms_text('products', 'url_30a0ff222f44')) ?>"><?= e(cms_text('products', 'text_aa0f30db4a07')) ?></a></div></div></section>
<<<<<<< HEAD
<section class="section catalog-section" id="catalog">
  <div class="container">
    <div class="catalog-header-compact">
      <div>
        <span class="eyebrow"><?= e($settings['catalog_eyebrow']) ?></span>
        <h2><?= e($settings['catalog_title']) ?> <em><?= e($settings['catalog_accent']) ?></em></h2>
      </div>
      <p><?= e($settings['catalog_intro']) ?></p>
    </div>
    <?php if($products): ?>
      <div class="catalog-toolbar">
        <label class="catalog-search"><span aria-hidden="true">⌕</span>
          <input id="catalog-search" type="search" placeholder="<?= e(cms_text('products', 'placeholder_da5e48d97cea')) ?>" aria-label="<?= e(cms_text('products', 'aria-label_efab2803a994')) ?>">
        </label>
        <div class="catalog-filters" role="group" aria-label="<?= e(cms_text('products', 'aria-label_f5a1a760a9b5')) ?>">
          <button class="active" type="button" data-filter="all" aria-pressed="true">All products <span><?= count($products) ?></span></button>
          <?php $productCategories=array_values(array_unique(array_filter(array_map(static fn(array $product): string=>trim((string)$product['type']),$products)))); sort($productCategories,SORT_NATURAL|SORT_FLAG_CASE); foreach($productCategories as $category): $categoryCount=count(array_filter($products,static fn(array $product): bool=>mb_strtolower(trim((string)$product['type']))===mb_strtolower($category))); ?>
            <button type="button" data-filter="category" data-category="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?> <span><?= $categoryCount ?></span></button>
          <?php endforeach ?>
        </div>
      </div>
      <p class="catalog-result-count" role="status"><?= count($products) ?> <?= count($products)===1?'product':'products' ?></p>
      <div class="product-grid"><?php foreach($products as $productIndex=>$p): ?><?php require __DIR__.'/app/includes/product-card.php'; ?><?php endforeach ?></div>
    <?php endif ?>
    <div class="catalog-empty" <?= $products?'hidden':'' ?>>
      <p><?= e($settings['catalog_empty']) ?></p>
      <?php if($products): ?><button class="button button-details" type="button" id="catalog-clear">Clear filters</button><?php endif ?>
    </div>
  </div>
</section>
=======
<section class="section catalog-section" id="catalog"><div class="container"><div class="catalog-header-compact"><div><span class="eyebrow"><?= e($settings['catalog_eyebrow']) ?></span><h2><?= e($settings['catalog_title']) ?> <em><?= e($settings['catalog_accent']) ?></em></h2></div><p><?= e($settings['catalog_intro']) ?></p></div><div class="catalog-toolbar"><div class="catalog-filters" aria-label="<?= e(cms_text('products', 'aria-label_f5a1a760a9b5')) ?>"><button class="active" type="button" data-filter="all"><?= e(cms_text('products', 'text_6ddbebadc070')) ?><?= count($products) ?>)</button><button type="button" data-filter="ro"><?= e(cms_text('products', 'text_a8b11100a381')) ?></button><button type="button" data-filter="8l"><?= e(cms_text('products', 'text_dfb2e23a23b0')) ?></button><button type="button" data-filter="commercial"><?= e(cms_text('products', 'text_ea7d0b763435')) ?></button><button type="button" data-filter="spares"><?= e(cms_text('products', 'text_5eb5b224a138')) ?></button></div><label class="catalog-search">⌕ <input id="catalog-search" placeholder="<?= e(cms_text('products', 'placeholder_da5e48d97cea')) ?>" aria-label="<?= e(cms_text('products', 'aria-label_efab2803a994')) ?>"></label></div><div class="product-grid"><?php foreach($products as $productIndex=>$p): ?><?php require __DIR__.'/app/includes/product-card.php'; ?><?php endforeach ?></div><div class="catalog-empty" hidden><?= e($settings['catalog_empty']) ?></div></div></section>
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
<section class="brand-strip" id="brands"><div class="container brand-inner"><div><span class="eyebrow"><?= e(cms_text('products', 'text_54a3ea5fc082')) ?></span><h2><?= e(cms_text('products', 'text_a2a0da23c276')) ?> <em><?= e(cms_text('products', 'text_fad62f92fc96')) ?></em></h2></div><div class="brand-logos" aria-label="<?= e(cms_text('products', 'aria-label_c830117098a5')) ?>"><?php foreach($settings['brands'] as $brand): ?><span><?= e($brand) ?></span><?php endforeach ?></div></div></section>


<section class="detail-section section"><div class="container"><div class="detail-heading"><span class="eyebrow"><?= e($pageDetails['eyebrow']) ?></span><h2><?= e($pageDetails['title']) ?> <em><?= e($pageDetails['accent']) ?></em></h2><p><?= e($pageDetails['intro']) ?></p></div><div class="detail-grid four"><article class="detail-card"><span class="detail-icon"><?= e(cms_text('products', 'text_938db8c9f82c')) ?></span><h3><?= e($pageDetails['cards'][0]['title']) ?></h3><p><?= e($pageDetails['cards'][0]['text']) ?></p></article><article class="detail-card"><span class="detail-icon"><?= e(cms_text('products', 'text_a953f09a1b6b')) ?></span><h3><?= e($pageDetails['cards'][1]['title']) ?></h3><p><?= e($pageDetails['cards'][1]['text']) ?></p></article><article class="detail-card"><span class="detail-icon"><?= e(cms_text('products', 'text_0b8efa5a3bf1')) ?></span><h3><?= e($pageDetails['cards'][2]['title']) ?></h3><p><?= e($pageDetails['cards'][2]['text']) ?></p></article><article class="detail-card"><span class="detail-icon"><?= e(cms_text('products', 'text_6cd5b6e51936')) ?></span><h3><?= e($pageDetails['cards'][3]['title']) ?></h3><p><?= e($pageDetails['cards'][3]['text']) ?></p></article></div><div class="detail-callout"><div><b><?= e($pageDetails['cta_title']) ?></b><span><?= e($pageDetails['cta_text']) ?></span></div><a class="button button-gold" href="<?= e(cms_text('products', 'url_30a0ff222f44')) ?>"><?= e($pageDetails['cta_label']) ?> <span aria-hidden="true"><?= e(cms_text('products', 'text_161660030aa6')) ?></span></a></div></div></section>
</main>
<?php require __DIR__.'/app/includes/footer.php'; ?>
