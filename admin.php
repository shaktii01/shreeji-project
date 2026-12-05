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
require_once __DIR__.'/app/helpers/product-import.php';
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
$importPage=($_GET['section']??'')==='import' || ($_POST['action']??'')==='import_products';
$heroPage=($_GET['section']??'')==='hero' || ($_POST['action']??'')==='save_hero';
$servicesPage=($_GET['section']??'')==='services';
$brandActions=['save_brands','save_brand_logo','remove_brand_logo'];
$brandsPage=($_GET['section']??'')==='brands' || in_array($_POST['action']??'',$brandActions,true);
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
    $importPage=>'Bulk import',
    default=>'Products',
};
if($_SERVER['REQUEST_METHOD']==='GET' && ((!$loggedIn && !$loginPage) || ($loggedIn && $loginPage))) {
    header('Location: '.($loggedIn?'/admin.php':'/login'),true,302); exit;
}
if($loggedIn && $importPage && $_SERVER['REQUEST_METHOD']==='GET' && ($_GET['download']??'')==='template') product_import_template();
$error='';
$notice=(string)($_SESSION['notice']??''); unset($_SESSION['notice']);
$created=[]; $formProduct=null; $heroDraft=null; $importIssues=[]; $staleCatalog=false;
function catalog_redirect(string $message,string $destination='/admin.php'): never {
    $_SESSION['notice']=$message; header('Location: '.$destination,true,303); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        if(!$_POST && (int)($_SERVER['CONTENT_LENGTH']??0)>0) {
            http_response_code(413);
            throw new RuntimeException('This upload exceeds the server size limit. Try smaller photos or split the import into batches.');
        }
        $action=product_form_value($_POST,'action');
        if($loginPage && $action!=='login') { http_response_code(400); throw new RuntimeException('This page only accepts sign-in requests.'); }
        if(!$loginPage && in_array($action,['login','setup'],true)) { header('Location: /login',true,303); exit; }
        if(!$loggedIn && $action!=='login') { http_response_code(401); throw new RuntimeException('Please sign in to manage the website.'); }
        if(!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf'])) { http_response_code(403); throw new RuntimeException('Your session expired. Reload this page and try again.'); }
        if($action==='login') {
            $ip=hash('sha256',(string)($_SERVER['REMOTE_ADDR']??'unknown'));
            $q=db()->prepare('SELECT attempts, UNIX_TIMESTAMP(last_attempt) AS last_attempt FROM admin_login_attempts WHERE address_hash=?'); $q->execute([$ip]); $attempt=$q->fetch();
            if($attempt && (int)$attempt['attempts']>=ADMIN_LOGIN_MAX_ATTEMPTS && (int)$attempt['last_attempt']>time()-ADMIN_LOGIN_WINDOW_SECONDS) { http_response_code(429); throw new RuntimeException('Too many attempts. Try again in '.(int)ceil(ADMIN_LOGIN_WINDOW_SECONDS/60).' minutes.'); }
            db()->prepare('INSERT INTO admin_login_attempts (address_hash,attempts) VALUES (?,1) ON DUPLICATE KEY UPDATE attempts=IF(last_attempt < DATE_SUB(NOW(), INTERVAL ? SECOND),1,attempts+1), last_attempt=NOW()')->execute([$ip,ADMIN_LOGIN_WINDOW_SECONDS]);
            $email=strtolower(product_form_value($_POST,'email')); $password=(string)($_POST['password']??'');
<<<<<<< HEAD
            if(!$account || !password_verify($password,$account['password_hash']) || $email==='' || !hash_equals(strtolower($account['email']),$email)) { http_response_code(401); throw new RuntimeException('The email or password is incorrect.'); }
            $hash=$account['password_hash'];
=======
            if($action==='setup') {
                if($account) throw new RuntimeException('An administrator account already exists.');
                $key=(string)database_config()['setup_key'];
                if($key==='') throw new RuntimeException('Set a private DB_SETUP_KEY in your website configuration before creating an administrator.');
                if(!hash_equals($key,product_form_value($_POST,'setup_key'))) throw new RuntimeException('The private setup key is incorrect.');
                if(!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) throw new RuntimeException('Enter a valid email address.');
                if(strlen($password)<12 || strlen($password)>72) throw new RuntimeException('Use a password with 12 to 72 characters.');
                $hash=password_hash($password,PASSWORD_DEFAULT);
                db()->prepare('INSERT INTO site_admins (id,email,password_hash) VALUES (1,?,?)')->execute([$email,$hash]);
            } else {
                if(!$account || !password_verify($password,$account['password_hash']) || $email==='' || !hash_equals(strtolower($account['email']),$email)) { http_response_code(401); throw new RuntimeException('The email or password is incorrect.'); }
                $hash=$account['password_hash'];
            }
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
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
        } elseif(in_array($action,$brandActions,true)) {
            save_brand_logo($action,$_POST,$_FILES,$created);
            catalog_redirect($action==='save_brand_logo'?'Logo published.':'Logo removed.','/admin.php?section=brands');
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
        } elseif($action==='import_products') {
            $count=product_import($_FILES,product_form_value($_POST,'version'),$products,$created);
            catalog_redirect($count===1?'1 product imported and published.':$count.' products imported and published.');
<<<<<<< HEAD
        } elseif(in_array($action,['add_category','rename_category','delete_category'],true)) {
            $name=trim(product_form_value($_POST,'category_name'));
            $newName=trim(product_form_value($_POST,'new_category_name'));
            $version=product_form_value($_POST,'category_version');
            update_site_content(static function(array $latest) use($action,$name,$newName,$version): array {
                $current=array_values(array_unique(array_filter(array_map('strval',$latest['product_categories']??[]))));
                $names=array_values(array_unique(array_filter(array_merge($current,array_column($latest['products'],'type'))))); sort($names,SORT_NATURAL|SORT_FLAG_CASE);
                if(!hash_equals(hash('sha256',json_encode($names,JSON_THROW_ON_ERROR)),$version)) throw new RuntimeException('Categories changed in another window. Reload and try again.');
                if($action==='add_category') {
                    if($name==='' || strlen($name)>60 || preg_match('/[<>\x00-\x1F]/',$name)) throw new RuntimeException('Enter a category name up to 60 characters.');
                    foreach($names as $existing) if(mb_strtolower(trim((string)$existing))===mb_strtolower($name)) throw new RuntimeException('That category already exists.');
                    $current[]=$name;
                } elseif($action==='rename_category') {
                    if(!in_array($name,$names,true)) throw new RuntimeException('This category no longer exists.');
                    if($newName==='' || strlen($newName)>60 || preg_match('/[<>\x00-\x1F]/',$newName)) throw new RuntimeException('Enter a category name up to 60 characters.');
                    foreach($names as $existing) if($existing!==$name && mb_strtolower(trim((string)$existing))===mb_strtolower($newName)) throw new RuntimeException('That category name is already in use.');
                    foreach($latest['products'] as &$product) if(trim((string)($product['type']??''))===$name) $product['type']=$newName;
                    unset($product);
                    $current=array_values(array_filter($current,static fn(string $category): bool=>$category!==$name));
                    $current[]=$newName;
                } else {
                    if(!in_array($name,$current,true)) throw new RuntimeException('This category no longer exists.');
                    foreach($latest['products'] as $product) if(mb_strtolower(trim((string)($product['type']??'')))===mb_strtolower($name)) throw new RuntimeException('Move its products to another category before deleting it.');
                    $current=array_values(array_filter($current,static fn(string $category): bool=>$category!==$name));
                }
                $latest['product_categories']=$current;
                return $latest;
            });
            catalog_redirect(match($action){'add_category'=>'Category created.','rename_category'=>'Category updated.','delete_category'=>'Category deleted.'});
=======
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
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
            $formProduct=array_filter($_POST,'is_string');
            $formProduct['keep_images']=array_values(array_filter((array)($_POST['keep_images']??[]),'is_string'));
            $product=product_from_form($_POST);
            $keep=$_POST['keep_images']??[];
            if(!is_array($keep)) throw new RuntimeException('The gallery selection is invalid.');
            $mainCandidates=product_upload_candidates(product_upload_file_list($_FILES['main_image']??[]));
            $galleryCandidates=product_upload_candidates(product_upload_file_list($_FILES['gallery_images']??[]));
            if(count($mainCandidates)>1) throw new RuntimeException('Choose one cover image.');
            product_catalog_mutate($version,static function(array $catalog) use($index,$product,$keep,$mainCandidates,$galleryCandidates,&$created): array {
                if($index!==null && !isset($catalog[$index])) throw new RuntimeException('This product no longer exists.');
                if($index===null) product_require_capacity($catalog,1);
                product_require_unique_slug($catalog,$product['slug'],$index);
                $old=$index===null?[]:$catalog[$index];
<<<<<<< HEAD
                $allowed=empty($old['image'])?[]:array_slice(product_images($old),1);
=======
                $allowed=$old['images']??[];
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
                foreach($keep as $image) {
                    if(!is_string($image) || $image===($old['image']??'') || !in_array($image,$allowed,true)) throw new RuntimeException('The gallery selection is no longer valid.');
                }
                $keep=array_values(array_unique($keep));
                if(!$mainCandidates && empty($old['image'])) throw new RuntimeException('Upload a cover image for this product.');
                if(1+count($keep)+count($galleryCandidates)>PRODUCT_IMAGE_LIMIT) {
                    throw new RuntimeException('Use at most '.PRODUCT_IMAGE_LIMIT.' photos per product, including its cover. Remove a gallery photo before adding another.');
                }
                $main=product_store_uploads($mainCandidates,$created);
                $gallery=product_store_uploads($galleryCandidates,$created);
                $saved=array_replace($old,$product);
                $saved['image']=$main[0]??$old['image'];
                $saved['images']=array_merge($keep,$gallery);
                if($index===null) $catalog[]=$saved; else $catalog[$index]=$saved;
                return $catalog;
            });
            catalog_redirect($index===null?'Product published. It is now on your website.':'Product updated. Your changes are live.');
        } else {
            http_response_code(400); throw new RuntimeException('This action is not available in the product dashboard.');
        }
    } catch(Throwable $exception) {
        foreach($created as $file) if(is_file($file)) unlink($file);
        if($exception instanceof ProductImportValidation) $importIssues=$exception->issues;
        if($exception instanceof ProductCatalogChanged) { $staleCatalog=true; $formProduct=null; http_response_code(409); }
        if($exception instanceof PDOException || $exception instanceof Error) { error_log($exception->getMessage()); $error='We could not save your changes. Please try again.'; }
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
        'download'=>'<path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>',
        'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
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
$productsPage=!($importPage || $servicesPage || $heroPage || $brandsPage || $areasPage || $amcPage || $testimonialsPage || $faqPage || $inboxPage || $contactInfoPage);
<<<<<<< HEAD
$editIndex=$productsPage && is_string($_GET['edit']??null) && ctype_digit($_GET['edit'])?(int)$_GET['edit']:null;
=======
$editIndex=$productsPage && isset($_GET['edit']) && ctype_digit((string)$_GET['edit'])?(int)$_GET['edit']:null;
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
$editing=$loggedIn && $productsPage && !$staleCatalog && (isset($_GET['new']) || $editIndex!==null || $formProduct!==null);
if($editIndex!==null && !isset($products[$editIndex])) { $editing=false; $error='This product no longer exists.'; }
if($formProduct!==null) { $raw=product_form_value($_POST,'product_index'); $editIndex=$raw!=='' && ctype_digit($raw)?(int)$raw:null; }
$editProduct=$formProduct??($editIndex!==null?($products[$editIndex]??[]):[]);
$original=$editIndex!==null?($products[$editIndex]??[]):[];
<<<<<<< HEAD
if($editing) $dashboardTitle=$editIndex===null?'Add product':'Edit product';
$categories=array_values(array_unique(array_filter(array_column($products,'type'))));
$managedCategories=array_values(array_unique(array_filter(array_map('strval',$content['product_categories']??[]))));
$categories=array_values(array_unique(array_merge($categories,$managedCategories))); sort($categories,SORT_NATURAL|SORT_FLAG_CASE);
$categoryVersion=hash('sha256',json_encode($categories,JSON_THROW_ON_ERROR));
=======
$categories=array_values(array_unique(array_filter(array_column($products,'type')))); sort($categories);
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
$photoCount=array_sum(array_map(static fn(array $product): int=>count(product_images($product)),$products));
$remainingSlots=max(0,PRODUCT_LIMIT-count($products));
$version=catalog_version($products);
$heroState=hero_content($content);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= e($loggedIn?$dashboardTitle:'Sign in') ?> · <?= e($settings['site_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="/assets/css/admin.css?v=<?= filemtime(__DIR__.'/assets/css/admin.css') ?>">
    <link rel="stylesheet" href="/assets/css/admin-theme.css?v=<?= filemtime(__DIR__.'/assets/css/admin-theme.css') ?>">
</head>
<body class="<?= !$loggedIn?'login-body':'' ?>">
<?php if(!$loggedIn): ?>
    <?php require __DIR__.'/app/includes/admin-login.php'; ?>
<?php else: ?>
    <a class="admin-skip" href="#admin-main">Skip to content</a>
    <div class="dashboard">
        <?php require __DIR__.'/app/includes/admin-sidebar.php'; ?>
        <div class="workspace">
            <header class="topbar">
<<<<<<< HEAD
                <div class="topbar-inner">
                    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/admin.php">Website studio</a><span aria-hidden="true">/</span><strong aria-current="page"><?= e($dashboardTitle) ?></strong></nav>
                    <a class="topbar-link" href="/" target="_blank" rel="noopener">View website <?= dash_icon('arrow') ?></a>
                </div>
            </header>
            <main class="main-content" id="admin-main" tabindex="-1">
=======
                <div class="breadcrumb">Website studio <span aria-hidden="true">/</span> <strong><?= e($dashboardTitle) ?></strong></div>
                <a class="topbar-link" href="/" target="_blank" rel="noopener">View website <?= dash_icon('arrow') ?></a>
            </header>
            <main class="main-content" id="admin-main">
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
                <?php if($error): ?>
                    <div class="alert error" role="alert">
                        <div><?= e($error) ?><?= $formProduct!==null?' If you selected new images, please select them again.':'' ?></div>
                        <?php if($importIssues): ?><ul><?php foreach($importIssues as $issue): ?><li><?= e($issue) ?></li><?php endforeach ?></ul><?php endif ?>
                    </div>
                <?php endif ?>
                <?php if($notice): ?><div class="alert success" role="status"><?= dash_icon('check') ?> <?= e($notice) ?></div><?php endif ?>
                <?php
                $view=match(true) {
                    $contactInfoPage=>'contact-info-editor',
                    $inboxPage=>'contact-inbox',
                    $faqPage=>'faq-editor',
                    $testimonialsPage=>'testimonial-editor',
                    $amcPage=>'amc-editor',
                    $areasPage=>'area-editor',
                    $brandsPage=>'brand-editor',
                    $servicesPage=>'service-editor',
                    $heroPage=>'hero-editor',
                    $importPage=>'product-import',
                    $editing=>'product-editor',
                    default=>'product-list',
                };
                require __DIR__.'/app/includes/'.$view.'.php';
                ?>
                <footer class="workspace-footer"><span><?= e($settings['site_name']) ?> © <?= date('Y') ?></span></footer>
            </main>
        </div>
    </div>
<?php endif ?>
<script src="/assets/js/admin.js?v=<?= filemtime(__DIR__.'/assets/js/admin.js') ?>" defer></script>
</body>
</html>
