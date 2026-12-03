<?php
$reviewsUrl='/admin.php?section=testimonials';
$reviewVersion=catalog_version($reviews);
$postedAction=$_POST['action']??'';
$editingReview=isset($_GET['new']) || isset($_GET['edit']) || $postedAction==='save_review';
$reviewIndex=$postedAction==='save_review'?($_POST['review_index']??''):($_GET['edit']??'');
$originalReview=is_scalar($reviewIndex) && ctype_digit((string)$reviewIndex)?($reviews[(int)$reviewIndex]??null):null;
if($editingReview && $reviewIndex!=='' && $originalReview===null) {
    $editingReview=false;
    echo '<div class="alert error" role="alert">This testimonial no longer exists.</div>';
}
$reviewDraft=$originalReview??[];
$copyDraft=testimonial_editor_values($content);
$copyVersion=catalog_version($copyDraft);
$submitted=array_filter($_POST,'is_string');
if($postedAction==='save_review') {
    $reviewDraft=$submitted+['from_google'=>'0'];
    $reviewVersion=$submitted['version']??'';
}
if($postedAction==='save_testimonial_copy') {
    $copyDraft=array_replace($copyDraft,array_intersect_key($submitted,$copyDraft));
    $copyVersion=$submitted['review_copy_version']??'';
}
$stars=(int)($reviewDraft['stars']??($originalReview===null?0:5));
$fromGoogle=(bool)($reviewDraft['from_google']??($originalReview!==null));
?>
<?php if($editingReview): ?>
    <a class="back-link" href="<?= e($reviewsUrl) ?>"><?= dash_icon('back') ?> Back to testimonials</a>
    <div class="page-heading"><h1><?= $originalReview===null?'Add testimonial':'Edit testimonial' ?></h1></div>
    <form method="post" action="<?= e($reviewsUrl) ?>">
        <?php csrf_input() ?>
        <input type="hidden" name="action" value="save_review">
        <input type="hidden" name="review_index" value="<?= e((string)$reviewIndex) ?>">
        <input type="hidden" name="version" value="<?= e($reviewVersion) ?>">
        <div class="form-layout">
            <section class="panel form-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('edit') ?></span><h2>Testimonial</h2></div>
                <?php product_input('name','Customer name',$reviewDraft,'',true); ?>
                <?php product_input('text','Customer’s words',$reviewDraft,'',true,true); ?>
                <?php product_input('area','Location',$reviewDraft,'e.g. Civil Lines, Jhansi'); ?>
                <p class="field-hint">Use the service area name to show the testimonial on that area’s page too.</p>
            </section>
            <section class="panel form-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('tag') ?></span><h2>Review details</h2></div>
                <label class="field">
                    <span>Rating</span>
                    <select name="stars">
                        <?php for($n=0;$n<=5;$n++): ?>
                            <option value="<?= $n ?>" <?= $stars===$n?'selected':'' ?>><?= $n===0?'No rating':($n===1?'1 star':$n.' stars') ?></option>
                        <?php endfor ?>
                    </select>
                </label>
                <?php product_input('time','Date label',$reviewDraft,'e.g. November 2026'); ?>
                <label class="hero-toggle">
                    <span>Show the Google review badge</span>
                    <input type="checkbox" name="from_google" value="1" <?= $fromGoogle?'checked':'' ?>><i aria-hidden="true"></i>
                </label>
            </section>
        </div>
        <div class="form-footer"><span>Updates appear on the website after saving.</span><div><a class="btn secondary" href="<?= e($reviewsUrl) ?>">Cancel</a><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save testimonial</button></div></div>
    </form>
<?php else: ?>
    <div class="page-heading"><div><h1>Testimonials</h1><p>Manage customer reviews on the homepage and Testimonials page.</p></div><a class="btn primary" href="<?= e($reviewsUrl) ?>&amp;new=1"><?= dash_icon('plus') ?> Add testimonial</a></div>
    <section class="panel catalog-panel">
        <div class="catalog-heading"><h2>Customer reviews <span class="count-pill"><?= count($reviews) ?></span></h2></div>
        <?php if(!$reviews): ?><div class="empty-state"><h3>No testimonials yet</h3><p>Add a testimonial to display it on the website.</p></div><?php endif ?>
        <ul class="admin-entry-list">
            <?php foreach($reviews as $i=>$review): ?>
                <li>
                    <a class="table-product" href="<?= e($reviewsUrl) ?>&amp;edit=<?= $i ?>">
                        <span class="panel-icon"><?= dash_icon('star') ?></span>
                        <span><strong><?= e($review['name']) ?></strong><small><?= e($review['area']) ?></small></span>
                    </a>
                    <form method="post" action="<?= e($reviewsUrl) ?>" class="row-actions" data-list-actions>
                        <?php csrf_input() ?>
                        <input type="hidden" name="review_index" value="<?= $i ?>">
                        <input type="hidden" name="version" value="<?= e($reviewVersion) ?>">
                        <button class="icon-button" name="action" value="move_review_up" aria-label="Move <?= e($review['name']) ?> up" title="Move up" <?= $i===0?'disabled':'' ?>>↑</button>
                        <button class="icon-button" name="action" value="move_review_down" aria-label="Move <?= e($review['name']) ?> down" title="Move down" <?= $i===count($reviews)-1?'disabled':'' ?>>↓</button>
                        <a class="icon-button" href="<?= e($reviewsUrl) ?>&amp;edit=<?= $i ?>" aria-label="Edit <?= e($review['name']) ?>" title="Edit testimonial"><?= dash_icon('edit') ?></a>
                        <button class="icon-button danger" name="action" value="delete_review" aria-label="Delete <?= e($review['name']) ?>’s testimonial" title="Delete testimonial" data-delete-name="<?= e($review['name'].'’s testimonial') ?>"><?= dash_icon('trash') ?></button>
                    </form>
                </li>
            <?php endforeach ?>
        </ul>
    </section>
    <details class="panel advanced-panel" <?= $postedAction==='save_testimonial_copy'?'open':'' ?>>
        <summary><span><?= dash_icon('edit') ?> Section and page text</span><b>+</b></summary>
        <form class="advanced-content" method="post" action="<?= e($reviewsUrl) ?>">
            <?php csrf_input() ?>
            <input type="hidden" name="action" value="save_testimonial_copy">
            <input type="hidden" name="review_copy_version" value="<?= e($copyVersion) ?>">
            <div class="field-row">
                <?php foreach(['Review section on both pages'=>array_slice(TESTIMONIAL_COPY_FIELDS,0,5),'Top of the Testimonials page'=>array_slice(TESTIMONIAL_COPY_FIELDS,5)] as $group=>$fields): ?>
                    <fieldset class="service-heading-fields">
                        <legend><?= e($group) ?></legend>
                        <?php foreach($fields as $key=>$label) product_input($key,$label,$copyDraft,$key==='reviews_overall_rating'?'e.g. 4.9':'',in_array($key,['reviews_heading','page_testimonials_title'],true),str_ends_with($key,'intro')); ?>
                    </fieldset>
                <?php endforeach ?>
            </div>
            <div class="panel-actions"><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save section text</button></div>
        </form>
    </details>
<?php endif ?>
