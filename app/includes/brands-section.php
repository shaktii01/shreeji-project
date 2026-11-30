<?php
$featuredBrands=array_slice($settings['brands'],0,6);
$additionalBrands=array_slice($settings['brands'],6);
$brandCardLabel=$settings['brand_feature_card_label']??cms_text('home','text_607320106242');
?>
<section class="brand-feature-section" id="brands">
    <div class="container">
        <header class="brand-feature-heading">
            <?php if($settings['brand_feature_eyebrow']!==''): ?><span class="eyebrow"><?= e($settings['brand_feature_eyebrow']) ?></span><?php endif ?>
            <h2><?= e($settings['brand_feature_title']) ?> <em><?= e($settings['brand_feature_accent']) ?></em></h2>
            <span class="brand-feature-rule" aria-hidden="true"></span>
            <?php if($settings['brand_feature_intro']!==''): ?><p><?= e($settings['brand_feature_intro']) ?></p><?php endif ?>
        </header>
        <?php if($featuredBrands): ?>
            <div class="brand-feature-grid">
                <?php foreach($featuredBrands as $i=>$brand): ?>
                    <article class="brand-feature-card brand-feature-card-<?= $i+1 ?>">
                        <span class="brand-feature-mark brand-wordmark" aria-hidden="true"><?= e($brand) ?></span>
                        <span class="brand-feature-name">
                            <strong><?= e($brand) ?></strong>
                            <?php if($brandCardLabel!==''): ?><small><?= e($brandCardLabel) ?></small><?php endif ?>
                        </span>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <?php if($additionalBrands): ?>
            <div class="brand-feature-more">
                <?php if($settings['brand_feature_more']!==''): ?><span><?= e($settings['brand_feature_more']) ?></span><?php endif ?>
                <div><?php foreach($additionalBrands as $brand): ?><span><?= e($brand) ?></span><?php endforeach ?></div>
            </div>
        <?php endif ?>
        <?php if($settings['brand_feature_disclaimer']!==''): ?>
            <aside class="brand-feature-disclaimer">
                <span aria-hidden="true"><?= e(cms_text('home','text_de7d1b721a1e')) ?></span>
                <p><?= e($settings['brand_feature_disclaimer']) ?></p>
            </aside>
        <?php endif ?>
        <div class="brand-service-grid">
            <?php foreach($brandFeatureServices as $i=>$service): ?>
                <a class="brand-service-card" href="<?= e(cms_text('home','url_f57e1833fb3d')) ?>">
                    <span class="brand-service-icon" aria-hidden="true"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span>
                    <span class="brand-service-copy"><strong><?= e($service['title']) ?></strong><small><?= e($service['points'][0]??$service['description']) ?></small></span>
                    <span class="brand-service-arrow" aria-hidden="true"><?= e(cms_text('home','text_161660030aa6')) ?></span>
                </a>
            <?php endforeach ?>
        </div>
    </div>
</section>
