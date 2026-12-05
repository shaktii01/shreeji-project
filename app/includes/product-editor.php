<?php
$hasCover=!empty($original['image']);
$existingGallery=$hasCover ? array_slice(product_images($original),1) : [];
$galleryLimit=PRODUCT_IMAGE_LIMIT-1;
?>
<a class="back-link" href="/admin.php"><?= dash_icon('back') ?> Back to products</a>
<div class="page-heading">
    <div><h1><?= $editIndex===null?'Add product':'Edit product' ?></h1><p><?= $editIndex===null?'Add details and photos for your website catalog.':e($original['name']??'') ?></p></div>
    <?php if($editIndex!==null && $original): ?><a class="btn secondary" href="<?= e(product_url($original,$editIndex)) ?>" target="_blank" rel="noopener">View product <?= dash_icon('arrow') ?></a><?php endif ?>
</div>
<?php if($editIndex===null && !$remainingSlots): ?>
    <section class="panel form-panel"><h2>Catalog full</h2><p class="field-hint">All <?= PRODUCT_LIMIT ?> slots are in use. Delete a product to add another.</p></section>
<?php else: ?>
<form method="post" enctype="multipart/form-data" id="product-form" class="product-form" data-gallery-limit="<?= $galleryLimit ?>">
    <?php csrf_input() ?>
    <input type="hidden" name="action" value="save_product">
    <input type="hidden" name="product_index" value="<?= $editIndex===null?'':$editIndex ?>">
    <input type="hidden" name="version" value="<?= e($version) ?>">
    <div class="form-layout">
        <div class="form-main">
            <section class="panel form-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('box') ?></span><div><h2>Product details</h2><p>Name, category and product information</p></div></div>
                <?php product_input('name','Product name',$editProduct,'e.g. Kent Grand Plus RO',true); ?>
                <?php product_input('type','Category',$editProduct,'e.g. RO + UV',true); ?>
                <p class="field-hint">Price is shared on request. Contact the team for a product quote.</p>
                <div class="field-row">
                    <?php product_input('capacity','Capacity / size',$editProduct,'e.g. 8 L storage'); product_input('tag','Product badge',$editProduct,'e.g. Best seller'); ?>
                </div>
                <?php product_input('summary','Short description',$editProduct,'A short introduction for the product card.',false,true); ?>
                <?php product_input('description','Full description',$editProduct,'Describe the product and its benefits.',false,true); ?>
            </section>
            <details class="panel advanced-panel" <?= !empty($editProduct['features']) || !empty($editProduct['specs'])?'open':'' ?>>
                <summary><span><?= dash_icon('grid') ?> More product details <small>Optional</small></span><b>+</b></summary>
                <div class="advanced-content">
                    <div class="field-row">
                        <?php product_input('warranty','Warranty',$editProduct,'e.g. 1 year'); product_input('ideal_for','Ideal for',$editProduct,'e.g. Homes and small offices'); ?>
                    </div>
                    <?php
                    product_input('features','Key features',$editProduct,"One feature per line\nMulti-stage purification",false,true);
                    product_input('specs','Specifications',$editProduct,"One specification per line\nStorage: 8 litres",false,true);
                    product_input('slug','Product URL path',$editProduct,'Generated from the product name');
                    ?>
                    <p class="field-hint">Use lowercase letters, numbers and hyphens.</p>
                </div>
            </details>
        </div>
        <section class="panel form-panel media-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('image') ?></span><div><h2>Product photos</h2><p>1 cover photo and up to <?= $galleryLimit ?> gallery photos</p></div></div>
            <span class="field-label">Cover photo <b>*</b></span>
            <label class="upload-zone" id="cover-zone">
                <img id="cover-preview" <?php if($hasCover): ?>src="<?= e(asset_image_url($original['image'])) ?>"<?php else: ?>hidden<?php endif ?> alt="Cover preview">
                <span class="upload-prompt" <?= $hasCover?'hidden':'' ?>><span class="upload-symbol"><?= dash_icon('upload') ?></span><strong>Choose a cover photo</strong><small>JPG, PNG or WebP · up to <?= round(UPLOAD_MAX_BYTES/1000000,1) ?> MB</small></span>
                <input type="file" name="main_image" id="cover-input" aria-label="Choose cover photo" accept="image/jpeg,image/png,image/webp" <?= !$hasCover?'required':'' ?>>
                <span class="replace-photo"><?= $hasCover?'Replace cover photo':'Browse files' ?></span>
            </label>
                <?php if($hasCover): ?><label class="hero-toggle"><span>Remove current cover image</span><input type="checkbox" name="remove_cover" value="1"><i aria-hidden="true"></i></label><?php endif ?>
            <p class="field-hint" id="cover-filename"></p>
            <span class="field-label gallery-label">Gallery photos</span>
            <?php if($existingGallery): ?>
                <div class="existing-gallery">
                    <?php foreach($existingGallery as $image): ?>
                        <label class="gallery-photo"><img src="<?= e(asset_image_url($image)) ?>" alt=""><span><input type="checkbox" name="keep_images[]" value="<?= e($image) ?>" <?= $formProduct===null || in_array($image,(array)($formProduct['keep_images']??[]),true)?'checked':'' ?>> Keep photo</span></label>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
            <label class="gallery-upload"><?= dash_icon('plus') ?> Add gallery photos<input type="file" name="gallery_images[]" id="gallery-input" aria-label="Add gallery photos" aria-describedby="gallery-count" accept="image/jpeg,image/png,image/webp" multiple></label>
            <div id="gallery-previews" class="gallery-previews"></div>
            <p class="field-hint gallery-count" id="gallery-count" aria-live="polite">Up to <?= $galleryLimit ?> additional photos.</p>
        </section>
    </div>
    <div class="form-footer">
        <span>Changes appear on the website when saved.</span>
        <div><a class="btn secondary" href="/admin.php">Cancel</a><button class="btn primary" type="submit"><?= dash_icon('check') ?> <?= $editIndex===null?'Publish product':'Save changes' ?></button></div>
    </div>
</form>
<datalist id="product-categories"><?php foreach($categories as $category): ?><option value="<?= e($category) ?>"><?php endforeach ?></datalist>
<?php endif ?>
