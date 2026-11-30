<?php
declare(strict_types=1);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('X-Robots-Tag: noindex, nofollow');
require_once __DIR__.'/app/config/config.php';
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';
require_once __DIR__.'/app/helpers/auth.php';
require_once __DIR__.'/app/helpers/product-admin.php';
require_once __DIR__.'/app/helpers/hero.php';
require_once __DIR__.'/app/helpers/service-admin.php';
require_once __DIR__.'/app/helpers/brand-admin.php';
require_once __DIR__.'/app/helpers/area-admin.php';
require_once __DIR__.'/app/helpers/amc-admin.php';
require_once __DIR__.'/app/helpers/testimonial-admin.php';
require_once __DIR__.'/app/helpers/faq-admin.php';
require_once __DIR__.'/app/helpers/contact-info-admin.php';
admin_session_start($isHttps);
try { $account=db()->query('SELECT email,password_hash FROM site_admins WHERE id=1')->fetch(); }
catch(Throwable $error) { database_unavailable($error); }
$loggedIn=admin_session_authenticated($account?:null);
$loginPage=defined('ADMIN_LOGIN_PAGE') && ADMIN_LOGIN_PAGE;
$heroPage=($_GET['section']??'')==='hero' || ($_POST['action']??'')==='save_hero';
$servicesPage=($_GET['section']??'')==='services';
$brandsPage=($_GET['section']??'')==='brands' || ($_POST['action']??'')==='save_brands';
$areasPage=($_GET['section']??'')==='areas' || ($_POST['action']??'')==='save_areas';
$amcActions=['save_plan','delete_plan','move_plan_up','move_plan_down','save_amc_section'];
$amcPage=($_GET['section']??'')==='amc' || in_array($_POST['action']??'',$amcActions,true);
$testimonialActions=['save_review','delete_review','move_review_up','move_review_down','save_testimonial_copy'];
$testimonialsPage=($_GET['section']??'')==='testimonials' || in_array($_POST['action']??'',$testimonialActions,true);
$faqActions=['save_faq','delete_faq','move_faq_up','move_faq_down','save_faq_copy'];
$faqPage=($_GET['section']??'')==='faq' || in_array($_POST['action']??'',$faqActions,true);
$inboxPage=($_GET['section']??'')==='inquiries';
$contactInfoPage=($_GET['section']??'')==='contact-info' || ($_POST['action']??'')==='save_contact_info';
$dashboardTitle=match(true) {
    $contactInfoPage=>'Contact info',
    $inboxPage=>'Contact enquiries',
    $faqPage=>'FAQs',
    $testimonialsPage=>'Testimonials',
    $amcPage=>'AMC Plans',
    $areasPage=>'Service areas',
    $brandsPage=>'Brands',
    $servicesPage=>'Services',
    $heroPage=>'Homepage hero',
    default=>'Products',
};
if($_SERVER['REQUEST_METHOD']==='GET' && ((!$loggedIn && !$loginPage) || ($loggedIn && $loginPage))) {
    header('Location: '.($loggedIn?'/admin.php':'/login'),true,302); exit;
}
$error='';
$notice=(string)($_SESSION['notice']??''); unset($_SESSION['notice']);
$created=[]; $formProduct=null; $heroDraft=null;
function catalog_redirect(string $message,string $destination='/admin.php'): never {
    $_SESSION['notice']=$message; header('Location: '.$destination,true,303); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $action=product_form_value($_POST,'action');
        if($loginPage && !in_array($action,['login','setup'],true)) { http_response_code(400); throw new RuntimeException('This page only accepts sign-in requests.'); }
        if(!$loginPage && in_array($action,['login','setup'],true)) { header('Location: /login',true,303); exit; }
        if(!$loggedIn && !in_array($action,['login','setup'],true)) { http_response_code(401); throw new RuntimeException('Please sign in to manage the website.'); }
        if(!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf'])) { http_response_code(403); throw new RuntimeException('Your session expired. Reload this page and try again.'); }
        if(in_array($action,['login','setup'],true)) {
            $ip=hash('sha256',(string)($_SERVER['REMOTE_ADDR']??'unknown'));
            $q=db()->prepare('SELECT attempts, UNIX_TIMESTAMP(last_attempt) AS last_attempt FROM admin_login_attempts WHERE address_hash=?'); $q->execute([$ip]); $attempt=$q->fetch();
            if($attempt && (int)$attempt['attempts']>=ADMIN_LOGIN_MAX_ATTEMPTS && (int)$attempt['last_attempt']>time()-ADMIN_LOGIN_WINDOW_SECONDS) { http_response_code(429); throw new RuntimeException('Too many attempts. Try again in '.(int)ceil(ADMIN_LOGIN_WINDOW_SECONDS/60).' minutes.'); }
            db()->prepare('INSERT INTO admin_login_attempts (address_hash,attempts) VALUES (?,1) ON DUPLICATE KEY UPDATE attempts=IF(last_attempt < DATE_SUB(NOW(), INTERVAL ? SECOND),1,attempts+1), last_attempt=NOW()')->execute([$ip,ADMIN_LOGIN_WINDOW_SECONDS]);
            $email=strtolower(product_form_value($_POST,'email')); $password=(string)($_POST['password']??'');
            if($action==='setup') {
                if($account) throw new RuntimeException('An administrator account already exists.');
                $key=(string)database_config()['setup_key'];
                if($key==='' || !hash_equals($key,product_form_value($_POST,'setup_key'))) throw new RuntimeException('The private setup key is incorrect.');
                if(!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) throw new RuntimeException('Enter a valid email address.');
                if(strlen($password)<12 || strlen($password)>72) throw new RuntimeException('Use a password with 12 to 72 characters.');
                $hash=password_hash($password,PASSWORD_DEFAULT);
                db()->prepare('INSERT INTO site_admins (id,email,password_hash) VALUES (1,?,?)')->execute([$email,$hash]);
            } else {
                if(!$account || !password_verify($password,$account['password_hash']) || $email==='' || !hash_equals(strtolower($account['email']),$email)) { http_response_code(401); throw new RuntimeException('The email or password is incorrect.'); }
                $hash=$account['password_hash'];
            }
            db()->prepare('DELETE FROM admin_login_attempts WHERE address_hash=?')->execute([$ip]);
            admin_session_login(['email'=>$email,'password_hash'=>$hash]);
            catalog_redirect('Welcome back. Your catalog is ready.');
        } elseif($action==='logout') {
            admin_session_logout(); header('Location: /login',true,303); exit;
        } elseif($action==='save_contact_info') {
            save_contact_info($_POST);
            catalog_redirect('Contact info updated.','/admin.php?section=contact-info');
        } elseif(in_array($action,$faqActions,true)) {
            catalog_redirect(save_faq_action($action,$_POST),'/admin.php?section=faq');
        } elseif(in_array($action,$testimonialActions,true)) {
            catalog_redirect(save_testimonial_action($action,$_POST),'/admin.php?section=testimonials');
        } elseif(in_array($action,$amcActions,true)) {
            $message=save_amc_action($action,$_POST);
            catalog_redirect($message,'/admin.php?section=amc');
        } elseif($action==='save_areas') {
            save_area_settings($_POST);
            catalog_redirect('Service areas updated.','/admin.php?section=areas');
        } elseif($action==='save_brands') {
            save_brand_settings($_POST);
            catalog_redirect('Brands updated.','/admin.php?section=brands');
        } elseif(in_array($action,['save_service','delete_service','move_service_up','move_service_down','save_service_headings'],true)) {
            $servicesPage=true;
            $dashboardTitle='Services';
            $message=save_service_action($action,$_POST,$_FILES,$created);
            catalog_redirect($message,'/admin.php?section=services');
        } elseif($action==='save_hero') {
            $heroDraft=hero_form_draft(hero_content($content),$_POST);
            $heroDraft=hero_from_form($_POST);
            $heroImages=product_upload_candidates(product_upload_file_list($_FILES['hero_images']??[]));
            hero_save(product_form_value($_POST,'hero_version'),$heroDraft,$heroImages,$created);
            catalog_redirect('Homepage hero updated. Your changes are live.','/admin.php?section=hero');
        } elseif(in_array($action,['save_product','delete_product'],true)) {
            $rawIndex=product_form_value($_POST,'product_index');
            if($rawIndex!=='' && !ctype_digit($rawIndex)) throw new RuntimeException('This product could not be found.');
            $index=$rawIndex===''?null:(int)$rawIndex;
            $version=product_form_value($_POST,'version');
            if($action==='delete_product') {
                product_catalog_mutate($version,static function(array $catalog) use($index): array {
                    if($index===null || !isset($catalog[$index])) throw new RuntimeException('This product no longer exists.');
                    array_splice($catalog,$index,1); return $catalog;
                });
                catalog_redirect('Product deleted.');
            }
            // Retain typed values when validation fails; images must be selected again.
            $formProduct=$_POST;
            $product=product_from_form($_POST);
            $mainCandidates=product_upload_candidates(product_upload_file_list($_FILES['main_image']??[]));
            $galleryCandidates=product_upload_candidates(product_upload_file_list($_FILES['gallery_images']??[]));
            if(count($mainCandidates)>1) throw new RuntimeException('Choose one cover image.');
            product_catalog_mutate($version,static function(array $catalog) use($index,$product,$mainCandidates,$galleryCandidates,&$created): array {
                if($index!==null && !isset($catalog[$index])) throw new RuntimeException('This product no longer exists.');
                if($index===null && count($catalog)>=500) throw new RuntimeException('The catalog supports up to 500 products.');
                foreach($catalog as $i=>$other) if($i!==$index && product_slug($other,$i)===$product['slug']) throw new RuntimeException('Another product uses this URL. Choose a different product name or URL.');
                $old=$index===null?[]:$catalog[$index];
                $keep=$_POST['keep_images']??[];
                if(!is_array($keep)) throw new RuntimeException('The gallery selection is invalid.');
                $allowed=$old['images']??[];
                foreach($keep as $image) if(!is_string($image) || !in_array($image,$allowed,true)) throw new RuntimeException('The gallery selection is no longer valid.');
                if(!$mainCandidates && empty($old['image'])) throw new RuntimeException('Upload a cover image for this product.');
                $main=product_store_uploads($mainCandidates,$created);
                $gallery=product_store_uploads($galleryCandidates,$created);
                $saved=$product;
                $saved['image']=$main[0]??$old['image'];
                $saved['images']=array_values(array_unique(array_merge($keep,$gallery)));
                if(count($saved['images'])>24) throw new RuntimeException('Keep up to 24 gallery images per product.');
                if($index===null) $catalog[]=$saved; else $catalog[$index]=$saved;
                return $catalog;
            });
            catalog_redirect($index===null?'Product published. It is now on your website.':'Product updated. Your changes are live.');
        } else {
            http_response_code(400); throw new RuntimeException('This action is not available in the product dashboard.');
        }
    } catch(Throwable $exception) {
        foreach($created as $file) if(is_file($file)) unlink($file);
        if($exception instanceof PDOException) { error_log($exception->getMessage()); $error='We could not save your changes. Please try again.'; }
        else $error=$exception->getMessage();
    }
}
function csrf_input(): void { echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function dash_icon(string $name): string {
    $paths=[
        'grid'=>'<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'box'=>'<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="M3 8v9l9 5 9-5V8M12 13v9M7.5 5.5l9 5"/>',
        'plus'=>'<path d="M12 5v14M5 12h14"/>', 'arrow'=>'<path d="M7 17 17 7M7 7h10v10"/>',
        'back'=>'<path d="m14 6-6 6 6 6"/>','search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/>',
        'image'=>'<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'edit'=>'<path d="m16 3 5 5-12 12-6 1 1-6L16 3ZM14 5l5 5"/>',
        'trash'=>'<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>',
        'logout'=>'<path d="M9 4H4v16h5M10 12h11m-4-4 4 4-4 4"/>',
        'check'=>'<path d="m5 12 4 4L19 6"/>', 'upload'=>'<path d="M12 16V3m-5 5 5-5 5 5M4 15v6h16v-6"/>',
        'tag'=>'<path d="M3 3h8l10 10-8 8L3 11V3Z"/><circle cx="7" cy="7" r="1"/>',
        'pin'=>'<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
        'star'=>'<path d="m12 3 2.8 5.7 6.4.9-4.6 4.5 1.1 6.4-5.7-3-5.7 3 1.1-6.4-4.6-4.5 6.4-.9Z"/>',
        'help'=>'<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4 2c-1 .7-1.5 1.2-1.5 2.3M12 17h.01"/>',
        'inbox'=>'<path d="M4 4h16v16H4zM4 14h4l2 3h4l2-3h4"/>',
        'lock'=>'<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name]??$paths['box']).'</svg>';
}
function product_input(string $key,string $label,array $product,string $placeholder='',bool $required=false,bool $multiline=false): void {
    $value=$product[$key]??'';
    if(is_array($value)) { $lines=[]; foreach($value as $k=>$v) $lines[]=is_string($k)?$k.': '.$v:$v; $value=implode("\n",$lines); }
    echo '<label class="field"><span>'.e($label).($required?' <b>*</b>':'').'</span>';
    if($multiline) echo '<textarea rows="4" name="'.e($key).'" placeholder="'.e($placeholder).'"'.($required?' required':'').'>'.e((string)$value).'</textarea>';
    else echo '<input name="'.e($key).'" value="'.e((string)$value).'" placeholder="'.e($placeholder).'" '.($required?'required':'').($key==='type'?' list="product-categories"':'').'>';
    echo '</label>';
}
$productsPage=!($servicesPage || $heroPage || $brandsPage || $areasPage || $amcPage || $testimonialsPage || $faqPage || $inboxPage || $contactInfoPage);
$editIndex=$productsPage && isset($_GET['edit']) && ctype_digit((string)$_GET['edit'])?(int)$_GET['edit']:null;
$editing=$loggedIn && $productsPage && (isset($_GET['new']) || $editIndex!==null || $formProduct!==null);
if($editIndex!==null && !isset($products[$editIndex])) { $editing=false; $error='This product no longer exists.'; }
if($formProduct!==null) { $raw=product_form_value($_POST,'product_index'); $editIndex=$raw!=='' && ctype_digit($raw)?(int)$raw:null; }
$editProduct=$formProduct??($editIndex!==null?($products[$editIndex]??[]):[]);
$original=$editIndex!==null?($products[$editIndex]??[]):[];
$categories=array_values(array_unique(array_filter(array_column($products,'type')))); sort($categories);
$photoCount=0; foreach($products as $p) $photoCount+=count(array_unique(array_filter(array_merge([$p['image']??''],$p['images']??[]))));
$version=catalog_version($products);
$heroState=hero_content($content);
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title><?= $loggedIn?$dashboardTitle:'Sign in' ?> · <?= e($settings['site_name']) ?></title><link rel="stylesheet" href="/assets/css/admin.css"></head>
<body class="<?= !$loggedIn?'login-body':'' ?>">
<?php if(!$loggedIn): ?>
<main class="login-shell"><section class="login-story"><a class="identity" href="/"><span class="brand-mark">SJ</span><span><?= e($settings['site_name']) ?></span></a><div class="login-story-copy"><span class="eyebrow">YOUR STORE. ONE SIMPLE SPACE.</span><h1>A great catalog<br>starts here.</h1><p>Add your products, upload beautiful photos, and keep your website up to date.</p><div class="login-art" aria-hidden="true"><div class="art-orbit"></div><div class="art-card"><?= dash_icon('box') ?><span>Made for your products</span><b>Ready to make an impression.</b></div><span class="art-check"><?= dash_icon('check') ?></span></div></div><small>Shree Ji · Catalog management</small></section><section class="login-panel"><div class="login-form-wrap"><span class="login-lock"><?= dash_icon('lock') ?></span><span class="eyebrow">ADMINISTRATOR ACCESS</span><h2><?= $account?'Welcome back.':'Let’s get you started.' ?></h2><p><?= $account?'Sign in to manage your product catalog.':'Create your administrator account to get started.' ?></p><?php if($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif ?><form method="post" action="/login" class="login-form"><?php csrf_input() ?><?php if(!$account): ?><label class="field"><span>Private setup key</span><input name="setup_key" type="password" required autocomplete="off"></label><?php endif ?><label class="field"><span>Email address</span><input name="email" type="email" placeholder="you@company.com" autocomplete="username" required></label><label class="field"><span>Password</span><span class="password-wrap"><input name="password" type="password" id="login-password" placeholder="Enter your password" autocomplete="<?= $account?'current-password':'new-password' ?>" required><button type="button" class="password-toggle" aria-controls="login-password" aria-pressed="false">Show</button></span></label><button class="btn primary wide" name="action" value="<?= $account?'login':'setup' ?>"><?= $account?'Sign in to dashboard':'Create account' ?> <?= dash_icon('arrow') ?></button></form><p class="login-note"><?= dash_icon('lock') ?> Secure access for your store administrator.</p><a class="back-store" href="/">← Back to website</a></div></section></main>
<?php else: ?>
<div class="dashboard"><aside class="sidebar"><a class="identity" href="/admin.php"><span class="brand-mark">SJ</span><span class="brand-text">Shree Ji<small>STORE ADMIN</small></span></a><span class="nav-caption">WORKSPACE</span><nav aria-label="Website management"><a href="/admin.php" class="nav-link <?= !$editing && $productsPage?'active':'' ?>"><?= dash_icon('box') ?> Products <span class="nav-count"><?= count($products) ?></span></a><a href="/admin.php?new=1" class="nav-link <?= $editing && $productsPage?'active':'' ?>"><?= dash_icon('plus') ?> Add product</a><a href="/admin.php?section=hero" class="nav-link <?= $heroPage?'active':'' ?>"><?= dash_icon('image') ?> Homepage hero</a><a href="/admin.php?section=services" class="nav-link <?= $servicesPage?'active':'' ?>"><?= dash_icon('grid') ?> Services</a><a href="/admin.php?section=brands" class="nav-link <?= $brandsPage?'active':'' ?>"><?= dash_icon('tag') ?> Brands</a><a href="/admin.php?section=areas" class="nav-link <?= $areasPage?'active':'' ?>"><?= dash_icon('pin') ?> Service areas</a><a href="/admin.php?section=amc" class="nav-link <?= $amcPage?'active':'' ?>"><?= dash_icon('check') ?> AMC Plans</a><a href="/admin.php?section=testimonials" class="nav-link <?= $testimonialsPage?'active':'' ?>"><?= dash_icon('star') ?> Testimonials</a><a href="/admin.php?section=faq" class="nav-link <?= $faqPage?'active':'' ?>"><?= dash_icon('help') ?> FAQs</a><a href="/admin.php?section=inquiries" class="nav-link <?= $inboxPage?'active':'' ?>"><?= dash_icon('inbox') ?> Contact enquiries</a><a href="/admin.php?section=contact-info" class="nav-link <?= $contactInfoPage?'active':'' ?>"><?= dash_icon('pin') ?> Contact info</a></nav><div class="sidebar-bottom"><a href="/" target="_blank" rel="noopener" class="store-link">Visit your website <?= dash_icon('arrow') ?></a><div class="account"><span class="avatar">A</span><div><strong>Administrator</strong><small><?= e($account['email']) ?></small></div><form method="post"><?php csrf_input() ?><button name="action" value="logout" class="icon-button" aria-label="Sign out" title="Sign out"><?= dash_icon('logout') ?></button></form></div></div></aside>
<div class="workspace"><header class="topbar"><div class="breadcrumb">Workspace <span>/</span> <strong><?= e($dashboardTitle) ?></strong><?= $editing && $productsPage?'<span>/</span><strong>'.($editIndex===null?'Add product':'Edit product').'</strong>':'' ?></div><a href="<?= $inboxPage || $contactInfoPage?'/contact#booking-form':($faqPage?'/#faq':($testimonialsPage?'/testimonials#reviews':($amcPage?'/#amc':($servicesPage?'/services':'/products')))) ?>" target="_blank" rel="noopener" class="topbar-link"><?= $inboxPage || $contactInfoPage?'View contact form':($faqPage?'View FAQs':($testimonialsPage?'View testimonials':($amcPage?'View plans':($servicesPage?'View services':'View catalog')))) ?> <?= dash_icon('arrow') ?></a></header><main class="main-content">
<?php if($error): ?><div class="alert error" role="alert"><?= e($error) ?><?= $formProduct!==null?' If you selected new images, please select them again.':'' ?></div><?php endif ?><?php if($notice): ?><div class="alert success" role="status"><?= dash_icon('check') ?> <?= e($notice) ?></div><?php endif ?>
<?php if($contactInfoPage): require __DIR__.'/app/includes/contact-info-editor.php'; elseif($inboxPage): require __DIR__.'/app/includes/contact-inbox.php'; elseif($faqPage): require __DIR__.'/app/includes/faq-editor.php'; elseif($testimonialsPage): require __DIR__.'/app/includes/testimonial-editor.php'; elseif($amcPage): require __DIR__.'/app/includes/amc-editor.php'; elseif($areasPage): require __DIR__.'/app/includes/area-editor.php'; elseif($brandsPage): require __DIR__.'/app/includes/brand-editor.php'; elseif($servicesPage): require __DIR__.'/app/includes/service-editor.php'; elseif($heroPage): require __DIR__.'/app/includes/hero-editor.php'; elseif($editing): ?>
<a class="back-link" href="/admin.php"><?= dash_icon('back') ?> Back to products</a><div class="page-heading"><div><span class="eyebrow">YOUR PRODUCT CATALOG</span><h1><?= $editIndex===null?'Add a new product':'Edit product' ?></h1><p><?= $editIndex===null?'Give your next product a great first impression.':'A few thoughtful changes can make all the difference.' ?></p></div><span class="heading-chip"><?= dash_icon('box') ?> <?= $editIndex===null?'New product':'Product details' ?></span></div>
<form method="post" enctype="multipart/form-data" id="product-form" class="product-form"><?php csrf_input() ?><input type="hidden" name="action" value="save_product"><input type="hidden" name="product_index" value="<?= $editIndex===null?'':$editIndex ?>"><input type="hidden" name="version" value="<?= e($version) ?>">
<div class="form-layout"><div class="form-main"><section class="panel form-panel"><div class="panel-heading"><span class="panel-icon"><?= dash_icon('box') ?></span><div><h2>Product information</h2><p>The essentials your customers need to know.</p></div></div><?php product_input('name','Product name',$editProduct,'e.g. Kent Grand Plus RO',true) ?><div class="field-row"><?php product_input('type','Category',$editProduct,'e.g. RO + UV purifier',true); product_input('price','Price',$editProduct,'e.g. ₹12,999') ?></div><p class="field-hint">Leave price empty to show “Request price” on your website.</p><div class="field-row"><?php product_input('capacity','Capacity / size',$editProduct,'e.g. 8 L storage'); product_input('tag','Product badge',$editProduct,'e.g. Best seller') ?></div><?php product_input('summary','Short description',$editProduct,'A short introduction that makes this product stand out.',false,true); product_input('description','Full description',$editProduct,'Tell customers about the product and what makes it a great choice.',false,true) ?></section>
<details class="panel advanced-panel" <?= !empty($editProduct['features'])?'open':'' ?>><summary><span><?= dash_icon('grid') ?> More product details <small>Optional</small></span><b>+</b></summary><div class="advanced-content"><div class="field-row"><?php product_input('warranty','Warranty',$editProduct,'e.g. 1 year manufacturer warranty'); product_input('ideal_for','Ideal for',$editProduct,'e.g. Homes and small offices') ?></div><?php product_input('features','Key features',$editProduct,"One feature per line\nMulti-stage purification\nLow maintenance",false,true); product_input('specs','Specifications',$editProduct,"One specification per line\nStorage: 8 litres\nTechnology: RO + UV",false,true); product_input('slug','Product URL',$editProduct,'Generated automatically from the product name') ?><p class="field-hint">Use lowercase letters, numbers and hyphens. Leave empty to generate it automatically.</p></div></details></div>
<aside class="form-side"><section class="panel form-panel media-panel"><div class="panel-heading"><span class="panel-icon"><?= dash_icon('image') ?></span><div><h2>Product photos</h2><p>A clear image makes a difference.</p></div></div><span class="field-label">Cover image <?= $editIndex===null?'<b>*</b>':'' ?></span><label class="upload-zone" id="cover-zone"><img id="cover-preview" src="<?= !empty($original['image'])?e(asset_image_url($original['image'])):'' ?>" alt="Cover preview" <?= empty($original['image'])?'hidden':'' ?>><span class="upload-prompt" <?= !empty($original['image'])?'hidden':'' ?>><span class="upload-symbol"><?= dash_icon('upload') ?></span><strong>Click to upload <span>or drag and drop</span></strong><small>JPG, PNG or WebP · up to <?= round(UPLOAD_MAX_BYTES/1000000,1) ?> MB</small></span><input type="file" name="main_image" id="cover-input" accept="image/jpeg,image/png,image/webp" <?= $editIndex===null?'required':'' ?>><span class="replace-photo">Choose cover image</span></label><p class="field-hint" id="cover-filename">Use a well-lit photo with a simple background.</p><span class="field-label gallery-label">Additional photos</span><?php $existingGallery=array_values(array_unique(array_filter($original['images']??[],static fn($image)=>$image!==($original['image']??'')))); if($existingGallery): ?><div class="existing-gallery"><?php foreach($existingGallery as $image): ?><label class="gallery-photo"><img src="<?= e(asset_image_url($image)) ?>" alt="Product gallery image"><span><input type="checkbox" name="keep_images[]" value="<?= e($image) ?>" checked> Keep photo</span></label><?php endforeach ?></div><?php endif ?><label class="gallery-upload"><?= dash_icon('plus') ?> Add gallery photos<input type="file" name="gallery_images[]" id="gallery-input" accept="image/jpeg,image/png,image/webp" multiple></label><div id="gallery-previews" class="gallery-previews"></div><p class="field-hint">Add close-ups, different angles, or product details. Up to 12 photos per upload.</p></section><div class="publishing-note"><span><?= dash_icon('check') ?></span><div><strong>Ready for your website</strong><p>Saved products appear in your public catalog immediately.</p></div></div></aside></div>
<div class="form-footer"><span><i class="status-dot"></i> <?= $editIndex===null?'A new addition to your catalog':'Changes are published when saved' ?></span><div><a class="btn secondary" href="/admin.php">Cancel</a><button class="btn primary" type="submit"><?= dash_icon('check') ?> <?= $editIndex===null?'Publish product':'Save changes' ?></button></div></div></form><datalist id="product-categories"><?php foreach($categories as $category): ?><option value="<?= e($category) ?>"><?php endforeach ?></datalist>
<?php else: ?>
<div class="page-heading"><div><span class="eyebrow">YOUR STORE, AT A GLANCE</span><h1>Products<span class="title-dot">.</span></h1><p>A little care for your catalog. A better experience for your customers.</p></div><a class="btn primary" href="/admin.php?new=1"><?= dash_icon('plus') ?> Add product</a></div>
<section class="stats-grid" aria-label="Catalog overview"><article class="stat-card"><div><span>Total products</span><strong><?= count($products) ?></strong><small>Published on your website</small></div><span class="stat-icon blue"><?= dash_icon('box') ?></span></article><article class="stat-card"><div><span>Product categories</span><strong><?= count($categories) ?></strong><small>A range for every customer</small></div><span class="stat-icon purple"><?= dash_icon('tag') ?></span></article><article class="stat-card"><div><span>Product photos</span><strong><?= $photoCount ?></strong><small>Bringing your products to life</small></div><span class="stat-icon green"><?= dash_icon('image') ?></span></article></section>
<section class="panel catalog-panel"><div class="catalog-heading"><div><h2>Your product catalog <span class="count-pill"><?= count($products) ?></span></h2><p>Everything you offer, beautifully organised.</p></div><span class="live-label"><i class="status-dot"></i> All changes are live</span></div><div class="catalog-toolbar"><label class="search-field"><?= dash_icon('search') ?><input type="search" id="product-search" aria-label="Search products" placeholder="Search by name, category or price…"></label><div class="filter-controls"><select id="category-filter" aria-label="Filter by category"><option value="">All categories</option><?php foreach($categories as $category): ?><option value="<?= e($category) ?>"><?= e($category) ?></option><?php endforeach ?></select><select id="sort-products" aria-label="Sort products"><option value="default">Catalog order</option><option value="az">Name: A to Z</option><option value="za">Name: Z to A</option></select></div></div>
<?php if($products): ?><div class="table-scroll"><table class="products-table"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th class="actions-column">Actions</th></tr></thead><tbody id="product-rows"><?php foreach($products as $i=>$p): ?><tr data-product-row data-name="<?= e(strtolower($p['name'])) ?>" data-category="<?= e($p['type']) ?>" data-search="<?= e(strtolower($p['name'].' '.$p['type'].' '.$p['price'])) ?>"><td><a class="table-product" href="/admin.php?edit=<?= $i ?>"><span class="product-thumb"><img src="<?= e(asset_image_url($p['image'])) ?>" alt="" loading="lazy"></span><span><strong><?= e($p['name']) ?></strong><small><?= e($p['capacity']?:($p['tag']?:'Water purification')) ?></small></span></a></td><td><span class="category-text"><?= e($p['type']?:'Uncategorised') ?></span></td><td><span class="price-text"><?= e($p['price']?:'Request price') ?></span></td><td><span class="published-badge"><i></i> Published</span></td><td><div class="row-actions"><a class="icon-button" href="/admin.php?edit=<?= $i ?>" aria-label="Edit <?= e($p['name']) ?>" title="Edit product"><?= dash_icon('edit') ?></a><a class="icon-button" href="<?= e(product_url($p,$i)) ?>" target="_blank" rel="noopener" aria-label="View <?= e($p['name']) ?> on website" title="View on website"><?= dash_icon('arrow') ?></a><button type="button" class="icon-button danger delete-product" data-index="<?= $i ?>" data-name="<?= e($p['name']) ?>" aria-label="Delete <?= e($p['name']) ?>" title="Delete product"><?= dash_icon('trash') ?></button></div></td></tr><?php endforeach ?></tbody></table></div><div class="empty-state" id="no-results" hidden><span><?= dash_icon('search') ?></span><h3>No matching products</h3><p>Try another name or choose a different category.</p><button type="button" class="btn secondary" id="clear-filters">Clear filters</button></div><div class="table-footer"><span id="results-count">Showing <?= count($products) ?> products</span><div class="pagination"><button type="button" id="previous-page" class="btn secondary small" disabled>← Previous</button><span id="page-number">Page 1</span><button type="button" id="next-page" class="btn secondary small">Next →</button></div></div><?php else: ?><div class="empty-state"><span><?= dash_icon('box') ?></span><h3>Your next great product starts here.</h3><p>Add your first product with a name, a photo and the details customers need.</p><a class="btn primary" href="/admin.php?new=1"><?= dash_icon('plus') ?> Add your first product</a></div><?php endif ?></section><div class="catalog-footnote"><?= dash_icon('lock') ?> Your catalog is securely managed. Only you can make changes.</div>
<dialog id="delete-dialog" class="delete-dialog"><form method="post"><?php csrf_input() ?><input type="hidden" name="action" value="delete_product"><input type="hidden" name="product_index" id="delete-index"><input type="hidden" name="version" value="<?= e($version) ?>"><span class="delete-symbol"><?= dash_icon('trash') ?></span><h2>Delete this product?</h2><p><strong id="delete-name"></strong> will be removed from your website. This action cannot be undone.</p><div class="dialog-actions"><button type="button" class="btn secondary" id="cancel-delete">Keep product</button><button class="btn destructive">Delete product</button></div></form></dialog>
<?php endif ?><footer class="workspace-footer"><span>Made for a better shopping experience.</span><span><?= e($settings['site_name']) ?> © <?= date('Y') ?></span></footer></main></div></div>
<?php endif ?><script src="/assets/js/admin.js" defer></script></body></html>
