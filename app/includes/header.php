<?php
$rawSiteName = trim((string)($settings['site_name'] ?? 'Shree Ji Enterprises'));
if (preg_match('/^shree\s*ji\s+enterprises$/i', $rawSiteName)) {
  $brandMain = 'SHREEJI';
  $brandSub = 'ENTERPRISES';
} elseif (str_contains($rawSiteName, ' ')) {
  $brandParts = preg_split('/\s+/', $rawSiteName) ?: [$rawSiteName];
  $brandSub = strtoupper((string)array_pop($brandParts));
  $brandMain = strtoupper(implode(' ', $brandParts));
} else {
  $brandMain = strtoupper($rawSiteName);
  $brandSub = '';
}
$primaryNav = $content['navigation'];
$headerPhoneLabel = preg_replace('/^(\+91)(\d{5})(\d{5})$/', '$1 $2 $3', site_phone()) ?: site_phone();
$currentPage = $pageKey ?? 'home';
$isNavActive = static fn(string $key): bool => $currentPage === $key || ($currentPage === 'product' && $key === 'products');
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand brand-wordmark" href="<?= e(cms_text('header', 'url_8a5edab28263')) ?>" aria-label="<?= e($rawSiteName) ?> home">
      <?php if($content['design']['logo']!==''): ?><img class="admin-logo" src="<?= e(asset_image_url($content['design']['logo'])) ?>" alt="<?= e($rawSiteName) ?>"><?php else: ?><span class="brand-name"><strong><?= e($brandMain) ?></strong><?php if ($brandSub !== ''): ?><small><?= e($brandSub) ?></small><?php endif ?></span><?php endif ?>
    </a>
    <nav class="desktop-nav" aria-label="<?= e(cms_text('header', 'aria-label_eb355944b92d')) ?>">
      <?php foreach ($primaryNav as $item): ?>
        <a href="<?= e($item['url']) ?>" <?= $isNavActive($item['key']) ? 'aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
      <?php endforeach ?>
    </nav>
    <div class="header-actions">
      <a class="button header-whatsapp" href="<?= e(wa()) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(cms_text('header', 'aria-label_80f6ac1699e6')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
        <span><?= e(cms_text('header', 'text_6a40edf1fc87')) ?></span>
      </a>
      <a class="button button-gold header-book" href="<?= e(cms_text('header', 'url_30a0ff222f44')) ?>"><?= e(cms_text('header', 'text_32ac778a7f52')) ?></a>
      <button class="menu-toggle" type="button" aria-label="<?= e(cms_text('header', 'aria-label_b40b3713b43d')) ?>" aria-expanded="false" aria-controls="mobile-nav">☰</button>
    </div>
  </div>
  <nav class="mobile-nav" id="mobile-nav" aria-label="<?= e(cms_text('header', 'aria-label_806f228ffbd4')) ?>" hidden>
    <div class="mobile-nav-head">
      <span class="mobile-nav-eyebrow"><span class="live-dot"></span> <?= e(cms_text('header', 'text_3db65f8c2a7d')) ?></span>
      <a class="mobile-nav-admin" href="<?= e(cms_text('header', 'url_06734ee7382e')) ?>"><?= e(cms_text('header', 'text_bd03e7b5a9ec')) ?></a>
    </div>
    <div class="mobile-nav-links">
      <?php foreach ($primaryNav as $item): ?>
        <a href="<?= e($item['url']) ?>" <?= $isNavActive($item['key']) ? 'aria-current="page"' : '' ?>><span><?= e($item['label']) ?></span><small aria-hidden="true"><?= e(cms_text('header', 'text_161660030aa6')) ?></small></a>
      <?php endforeach ?>
    </div>
    <div class="mobile-nav-footer">
      <a class="button button-gold" href="<?= e(cms_text('header', 'url_30a0ff222f44')) ?>"><?= e(cms_text('header', 'text_2b1b8681f58e')) ?></a>
      <a class="mobile-nav-call" href="<?= e(wa()) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('header', 'text_13cd408610e3')) ?></a>
      <a class="mobile-nav-call mobile-nav-phone" href="<?= e(site_phone_url()) ?>"><?= e(cms_text('header', 'text_d6e645b7d2b2')) ?> <?= e($headerPhoneLabel) ?></a>
    </div>
  </nav>
</header>
