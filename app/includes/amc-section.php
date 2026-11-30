<?php
$amcBadge=$settings['amc_badge']??cms_text($pageKey,'text_9b1995f9db36');
$amcButton=$settings['amc_button']??cms_text($pageKey,'text_e7d61fde91f4');
$amcFootnote=$settings['amc_footnote']??cms_text($pageKey,'text_6b18ec0ada8c');
$amcBookingUrl=$pageKey==='home'?cms_text('home','url_f4522aa17fb3'):cms_text('services','url_7271ea993399');
?>
<section class="amc-section section" id="amc">
    <div class="container">
        <?php heading($settings['amc_eyebrow'],$settings['amc_title'],$settings['amc_accent'],$settings['amc_intro']); ?>
        <?php if($plans): ?>
            <div class="plan-grid" style="--amc-columns:<?= min(3,count($plans)) ?>">
                <?php foreach($plans as $plan): ?>
                    <?php $buttonLabel=($plan['button']??'')?:$amcButton; ?>
                    <article class="plan-card<?= $plan['featured']?' plan-featured':'' ?>">
                        <?php if($plan['featured'] && $amcBadge!==''): ?><span class="plan-popular"><?= e($amcBadge) ?></span><?php endif ?>
                        <div class="plan-top">
                            <span class="plan-symbol" aria-hidden="true">≈</span>
                            <h3><?= e($plan['name']) ?></h3>
                            <?php if($plan['description']!==''): ?><p><?= e($plan['description']) ?></p><?php endif ?>
                        </div>
                        <?php if($plan['price']!=='' || $plan['period']!==''): ?>
                            <div class="plan-price"><b><?= e($plan['price']) ?></b><span><?= e($plan['period']) ?></span></div>
                        <?php endif ?>
                        <?php if($plan['features']): ?>
                            <ul><?php foreach($plan['features'] as $feature): ?><li>✓ <?= e($feature) ?></li><?php endforeach ?></ul>
                        <?php endif ?>
                        <?php if($buttonLabel!==''): ?>
                            <a class="button <?= $plan['featured']?'button-gold':'button-dark' ?>" href="<?= e(($plan['url']??'')?:$amcBookingUrl) ?>"><?= e($buttonLabel) ?></a>
                        <?php endif ?>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <?php if($amcFootnote!==''): ?><p class="plan-footnote"><?= e($amcFootnote) ?></p><?php endif ?>
    </div>
</section>
