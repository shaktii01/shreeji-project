<?php
$amcAdminUrl='/admin.php?section=amc';
$plansVersion=catalog_version($plans);
$postedAction=$_POST['action']??'';
$editingPlan=isset($_GET['new']) || isset($_GET['edit']) || $postedAction==='save_plan';
$planIndex=$postedAction==='save_plan'?($_POST['plan_index']??''):($_GET['edit']??'');
$originalPlan=is_scalar($planIndex) && ctype_digit((string)$planIndex)?($plans[(int)$planIndex]??null):null;
if($editingPlan && $planIndex!=='' && $originalPlan===null) {
    $editingPlan=false;
    echo '<div class="alert error" role="alert">This plan no longer exists.</div>';
}
$planDraft=$originalPlan??[];
$sectionDraft=amc_editor_values($content);
$sectionVersion=catalog_version($sectionDraft);
$submitted=array_filter($_POST,'is_string');
if($postedAction==='save_plan') {
    $planDraft=$submitted;
    $plansVersion=$submitted['version']??'';
}
if($postedAction==='save_amc_section') {
    $sectionDraft=array_replace($sectionDraft,array_intersect_key($submitted,$sectionDraft));
    $sectionVersion=$submitted['amc_section_version']??'';
}
?>
<?php if($editingPlan): ?>
    <a class="back-link" href="<?= e($amcAdminUrl) ?>"><?= dash_icon('back') ?> Back to AMC plans</a>
    <div class="page-heading"><h1><?= $originalPlan===null?'Add AMC plan':'Edit AMC plan' ?></h1></div>
    <form method="post" action="<?= e($amcAdminUrl) ?>">
        <?php csrf_input() ?>
        <input type="hidden" name="action" value="save_plan">
        <input type="hidden" name="plan_index" value="<?= e((string)$planIndex) ?>">
        <input type="hidden" name="version" value="<?= e($plansVersion) ?>">
        <div class="form-layout">
            <section class="panel form-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('box') ?></span><h2>Plan details</h2></div>
                <?php product_input('name','Plan name',$planDraft,'e.g. Complete Care',true); ?>
                <div class="field-row">
                    <?php product_input('price','Price',$planDraft,'e.g. ₹2,499 or Custom'); ?>
                    <?php product_input('period','Billing period',$planDraft,'e.g. / year'); ?>
                </div>
                <?php product_input('description','Description',$planDraft,'',false,true); ?>
                <?php product_input('features','Included features',$planDraft,'One feature per line',false,true); ?>
            </section>
            <section class="panel form-panel">
                <div class="panel-heading"><span class="panel-icon"><?= dash_icon('tag') ?></span><h2>Featured badge and booking</h2></div>
                <label class="hero-toggle">
                    <span>Feature this plan</span>
                    <input type="checkbox" name="featured" value="1" <?= !empty($planDraft['featured'])?'checked':'' ?>><i aria-hidden="true"></i>
                </label>
                <?php product_input('button','Booking button text',$planDraft,'Use the section default'); ?>
                <?php product_input('url','Booking button link',$planDraft,'Use the existing booking destination'); ?>
            </section>
        </div>
        <div class="form-footer"><span>Updates appear on the website after saving.</span><div><a class="btn secondary" href="<?= e($amcAdminUrl) ?>">Cancel</a><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save plan</button></div></div>
    </form>
<?php else: ?>
    <div class="page-heading"><div><h1>AMC Plans</h1><p>Manage the maintenance plans on the homepage and Services page.</p></div><a class="btn primary" href="<?= e($amcAdminUrl) ?>&amp;new=1"><?= dash_icon('plus') ?> Add plan</a></div>
    <section class="panel catalog-panel">
        <div class="catalog-heading"><h2>Maintenance plans <span class="count-pill"><?= count($plans) ?></span></h2></div>
        <?php if(!$plans): ?><div class="empty-state"><h3>No plans yet</h3><p>Add a plan to display it on the website.</p></div><?php endif ?>
        <ul class="admin-entry-list">
            <?php foreach($plans as $i=>$plan): ?>
                <li>
                    <a class="table-product" href="<?= e($amcAdminUrl) ?>&amp;edit=<?= $i ?>">
                        <span class="panel-icon"><?= dash_icon('box') ?></span>
                        <span><strong><?= e($plan['name']) ?></strong><small><?= e(trim($plan['price'].' '.$plan['period'])) ?><?= $plan['featured']?' · Featured':'' ?></small></span>
                    </a>
                    <form method="post" action="<?= e($amcAdminUrl) ?>" class="row-actions" data-list-actions>
                        <?php csrf_input() ?>
                        <input type="hidden" name="plan_index" value="<?= $i ?>">
                        <input type="hidden" name="version" value="<?= e($plansVersion) ?>">
                        <button class="icon-button" name="action" value="move_plan_up" aria-label="Move <?= e($plan['name']) ?> up" title="Move up" <?= $i===0?'disabled':'' ?>>↑</button>
                        <button class="icon-button" name="action" value="move_plan_down" aria-label="Move <?= e($plan['name']) ?> down" title="Move down" <?= $i===count($plans)-1?'disabled':'' ?>>↓</button>
                        <a class="icon-button" href="<?= e($amcAdminUrl) ?>&amp;edit=<?= $i ?>" aria-label="Edit <?= e($plan['name']) ?>" title="Edit plan"><?= dash_icon('edit') ?></a>
                        <button class="icon-button danger" name="action" value="delete_plan" aria-label="Delete <?= e($plan['name']) ?>" title="Delete plan" data-delete-name="<?= e($plan['name']) ?>"><?= dash_icon('trash') ?></button>
                    </form>
                </li>
            <?php endforeach ?>
        </ul>
    </section>
    <details class="panel advanced-panel" <?= $postedAction==='save_amc_section'?'open':'' ?>>
        <summary><span><?= dash_icon('edit') ?> Section text and defaults</span><b>+</b></summary>
        <form class="advanced-content" method="post" action="<?= e($amcAdminUrl) ?>">
            <?php csrf_input() ?>
            <input type="hidden" name="action" value="save_amc_section">
            <input type="hidden" name="amc_section_version" value="<?= e($sectionVersion) ?>">
            <?php foreach(AMC_SECTION_FIELDS as $key=>$label): ?>
                <?php product_input($key,$label,$sectionDraft,'',$key==='amc_title',in_array($key,['amc_intro','amc_footnote'],true)); ?>
            <?php endforeach ?>
            <div class="panel-actions"><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save section text</button></div>
        </form>
    </details>
<?php endif ?>
