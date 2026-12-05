<?php
$servicePageUrl='/admin.php?section=services';
$serviceVersion=catalog_version($services);
$postedAction=$_POST['action']??'';
$editingService=isset($_GET['new']) || isset($_GET['edit']) || $postedAction==='save_service';
$serviceIndex=$postedAction==='save_service'?($_POST['service_index']??''):($_GET['edit']??'');
$originalService=is_scalar($serviceIndex) && ctype_digit((string)$serviceIndex)?($services[(int)$serviceIndex]??null):null;
if($editingService && $serviceIndex!=='' && $originalService===null) {
    $editingService=false;
    echo '<div class="alert error" role="alert">This service no longer exists.</div>';
}
$serviceDraft=$originalService??[];
$headingDraft=service_headings($settings);
$headingVersion=catalog_version($headingDraft);
if($postedAction==='save_service') {
    $serviceDraft=array_filter($_POST,'is_string');
    $serviceVersion=$serviceDraft['version']??'';
}
if($postedAction==='save_service_headings') {
    $headingDraft=array_replace($headingDraft,array_intersect_key(array_filter($_POST,'is_string'),$headingDraft));
    $headingVersion=is_string($_POST['heading_version']??null)?$_POST['heading_version']:'';
}
?>
<?php if($editingService): ?>
    <a class="back-link" href="<?= e($servicePageUrl) ?>"><?= dash_icon('back') ?> Back to services</a>
    <div class="page-heading"><h1><?= $originalService===null?'Add service':'Edit service' ?></h1></div>
    <form id="service-form" method="post" enctype="multipart/form-data" action="<?= e($servicePageUrl) ?>">
        <?php csrf_input() ?>
        <input type="hidden" name="action" value="save_service">
        <input type="hidden" name="service_index" value="<?= e((string)$serviceIndex) ?>">
        <input type="hidden" name="version" value="<?= e($serviceVersion) ?>">
        <div class="form-layout">
            <section class="panel form-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('edit') ?></span><h2>Service details</h2></div>
                <?php
                product_input('title','Service name',$serviceDraft,'e.g. Water testing',true);
                product_input('price','Price or quote label',$serviceDraft,'e.g. From ₹350');
                product_input('description','Description',$serviceDraft,'',false,true);
                product_input('points','Highlights',$serviceDraft,'One highlight per line',false,true);
                ?>
                <div class="field-row">
                    <?php product_input('button','Button label',$serviceDraft,'e.g. Book water testing'); ?>
                    <?php product_input('url','Button link',$serviceDraft,'e.g. /contact#booking-form'); ?>
                </div>
                <p class="field-hint">Leave the link blank to use the existing booking destination.</p>
            </section>
            <section class="panel form-panel media-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('image') ?></span><h2>Service image</h2></div>
                <?php $existingImage=(string)($originalService['image']??''); ?>
                <label class="upload-zone" id="cover-zone">
                    <img id="cover-preview" <?php if($existingImage!==''): ?>src="<?= e(asset_image_url($existingImage)) ?>"<?php else: ?>hidden<?php endif ?> alt="Service image preview">
                    <span class="upload-prompt" <?= $existingImage!==''?'hidden':'' ?>><span class="upload-symbol"><?= dash_icon('upload') ?></span><strong>Click to upload</strong><small>JPG, PNG or WebP · up to <?= round(UPLOAD_MAX_BYTES/1000000,1) ?> MB</small></span>
                    <input type="file" name="main_image" id="cover-input" aria-label="Choose service image" accept="image/jpeg,image/png,image/webp">
                    <span class="replace-photo">Choose service image</span>
                </label>
                <?php if($existingImage!==''): ?><label class="hero-toggle"><span>Remove current service image</span><input type="checkbox" name="remove_image" value="1"><i aria-hidden="true"></i></label><?php endif ?>
                <p class="field-hint" id="cover-filename"><?= $existingImage!==''?'The current photo stays until you replace it.':'If you skip the upload, the site uses its default image.' ?></p>
            </section>
        </div>
        <div class="form-footer"><span>Updates appear on the website after saving.</span><div><a class="btn secondary" href="<?= e($servicePageUrl) ?>">Cancel</a><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save service</button></div></div>
    </form>
<?php else: ?>
    <div class="page-heading"><div><h1>Services</h1><p>Manage the services shown on the homepage and Services page.</p></div><a class="btn primary" href="<?= e($servicePageUrl) ?>&amp;new=1"><?= dash_icon('plus') ?> Add service</a></div>
    <section class="panel catalog-panel">
        <div class="catalog-heading"><h2>Service list <span class="count-pill"><?= count($services) ?></span></h2></div>
        <?php if(!$services): ?>
            <div class="empty-state"><h3>No services yet</h3><p>Add a service to show it on your website.</p></div>
        <?php endif ?>
        <ul class="admin-entry-list">
            <?php foreach($services as $i=>$service): ?>
                <li>
                    <a class="table-product" href="<?= e($servicePageUrl) ?>&amp;edit=<?= $i ?>">
                        <span class="product-thumb"><img src="<?= e(asset_image_url($service['image'])) ?>" alt="" loading="lazy"></span>
                        <span><strong><?= e($service['title']) ?></strong><small><?= e($service['price']) ?></small></span>
                    </a>
                    <form method="post" action="<?= e($servicePageUrl) ?>" class="row-actions" data-list-actions>
                        <?php csrf_input() ?>
                        <input type="hidden" name="service_index" value="<?= $i ?>">
                        <input type="hidden" name="version" value="<?= e($serviceVersion) ?>">
                        <button class="icon-button" name="action" value="move_service_up" aria-label="Move <?= e($service['title']) ?> up" title="Move up" <?= $i===0?'disabled':'' ?>>↑</button>
                        <button class="icon-button" name="action" value="move_service_down" aria-label="Move <?= e($service['title']) ?> down" title="Move down" <?= $i===count($services)-1?'disabled':'' ?>>↓</button>
                        <a class="icon-button" href="<?= e($servicePageUrl) ?>&amp;edit=<?= $i ?>" aria-label="Edit <?= e($service['title']) ?>" title="Edit service"><?= dash_icon('edit') ?></a>
                        <button class="icon-button danger" name="action" value="delete_service" aria-label="Delete <?= e($service['title']) ?>" title="Delete service" data-delete-name="<?= e($service['title']) ?>"><?= dash_icon('trash') ?></button>
                    </form>
                </li>
            <?php endforeach ?>
        </ul>
    </section>
    <details class="panel advanced-panel" <?= $postedAction==='save_service_headings'?'open':'' ?>>
        <summary><span><?= dash_icon('edit') ?> Section headings</span><b>+</b></summary>
        <form class="advanced-content" method="post" action="<?= e($servicePageUrl) ?>">
            <?php csrf_input() ?>
            <input type="hidden" name="action" value="save_service_headings">
            <input type="hidden" name="heading_version" value="<?= e($headingVersion) ?>">
            <div class="field-row">
                <?php foreach(['Service cards on both pages'=>array_slice(SERVICE_HEADING_FIELDS,0,4),'Top of the Services page'=>array_slice(SERVICE_HEADING_FIELDS,4)] as $group=>$fields): ?>
                    <fieldset class="service-heading-fields">
                        <legend><?= e($group) ?></legend>
                        <?php foreach($fields as $key=>$label) product_input($key,$label,$headingDraft,'',str_ends_with($key,'_title'),str_ends_with($key,'intro')); ?>
                    </fieldset>
                <?php endforeach ?>
            </div>
            <div class="panel-actions"><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save headings</button></div>
        </form>
    </details>
<?php endif ?>
