<?php
$faqAdminUrl='/admin.php?section=faq';
$faqVersion=catalog_version($faqs);
$postedAction=$_POST['action']??'';
$editingFaq=isset($_GET['new']) || isset($_GET['edit']) || $postedAction==='save_faq';
$faqIndex=$postedAction==='save_faq'?($_POST['faq_index']??''):($_GET['edit']??'');
$originalFaq=is_scalar($faqIndex) && ctype_digit((string)$faqIndex)?($faqs[(int)$faqIndex]??null):null;
if($editingFaq && $faqIndex!=='' && $originalFaq===null) {
    $editingFaq=false;
    echo '<div class="alert error" role="alert">This question no longer exists.</div>';
}
$itemDraft=$originalFaq??[];
$copyDraft=faq_editor_values($content);
$copyVersion=catalog_version($copyDraft);
$submitted=array_filter($_POST,'is_string');
if($postedAction==='save_faq') {
    $itemDraft=$submitted;
    $faqVersion=$submitted['version']??'';
}
if($postedAction==='save_faq_copy') {
    $copyDraft=array_replace($copyDraft,array_intersect_key($submitted,$copyDraft));
    $copyVersion=$submitted['faq_copy_version']??'';
}
?>
<?php if($editingFaq): ?>
    <a class="back-link" href="<?= e($faqAdminUrl) ?>"><?= dash_icon('back') ?> Back to FAQs</a>
    <div class="page-heading"><h1><?= $originalFaq===null?'Add question':'Edit question' ?></h1></div>
    <form class="single-editor" method="post" action="<?= e($faqAdminUrl) ?>">
        <?php csrf_input() ?>
        <input type="hidden" name="action" value="save_faq">
        <input type="hidden" name="faq_index" value="<?= e((string)$faqIndex) ?>">
        <input type="hidden" name="version" value="<?= e($faqVersion) ?>">
        <section class="panel form-panel">
            <?php product_input('question','Question',$itemDraft,'',true); ?>
            <?php product_input('answer','Answer',$itemDraft,'',true,true); ?>
        </section>
        <div class="form-footer"><span>Updates appear on the website after saving.</span><div><a class="btn secondary" href="<?= e($faqAdminUrl) ?>">Cancel</a><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save question</button></div></div>
    </form>
<?php else: ?>
    <div class="page-heading"><div><h1>FAQs</h1><p>Manage the questions on the homepage and Testimonials page.</p></div><a class="btn primary" href="<?= e($faqAdminUrl) ?>&amp;new=1"><?= dash_icon('plus') ?> Add question</a></div>
    <section class="panel catalog-panel">
        <div class="catalog-heading"><h2>Frequently asked questions <span class="count-pill"><?= count($faqs) ?></span></h2></div>
        <?php if(!$faqs): ?><div class="empty-state"><h3>No questions yet</h3><p>Add a question to display it on the website.</p></div><?php endif ?>
        <ul class="admin-entry-list">
            <?php foreach($faqs as $i=>$entry): ?>
                <li>
                    <a class="table-product" href="<?= e($faqAdminUrl) ?>&amp;edit=<?= $i ?>">
                        <span class="panel-icon"><?= dash_icon('help') ?></span>
                        <span><strong><?= e($entry['question']) ?></strong></span>
                    </a>
                    <form method="post" action="<?= e($faqAdminUrl) ?>" class="row-actions" data-list-actions>
                        <?php csrf_input() ?>
                        <input type="hidden" name="faq_index" value="<?= $i ?>">
                        <input type="hidden" name="version" value="<?= e($faqVersion) ?>">
                        <button class="icon-button" name="action" value="move_faq_up" aria-label="Move question up" title="Move up" <?= $i===0?'disabled':'' ?>>↑</button>
                        <button class="icon-button" name="action" value="move_faq_down" aria-label="Move question down" title="Move down" <?= $i===count($faqs)-1?'disabled':'' ?>>↓</button>
                        <a class="icon-button" href="<?= e($faqAdminUrl) ?>&amp;edit=<?= $i ?>" aria-label="Edit question" title="Edit question"><?= dash_icon('edit') ?></a>
                        <button class="icon-button danger" name="action" value="delete_faq" aria-label="Delete question" title="Delete question" data-delete-name="<?= e($entry['question']) ?>"><?= dash_icon('trash') ?></button>
                    </form>
                </li>
            <?php endforeach ?>
        </ul>
    </section>
    <details class="panel advanced-panel" <?= $postedAction==='save_faq_copy'?'open':'' ?>>
        <summary><span><?= dash_icon('edit') ?> Section text and contact button</span><b>+</b></summary>
        <form class="advanced-content" method="post" action="<?= e($faqAdminUrl) ?>">
            <?php csrf_input() ?>
            <input type="hidden" name="action" value="save_faq_copy">
            <input type="hidden" name="faq_copy_version" value="<?= e($copyVersion) ?>">
            <?php foreach(FAQ_COPY_FIELDS as $key=>$label): ?>
                <?php product_input($key,$label,$copyDraft,$key==='faq_button_url'?'Use the site’s WhatsApp link':'',$key==='faq_title',$key==='faq_intro'); ?>
            <?php endforeach ?>
            <p class="field-hint">Clear the button text to hide the contact button.</p>
            <div class="panel-actions"><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save section text</button></div>
        </form>
    </details>
<?php endif ?>
