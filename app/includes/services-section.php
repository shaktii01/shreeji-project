<?php
$defaultServiceLink=$pageKey==='home'
    ?cms_text('home','url_f4522aa17fb3')
    :cms_text('services','url_7271ea993399');
?>
<section class="section services-section" id="services">
    <div class="container">
        <?php heading($settings['services_eyebrow'],$settings['services_title'],$settings['services_accent'],$settings['service_intro']); ?>
        <div class="service-grid">
            <?php foreach($services as $service): ?>
                <article class="service-card">
                    <div class="service-image">
                        <img src="<?= e(asset_image_url($service['image'])) ?>" alt="<?= e($service['title']) ?>" loading="lazy">
                        <span class="service-icon" aria-hidden="true">✦</span>
                    </div>
                    <div class="service-content">
                        <div class="service-heading">
                            <h3><?= e($service['title']) ?></h3>
                            <?php if($service['price']!==''): ?><span><?= e($service['price']) ?></span><?php endif ?>
                        </div>
                        <?php if($service['description']!==''): ?><p><?= e($service['description']) ?></p><?php endif ?>
                        <?php if($service['points']): ?>
                            <ul><?php foreach($service['points'] as $point): ?><li>✓ <?= e($point) ?></li><?php endforeach ?></ul>
                        <?php endif ?>
                        <?php if($service['button']!==''): ?>
                            <a class="text-link" href="<?= e(($service['url']??'')?:$defaultServiceLink) ?>"><?= e($service['button']) ?> <span aria-hidden="true">→</span></a>
                        <?php endif ?>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>
