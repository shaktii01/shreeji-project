<?php
declare(strict_types=1);
require_once __DIR__.'/app/config/config.php';
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';
$pageKey='contact'; $heroPhoneDisplay=preg_replace('/^(\\+91)(\\d{5})(\\d{5})$/','$1 $2 $3',site_phone()) ?: site_phone(); $pageDetails=$content['page_details']['contact']; $pageTitles=['home'=>cms_text('contact', 'text_c067c6a15fbd'),'services'=>cms_text('contact', 'text_e11543770929'),'products'=>cms_text('contact', 'text_d06a7104e67f'),'portfolio'=>cms_text('contact', 'text_23edc164e2de'),'testimonials'=>cms_text('contact', 'text_12ba87ff3ac5'),'contact'=>cms_text('contact', 'text_6975275cae6b')];
require_once __DIR__.'/app/helpers/contact-form.php';
$contactForm=contact_form_state($pageKey,$isHttps);
require __DIR__.'/app/includes/head.php'; require __DIR__.'/app/includes/header.php';
function heading(string $eyebrow,string $title,string $accent,string $desc): void { ?><div class="section-heading"><span class="eyebrow"><?= e($eyebrow) ?></span><h2><?= e($title) ?> <em><?= e($accent) ?></em></h2><span class="heading-mark"></span><p><?= e($desc) ?></p></div><?php }
?>
<main class="page-main page-contact">
<?php require __DIR__.'/app/includes/contact-section.php'; ?>

<section class="detail-section contact-options section"><div class="container"><div class="detail-heading"><span class="eyebrow"><?= e($pageDetails['eyebrow']) ?></span><h2><?= e($pageDetails['title']) ?> <em><?= e($pageDetails['accent']) ?></em></h2><p><?= e($pageDetails['intro']) ?></p></div><div class="detail-grid three"><?php foreach($pageDetails['cards'] as $i=>$card): $cardUrls=['phone'=>site_phone_url(),'whatsapp'=>wa(),'map'=>site_map_url()]; ?><a class="detail-card contact-option" href="<?= e($cardUrls[$card['action']]??($card['url']?:'/contact')) ?>"><span class="detail-icon"><?= $i+1 ?></span><h3><?= e($card['title']) ?></h3><p><?= e($card['text']) ?></p><b><?= e($card['label']) ?> &rarr;</b></a><?php endforeach ?></div></div></section>
</main>
<?php require __DIR__.'/app/includes/footer.php'; ?>
