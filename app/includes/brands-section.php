<?php
require_once dirname(__DIR__).'/helpers/brands.php';
$brandHeading=trim($settings['brand_feature_eyebrow'])?:'Brands we deal in';
$brandImages=[];
foreach($settings['brands'] as $brand) {
    $logo=brand_logo($settings,$brand);
    if($logo!=='') $brandImages[$brand]=$logo;
}
if(!$brandImages) return;
?>
<section class="brand-gallery-section" id="brands" aria-labelledby="brand-gallery-title">
    <div class="container">
        <h2 id="brand-gallery-title"><?= e($brandHeading) ?></h2>
        <ul class="brand-gallery">
            <?php foreach($brandImages as $brand=>$logo): ?>
                <li><img src="<?= e(asset_image_url($logo)) ?>" alt="<?= e((string)$brand) ?>" width="160" height="72" loading="lazy" decoding="async"></li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
