<?php
/**
 * Shared compact product card component.
 * Expects $p (product array) and $productIndex (int) in scope.
 */
$cardDetails = product_details($p, (int)($productIndex ?? 0));
$cardImages = $cardDetails['images'];
$cardPrimaryImage = asset_image_url($cardImages[0]);
$cardUrl = product_url($p, (int)($productIndex ?? 0));
$cardPrice = trim($cardDetails['price']);
$isQuotePrice = ($cardPrice === '' || strcasecmp($cardPrice, cms_text('product-card', 'text_090647400ee2')) === 0);
$inquiryMessage = cms_text('product-card', 'text_18a2d938e127') . $cardDetails['name'] . ' (' . $cardDetails['type'] . '). Please share price and availability.';
?>
<article class="product-card"
  data-name="<?= e(strtolower($cardDetails['name'] . ' ' . $cardDetails['type'] . ' ' . $cardDetails['capacity'] . ' ' . $cardDetails['tag'])) ?>"
  data-type="<?= e($cardDetails['type']) ?>"
  data-capacity="<?= e($cardDetails['capacity']) ?>"
  data-tag="<?= e($cardDetails['tag']) ?>">
  <a class="product-image" href="<?= e($cardUrl) ?>" aria-label="View details for <?= e($cardDetails['name']) ?>">
    <img src="<?= e($cardPrimaryImage) ?>" alt="<?= e($cardDetails['name']) ?>" loading="lazy">
    <?php if($cardDetails['tag']!==''): ?><span class="product-badge"><?= e($cardDetails['tag']) ?></span><?php endif ?>
    <span class="product-photo-count" aria-hidden="true">
      <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10.5" r="1.5"/><path d="m21 15-4.5-4.5L8 19"/></svg>
      <?= count($cardImages) ?> <?= e(cms_text('product-card', 'text_84a6dae49cf0')) ?>
    </span>
  </a>
  <div class="product-content">
    <div class="product-top-row">
      <p class="product-type"><?= e($cardDetails['type']) ?></p>
      <?php if($cardDetails['capacity']!==''): ?><span class="product-cap-pill"><?= e($cardDetails['capacity']) ?></span><?php endif ?>
    </div>
    <h3><a href="<?= e($cardUrl) ?>"><?= e($cardDetails['name']) ?></a></h3>
    <p class="product-summary"><?= e($cardDetails['summary']) ?></p>
    <div class="product-price-row">
      <?php if($isQuotePrice): ?>
        <strong><?= e(cms_text('product-card', 'text_0c512d4b99db')) ?></strong>
        <span><?= e(cms_text('product-card', 'text_ce533ea49839')) ?></span>
      <?php else: ?>
        <strong><?= e($cardPrice) ?></strong>
        <span><?= e(cms_text('product-card', 'text_8adf569f8224')) ?></span>
      <?php endif ?>
    </div>
    <div class="product-actions">
      <a class="button-inquiry" href="<?= e(wa($inquiryMessage)) ?>" target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 32 32" width="15" height="15" aria-hidden="true"><path d="M16 4.3a11.3 11.3 0 0 0-9.7 17.1L5 27l5.8-1.3A11.3 11.3 0 1 0 16 4.3Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12.1 10.3c-.3-.7-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.4-1.6 1.5-1.6 3.7s1.6 4.3 1.8 4.6c.2.3 3.1 4.9 7.6 6.1 3.8 1 4.6-.7 5.5-1.4.9-.8 1.1-1.5 1-1.8-.1-.3-.4-.4-.8-.6l-2.6-1.2c-.4-.2-.7-.3-1 .2-.3.4-1.1 1.3-1.4 1.6-.3.3-.5.3-.9.1-.4-.2-1.8-.7-3.4-2.1-1.3-1.1-2.1-2.5-2.4-2.9-.2-.4 0-.6.2-.8l.7-.8c.2-.3.3-.5.5-.8.1-.3.1-.6 0-.8l-1.2-2.9Z" fill="currentColor"/></svg>
        <?= e(cms_text('product-card', 'text_0d4768c5ab5f')) ?>
      </a>
      <a class="button-details" href="<?= e($cardUrl) ?>"><?= e(cms_text('product-card', 'text_45989de49fb7')) ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</article>
