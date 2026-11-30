<?php
$brandFields=brand_editor_values($content);
$brandVersion=catalog_version($brandFields);
if(($_POST['action']??'')==='save_brands') {
    $submitted=array_filter($_POST,'is_string');
    $brandFields=array_replace($brandFields,array_intersect_key($submitted,$brandFields));
    $brandVersion=$submitted['brand_version']??'';
}
?>
<div class="page-heading">
    <div><h1>Brands we deal in</h1><p>Edit the homepage section and the brand list shared with the Products page.</p></div>
    <a class="btn secondary" href="/#brands" target="_blank" rel="noopener">View section <?= dash_icon('arrow') ?></a>
</div>
<form method="post" action="/admin.php?section=brands">
    <?php csrf_input() ?>
    <input type="hidden" name="action" value="save_brands">
    <input type="hidden" name="brand_version" value="<?= e($brandVersion) ?>">
    <div class="form-layout">
        <section class="panel form-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('edit') ?></span><h2>Section copy</h2></div>
            <?php foreach(BRAND_COPY_FIELDS as $key=>$label): ?>
                <?php product_input($key,$label,$brandFields,'',$key==='brand_feature_title',in_array($key,['brand_feature_intro','brand_feature_disclaimer'],true)); ?>
            <?php endforeach ?>
        </section>
        <section class="panel form-panel brand-list-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('tag') ?></span><h2>Brand list</h2></div>
            <?php product_input('brands','Brand names',$brandFields,'One brand per line',false,true); ?>
            <p class="field-hint">Enter one brand per line. The first six appear as featured cards, and the rest appear below them.</p>
        </section>
    </div>
    <div class="form-footer"><span>Changes go live when you save.</span><div><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save brands</button></div></div>
</form>
