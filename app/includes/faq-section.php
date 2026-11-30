<?php
$faqButtonText=$settings['faq_button_label']??cms_text($pageKey,'text_c56692de237b');
$faqButtonUrl=($settings['faq_button_url']??'')?:wa();
?>
<section class="faq-section section" id="faq">
    <div class="container faq-layout">
        <div class="faq-intro">
            <?php if($settings['faq_eyebrow']!==''): ?><span class="eyebrow"><?= e($settings['faq_eyebrow']) ?></span><?php endif ?>
            <h2><?= e($settings['faq_title']) ?></h2>
            <?php if($settings['faq_intro']!==''): ?><p><?= e($settings['faq_intro']) ?></p><?php endif ?>
            <?php if($faqButtonText!==''): ?>
                <a class="button button-dark" href="<?= e($faqButtonUrl) ?>" <?= preg_match('~^https?://~i',$faqButtonUrl)?'target="_blank" rel="noopener noreferrer"':'' ?>><?= e($faqButtonText) ?></a>
            <?php endif ?>
        </div>
        <?php if($faqs): ?>
            <div class="faq-list">
                <?php foreach($faqs as $i=>$entry): ?>
                    <article class="faq-item<?= $i===0?' faq-open':'' ?>">
                        <button type="button" aria-expanded="<?= $i===0?'true':'false' ?>" aria-controls="faq-answer-<?= $i ?>"><span><?= e($entry['question']) ?></span><span aria-hidden="true">⌄</span></button>
                        <p id="faq-answer-<?= $i ?>" <?= $i===0?'':'hidden' ?>><?= e($entry['answer']) ?></p>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>
</section>
