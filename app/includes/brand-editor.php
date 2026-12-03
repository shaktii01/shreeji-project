<?php
$brandFields=brand_editor_values($content);
$currentBrandVersion=catalog_version($brandFields);
$brandVersion=$currentBrandVersion;
if(($_POST['action']??'')==='save_brands') {
    $submitted=array_filter($_POST,'is_string');
    $brandFields=array_replace($brandFields,array_intersect_key($submitted,$brandFields));
    $brandVersion=$submitted['brand_version']??'';
}
?>
<div class="page-heading">
    <div><h1>Brands we deal in</h1><p>Manage the brand names and the logos shown on the homepage.</p></div>
    <a class="btn secondary" href="/#brands" target="_blank" rel="noopener">View section <?= dash_icon('arrow') ?></a>
</div>
<form method="post" action="/admin.php?section=brands">
    <?php csrf_input() ?>
    <input type="hidden" name="action" value="save_brands">
    <input type="hidden" name="brand_version" value="<?= e($brandVersion) ?>">
    <section class="panel form-panel brand-list-panel">
        <div class="panel-heading"><span class="panel-icon"><?= dash_icon('tag') ?></span><h2>Brand list</h2></div>
        <div class="field-row">
            <?php product_input('brand_feature_eyebrow','Gallery heading',$brandFields,'Brands we deal in'); ?>
            <?php product_input('brands','Brand names',$brandFields,'One brand per line',false,true); ?>
        </div>
        <p class="field-hint">Enter one brand per line in display order, then save the list to add its logos.</p>
        <div class="panel-actions"><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save brand list</button></div>
    </section>
</form>
<?php if($settings['brands']): ?>
    <section class="panel form-panel brand-logo-panel">
        <div class="panel-heading"><span class="panel-icon"><?= dash_icon('image') ?></span><div><h2>Brand logos</h2><p>Upload a PNG, JPG, or WebP. Brands with a logo appear on the homepage.</p></div></div>
        <div class="brand-logo-list">
            <?php foreach($settings['brands'] as $brand): ?>
                <?php $logo=brand_logo($settings,$brand); ?>
                <form method="post" enctype="multipart/form-data" action="/admin.php?section=brands" class="brand-logo-entry" data-list-actions>
                    <?php csrf_input() ?>
                    <input type="hidden" name="brand" value="<?= e($brand) ?>">
                    <input type="hidden" name="brand_version" value="<?= e($currentBrandVersion) ?>">
                    <div class="brand-logo-preview">
                        <?php if($logo!==''): ?><img src="<?= e(asset_image_url($logo)) ?>" alt="" width="100" height="44" loading="lazy">
                        <?php else: ?><?= dash_icon('image') ?><?php endif ?>
                    </div>
                    <label class="field file-field"><span><?= e($brand) ?></span>
                        <input type="file" name="brand_logo" accept="image/png,image/jpeg,image/webp">
                    </label>
                    <div class="brand-logo-actions">
                        <button type="submit" name="action" value="save_brand_logo" class="btn primary"><?= $logo!==''?'Replace logo':'Add logo' ?></button>
                        <?php if($logo!==''): ?><button type="submit" name="action" value="remove_brand_logo" class="btn secondary" data-delete-name="<?= e($brand.' logo') ?>">Remove</button><?php endif ?>
                    </div>
                </form>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>
