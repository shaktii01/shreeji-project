<?php
$areaFields=area_editor_values($content);
$areaVersion=catalog_version($areaFields);
if(($_POST['action']??'')==='save_areas') {
    $submitted=array_filter($_POST,'is_string');
    $areaFields=array_replace($areaFields,array_intersect_key($submitted,$areaFields));
    $areaVersion=$submitted['area_version']??'';
}
?>
<div class="page-heading">
    <div><h1>Service areas</h1><p>Edit the coverage section and the list of locations you serve.</p></div>
    <a class="btn secondary" href="/#areas" target="_blank" rel="noopener">View section <?= dash_icon('arrow') ?></a>
</div>
<form method="post" action="/admin.php?section=areas">
    <?php csrf_input() ?>
    <input type="hidden" name="action" value="save_areas">
    <input type="hidden" name="area_version" value="<?= e($areaVersion) ?>">
    <div class="form-layout">
        <section class="panel form-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('edit') ?></span><h2>Section text</h2></div>
            <?php foreach(AREA_COPY_FIELDS as $key=>$label): ?>
                <?php product_input($key,$label,$areaFields,'',$key==='areas_title',$key==='areas_intro'); ?>
            <?php endforeach ?>
        </section>
        <section class="panel form-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('pin') ?></span><h2>Coverage list</h2></div>
            <label class="field">
                <span>Area names</span>
                <textarea name="areas" rows="12" aria-describedby="area-list-hint" placeholder="One area per line"><?= e(is_array($areaFields['areas'])?implode("\n",$areaFields['areas']):$areaFields['areas']) ?></textarea>
            </label>
            <p class="field-hint" id="area-list-hint">Use one location per line, in the order you want it to appear. Each button links to the area’s service page. Renaming an area can change its page link.</p>
        </section>
    </div>
    <div class="form-footer"><span>Changes go live when you save.</span><div><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save service areas</button></div></div>
</form>
