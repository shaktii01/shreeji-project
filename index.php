<?php
declare(strict_types=1);
// PHP's development server falls back to this entrypoint for extensionless routes.
if(in_array(parse_url((string)($_SERVER['REQUEST_URI']??'/'),PHP_URL_PATH),['/login','/login/'],true)) {
 require __DIR__.'/login.php';
 return;
}
require_once __DIR__.'/app/config/config.php';
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';
require_once __DIR__.'/app/helpers/hero.php';
$hero=hero_content($content);
$heroPreview=isset($_GET['hero_preview']);
if($heroPreview) {
 require_once __DIR__.'/app/helpers/auth.php';
 admin_session_start($isHttps);
 $previewAccount=db()->query('SELECT email,password_hash FROM site_admins WHERE id=1')->fetch();
 if(!admin_session_authenticated($previewAccount?:null)) { http_response_code(403); exit('Sign in to preview your hero.'); }
 header('Cache-Control: no-store'); header('X-Frame-Options: SAMEORIGIN'); header('X-Robots-Tag: noindex, nofollow');
 $pageKey='home'; $extraHeadHtml='<link rel="stylesheet" href="/assets/css/hero-custom.css">';
 require __DIR__.'/app/includes/head.php';
 require __DIR__.'/app/includes/hero-section.php';
 echo '<script>document.body.classList.add("hero-preview-body");</script><script src="/assets/js/main.js" defer></script><script src="/assets/js/hero-preview.js" defer></script></body></html>';
 exit;
}
$heroPhoneDisplay=preg_replace('/^(\+91)(\d{5})(\d{5})$/','$1 $2 $3',site_phone()) ?: site_phone();
$brandFeatureServices=[]; foreach(['/repair/i','/filter|membrane/i','/maintenance|amc/i'] as $servicePattern) { foreach($services as $service) if(preg_match($servicePattern,(string)($service['title']??''))) { $brandFeatureServices[]=$service; break; } } if(count($brandFeatureServices)<3) $brandFeatureServices=array_slice($services,0,3);
$pageKey='home'; $pageTitles=['home'=>cms_text('home', 'text_c067c6a15fbd'),'services'=>cms_text('home', 'text_e11543770929'),'products'=>cms_text('home', 'text_d06a7104e67f'),'portfolio'=>cms_text('home', 'text_23edc164e2de'),'testimonials'=>cms_text('home', 'text_12ba87ff3ac5'),'contact'=>cms_text('home', 'text_6975275cae6b')];
require_once __DIR__.'/app/helpers/contact-form.php';
$contactForm=contact_form_state($pageKey,$isHttps);
$extraHeadHtml='<link rel="stylesheet" href="/assets/css/hero-custom.css">';
require __DIR__.'/app/includes/head.php'; require __DIR__.'/app/includes/header.php';
function heading(string $eyebrow,string $title,string $accent,string $desc): void { ?><div class="section-heading"><span class="eyebrow"><?= e($eyebrow) ?></span><h2><?= e($title) ?> <em><?= e($accent) ?></em></h2><span class="heading-mark"></span><p><?= e($desc) ?></p></div><?php }
?>
<main>
<?php require __DIR__.'/app/includes/hero-section.php'; ?>
<?php require __DIR__.'/app/includes/services-section.php'; ?>
<?php require __DIR__.'/app/includes/brands-section.php'; ?>
<section class="why-trust-section" id="why-choose"><div class="container"><header class="why-trust-heading"><span class="eyebrow"><?= e($settings['why_eyebrow']) ?></span><h2><?= e(cms_text('home', 'text_21784aa2bd28')) ?> <em><?= e($settings['why_accent']) ?></em></h2><div class="why-hindi-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg><span><?= e($settings['why_badge']) ?></span></div><p><?= e($settings['why_intro']) ?></p><span class="brand-feature-rule" aria-hidden="true"></span></header><div class="why-metric-grid"><article class="why-metric-card"><span class="why-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8.5" r="5.5"/><path d="M12 6.2l.7 1.4 1.5.2-1.1 1.1.3 1.5-1.4-.7-1.4.7.3-1.5-1.1-1.1 1.5-.2z"/><path d="M9.5 13.4 8 21l4-2 4 2-1.5-7.6"/></svg></span><strong><?= e(cms_text('home', 'text_22cbc6c1934d')) ?></strong><small><?= e($settings['why_metric_1_label']) ?></small><p class="why-card-sub"><?= e(cms_text('home', 'text_9650f1c23e2a')) ?></p></article><article class="why-metric-card"><span class="why-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M22 21v-2a3.5 3.5 0 0 0-2.5-3.35"/><path d="M16.5 3.8a3.5 3.5 0 0 1 0 6.4"/></svg></span><strong><?= e(cms_text('home', 'text_02c4b2a32ad8')) ?></strong><small><?= e($settings['why_metric_2_label']) ?></small><p class="why-card-sub"><?= e(cms_text('home', 'text_59f6de91946f')) ?></p></article><article class="why-metric-card"><span class="why-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/><path d="m14 14 5.5 5.5a1.4 1.4 0 0 1-2 2L12 16"/><path d="M5.5 5.5 10 10"/></svg></span><strong><?= e(cms_text('home', 'text_0a3ef8a00313')) ?></strong><small><?= e($settings['why_metric_3_label']) ?></small><p class="why-card-sub"><?= e(cms_text('home', 'text_0448e17aa01f')) ?></p></article></div><div class="why-benefit-grid"><article class="why-benefit-card"><span class="why-benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 12h3v7H5a2 2 0 0 1-2-2v-3a2 2 0 0 1 1-2Zm16 0h-3v7h2a2 2 0 0 0 2-2v-3a2 2 0 0 0-1-2ZM17 19a5 5 0 0 1-5 3h-1"/></svg></span><div><h3 class="why-benefit-hero"><strong><?= e(cms_text('home', 'text_4d8974777af1')) ?></strong><span><?= e(cms_text('home', 'text_ed07c04922e0')) ?></span></h3><p class="why-benefit-sub"><?= e($settings['why_benefit_1_text']) ?></p></div></article><article class="why-benefit-card"><span class="why-benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="13" cy="8.5" r="5"/><path d="M11 6.5h4M11 8.5h3.5M12.5 8.5l2 2.5"/><path d="M3 16h4l3.5 2h6.5a1.5 1.5 0 0 1 0 3h-7.5L3 18.5Z"/></svg></span><div><h3 class="why-benefit-guarantee"><?= e(cms_text('home', 'text_14f79211124a')) ?> <em><?= e(cms_text('home', 'text_b1cbd266ee68')) ?></em></h3><p class="why-benefit-sub"><?= e($settings['why_benefit_2_text']) ?></p></div></article></div></div></section>

<section class="section catalog-section" id="catalog"><div class="container"><?php heading($settings['catalog_eyebrow'],$settings['catalog_title'],$settings['catalog_accent'],$settings['catalog_intro']); ?><div class="product-grid"><?php foreach(array_slice($products,0,6,true) as $productIndex=>$p): ?><?php require __DIR__.'/app/includes/product-card.php'; ?><?php endforeach ?></div><div class="catalog-more"><a class="button button-view-more" href="<?= e(cms_text('home', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('home', 'text_602a4ad99b12')) ?> <span aria-hidden="true"><?= e(cms_text('home', 'text_161660030aa6')) ?></span></a></div></div></section>
<?php require __DIR__.'/app/includes/areas-section.php'; ?>
<?php require __DIR__.'/app/includes/amc-section.php'; ?>
<?php require __DIR__.'/app/includes/reviews-section.php'; ?>
<?php require __DIR__.'/app/includes/faq-section.php'; ?>
<?php require __DIR__.'/app/includes/contact-section.php'; ?>
</main>
<?php require __DIR__.'/app/includes/footer.php'; ?>
