<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') { http_response_code(404); exit; }
if(!str_ends_with((string)getenv('DB_NAME'),'_test')) { fwrite(STDERR,"Use a dedicated DB_NAME ending in _test.\n"); exit(1); }
require dirname(__DIR__).'/app/helpers/functions.php';
require dirname(__DIR__).'/app/helpers/product-admin.php';
require dirname(__DIR__).'/app/data/content.php';
require dirname(__DIR__).'/app/helpers/hero.php';
require dirname(__DIR__).'/app/helpers/service-admin.php';
require dirname(__DIR__).'/app/helpers/brand-admin.php';
require dirname(__DIR__).'/app/helpers/area-admin.php';
require dirname(__DIR__).'/app/helpers/amc-admin.php';
require dirname(__DIR__).'/app/helpers/testimonial-admin.php';
require dirname(__DIR__).'/app/helpers/faq-admin.php';
require dirname(__DIR__).'/app/helpers/contact-info-admin.php';
$cookie=tempnam(sys_get_temp_dir(),'product-test-');
$base=getenv('CMS_TEST_URL')?:'http://127.0.0.1:8088';
$files=[];
$importFixtures=[];
$contactRequestKeys=[];
function check(bool $ok,string $label): void { if(!$ok) throw new RuntimeException($label); echo 'PASS: '.$label."\n"; }
function request(string $path,?array $post=null): array {
    global $base,$cookie;
    $c=curl_init($base.$path); $location='';
    curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_HEADERFUNCTION=>static function($c,$header) use(&$location) { if(stripos($header,'Location:')===0) $location=trim(substr($header,9)); return strlen($header); }]);
    if($post!==null) {
        $flatten=static function(array $fields,string $prefix='') use(&$flatten): array {
            $result=[];
            foreach($fields as $key=>$value) { $name=$prefix!==''?$prefix.'['.$key.']':(string)$key; if(is_array($value)) $result+=$flatten($value,$name); else $result[$name]=$value instanceof CURLFile?$value:(string)$value; }
            return $result;
        };
        curl_setopt($c,CURLOPT_POST,true); curl_setopt($c,CURLOPT_POSTFIELDS,count(array_filter($post,static fn($v)=>$v instanceof CURLFile))?$flatten($post):http_build_query($post));
    }
    $body=curl_exec($c); $status=curl_getinfo($c,CURLINFO_RESPONSE_CODE);
    return [$status,$body,$location];
}
function hidden_value(string $html,string $name): string { preg_match('/name="'.preg_quote($name,'/').'"[^>]*value="([^"]*)"/',$html,$m); return html_entity_decode($m[1]??'',ENT_QUOTES,'UTF-8'); }
function product_fields(string $html,?int $index=null): array {
    return ['action'=>'save_product','csrf'=>hidden_value($html,'csrf'),'version'=>hidden_value($html,'version'),'product_index'=>$index===null?'':(string)$index,
        'name'=>'Integration purifier','type'=>'Test category','price'=>'₹9,999','capacity'=>'8 L','tag'=>'New','summary'=>'Test short description','description'=>'Test product description','slug'=>'integration-purifier','warranty'=>'1 year','ideal_for'=>'Homes','features'=>"Feature one\nFeature two",'specs'=>"Storage: 8 litres\nCustom spec: Custom value"];
}
function upload_image(): CURLFile { return new CURLFile(dirname(__DIR__).'/assets/images/shree-ji-logo.png','image/png','product.png'); }
function test_catalog(): array { return hydrate_content(db_document('content')??[])['products']; }
function remember_files(array $product): void { global $files; foreach(array_merge([$product['image']],$product['images']) as $image) if(str_starts_with($image,'uploads/')) $files[]=basename($image); }
function import_sheet(array $rows,string $format='csv'): CURLFile {
    global $importFixtures;
    $path=tempnam(sys_get_temp_dir(),'shreeji-import-');
    $importFixtures[]=$path;
    if($format==='csv') {
        $stream=fopen($path,'wb');
        foreach($rows as $row) fputcsv($stream,$row,',','"','');
        fclose($stream);
    } else {
        require_once dirname(__DIR__).'/vendor/autoload.php';
        $book=new PhpOffice\PhpSpreadsheet\Spreadsheet();
        $book->getActiveSheet()->fromArray($rows);
        PhpOffice\PhpSpreadsheet\IOFactory::createWriter($book,ucfirst($format))->save($path);
        $book->disconnectWorksheets();
    }
    return new CURLFile($path,'application/octet-stream','catalog.'.$format);
}
function import_fields(string $html): array {
    return ['action'=>'import_products','csrf'=>hidden_value($html,'csrf'),'version'=>hidden_value($html,'version')];
}
function hero_fields(string $html): array {
    $hero=hero_content(hydrate_content(db_document('content')??[]));
    $post=$hero; unset($post['images']);
    $post['trust']=implode("\n",$hero['trust']); $post['avatars']=implode("\n",$hero['avatars']);
    $post['keep_hero_images']=$hero['images']; $post['csrf']=hidden_value($html,'csrf'); $post['hero_version']=hidden_value($html,'hero_version'); $post['action']='save_hero';
    return $post;
}
$backup=db_document('content'); $adminBackup=db()->query('SELECT email,password_hash FROM site_admins WHERE id=1')->fetch();
try {
    db()->exec('DELETE FROM site_admins');
    $baseline=default_content(); $baseline['products']=[]; db_save_document('content',$baseline);
    [$s,$html,$to]=request('/admin.php'); check($s===302 && $to==='/login','Signed-out dashboard redirects to login');
    [$s,$html,$to]=request('/admin.php?section=inquiries'); check($s===302 && $to==='/login','Contact inbox requires sign-in');
    [$s,$html]=request('/contact-submit.php'); check($s===405,'Contact submission endpoint accepts POST only');
    [$s,$html]=request('/?hero_preview=1'); check($s===403,'Unsaved hero preview requires authentication');
    [$s,$html]=request('/login'); $token=hidden_value($html,'csrf');
<<<<<<< HEAD
    foreach(['save_product','delete_product','import_products','save_service','delete_service','save_service_headings','save_brands','save_brand_logo','remove_brand_logo','save_areas','save_plan','delete_plan','save_amc_section','save_review','delete_review','save_testimonial_copy','save_faq','delete_faq','save_faq_copy','save_contact_info','save','upload'] as $action) { [$s,$body]=request('/admin.php',['action'=>$action,'csrf'=>$token]); check($s===401 && !str_contains($body,'id="product-form"'),'Anonymous '.$action.' denied'); }
=======
    foreach(['save_product','delete_product','import_products','save_service','delete_service','save_service_headings','save_brands','save_areas','save_plan','delete_plan','save_amc_section','save_review','delete_review','save_testimonial_copy','save_faq','delete_faq','save_faq_copy','save_contact_info','save','upload'] as $action) { [$s,$body]=request('/admin.php',['action'=>$action,'csrf'=>$token]); check($s===401 && !str_contains($body,'id="product-form"'),'Anonymous '.$action.' denied'); }
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
    [$s,$html,$to]=request('/login',['action'=>'setup','csrf'=>$token,'setup_key'=>database_config()['setup_key'],'email'=>'admin@example.test','password'=>'ProductTest-493782']); check($s===303 && $to==='/admin.php','Administrator setup');
    [$s,$html]=request('/admin.php'); check($s===200 && str_contains($html,'Add your first product') && !str_contains($html,'Business &amp; page headings'),'Product-only empty dashboard');
    [$s,$html]=request('/products/');
    check($s===200 && str_contains($html,'class="catalog-empty"') && !str_contains($html,'id="catalog-search"'),'Empty storefront catalog displays a message without unusable filters');
    [$s,$html]=request('/admin.php?new=1'); $post=product_fields($html);
    [$s,$body]=request('/admin.php?new=1',$post); check(str_contains($body,'Upload a cover image') && test_catalog()===[],'New products require a cover image');
    $post['csrf']='invalid'; $post['main_image']=upload_image(); [$s,$body]=request('/admin.php?new=1',$post); check($s===403 && test_catalog()===[],'Invalid CSRF cannot create products');
    [$s,$html]=request('/admin.php?new=1'); $post=product_fields($html); $post['main_image']=upload_image(); $post['gallery_images[0]']=upload_image();
    [$s,$body,$to]=request('/admin.php?new=1',$post); $catalog=test_catalog(); check($s===303 && count($catalog)===1 && $to==='/admin.php','Product creation persists in MySQL'); remember_files($catalog[0]);
    check($catalog[0]['name']==='Integration purifier' && $catalog[0]['specs']['Custom spec']==='Custom value' && count($catalog[0]['features'])===2,'Product fields and custom specifications persist');
    check(str_starts_with($catalog[0]['image'],'uploads/') && count($catalog[0]['images'])===1,'Cover and gallery uploads attach directly to product');
    [$s,$bytes]=request('/assets/uploads.php?file='.basename($catalog[0]['image'])); check($s===200 && str_starts_with($bytes,"\x89PNG"),'Uploaded cover streams publicly');
    [$s,$html]=request('/product.php?slug=integration-purifier'); check($s===200 && str_contains($html,'Custom value'),'Published product appears on website');
    [$s,$html]=request('/product/integration-purifier'); check($s===200 && str_contains($html,'Custom value'),'Clean product URL opens the published product directly');
    [$s,$html]=request('/admin.php'); $csrf=hidden_value($html,'csrf');
    [$s,$body]=request('/admin.php',['action'=>'save','csrf'=>$csrf,'section'=>'settings','payload'=>'{}']); check($s===400 && db_document('content')['settings']===$baseline['settings'],'Removed website editor endpoint cannot change settings');
    [$s,$html]=request('/admin.php?new=1'); $duplicate=product_fields($html); $duplicate['main_image']=upload_image(); [$s,$body]=request('/admin.php?new=1',$duplicate); check(count(test_catalog())===1 && str_contains($body,'Another product uses this URL'),'Duplicate product URLs rejected');
    [$s,$html]=request('/admin.php?edit=0'); $update=product_fields($html,0); $oldVersion=$update['version']; $update['name']='Updated purifier'; $update['price']='₹10,499';
    [$s,$body]=request('/admin.php?edit=0',$update); $catalog=test_catalog(); check($s===303 && $catalog[0]['name']==='Updated purifier' && $catalog[0]['images']===[],'Product edits and gallery removal persist without reuploading cover');
    [$s,$body]=request('/admin.php',['action'=>'delete_product','product_index'=>'0','csrf'=>$update['csrf'],'version'=>$oldVersion]); check(str_contains($body,'catalog changed') && count(test_catalog())===1,'Stale deletion rejected');
    [$s,$html]=request('/admin.php?edit=0'); $update=product_fields($html,0); $update['slug']='updated-purifier'; $update['main_image']=upload_image();
    [$s,$body]=request('/admin.php?edit=0',$update); $catalog=test_catalog(); remember_files($catalog[0]); check($s===303 && count(product_images($catalog[0]))===1,'Cover replacement works without unrelated fallback gallery images');
    $legacy=db_document('content');
    $legacy['products'][0]['images']="hero-kitchen-2.jpg\nhero-kitchen-3.jpg";
    $legacy['products'][0]['legacy_note']='Preserve older product metadata';
    db_save_document('content',$legacy);
    [$s,$html]=request('/admin.php?edit=0');
    $update=product_fields($html,0)+['keep_images'=>['hero-kitchen-2.jpg','hero-kitchen-3.jpg']];
    [$s,$body]=request('/admin.php?edit=0',$update);
    $catalog=test_catalog();
    check($s===303 && $catalog[0]['images']===['hero-kitchen-2.jpg','hero-kitchen-3.jpg'] &&
        $catalog[0]['legacy_note']==='Preserve older product metadata','Editing a legacy gallery preserves selected images and saved metadata');
    [$s,$html]=request('/admin.php?edit=0');
    [$s,$body]=request('/admin.php',['action'=>'delete_product','csrf'=>hidden_value($html,'csrf'),'product_index'=>'0','version'=>hidden_value($html,'version')]); check($s===303 && test_catalog()===[],'Delete final product leaves an empty catalog');
    $after=db_document('content'); $before=$baseline; unset($after['products'],$before['products']); check($after===$before,'Product management preserves all other website content');

    [$s,$html]=request('/admin.php?new=1');
    $tooManyPhotos=product_fields($html)+['main_image'=>upload_image(),'gallery_images[0]'=>upload_image(),'gallery_images[1]'=>upload_image(),'gallery_images[2]'=>upload_image()];
    [$s,$body]=request('/admin.php?new=1',$tooManyPhotos);
    check(str_contains($body,'at most 3 photos') && test_catalog()===[],'Single entry rejects a fourth photo');
    $importUrl='/admin.php?section=import';
    [$s,$template]=request($importUrl.'&download=template');
    check($s===200 && str_contains($template,'name,category,image_1,image_2,image_3'),'Import template has the supported columns');
    [$s,$html]=request($importUrl); $import=import_fields($html);
    $header=['name','category','image_1','image_2','image_3'];
    $zipPath=tempnam(sys_get_temp_dir(),'shreeji-zip-'); $importFixtures[]=$zipPath;
    $zip=new ZipArchive(); $zip->open($zipPath,ZipArchive::OVERWRITE);
    $zip->addFile(dirname(__DIR__).'/assets/images/pureit-ultima-rock.jpg','Photos/cover.jpg');
    $zip->close();
    $photoZip=new CURLFile($zipPath,'application/zip','photos.zip');
    $importRow=['CSV purifier','Purifiers','cover.jpg','hero-kitchen-2.jpg','hero-kitchen-3.jpg'];
    [$s,$body]=request($importUrl,$import+['photo_zip'=>$photoZip,'catalog_sheet'=>import_sheet([$header,$importRow,['Missing cover','Purifiers','']])]);
    check(str_contains($body,'Row 3') && test_catalog()===[],'A missing cover rejects the entire batch');
    [$s,$body]=request($importUrl,$import+['photo_zip'=>$photoZip,'catalog_sheet'=>import_sheet([array_merge($header,['image_4']),$importRow])]);
    check(str_contains($body,'image_4') && test_catalog()===[],'Import rejects a fourth photo column');
    [$s,$body]=request($importUrl,$import+['photo_zip'=>$photoZip,'catalog_sheet'=>import_sheet([$header,$importRow])]);
    $catalog=test_catalog();
    check($s===303 && count($catalog)===1 && count(product_images($catalog[0]))===3,'CSV and ZIP import publishes a product with three photos');
    remember_files($catalog[0]);
    [$s,$body]=request('/assets/uploads.php?file='.basename($catalog[0]['image']));
    check($s===200 && str_starts_with($body,"\xff\xd8"),'The archived cover streams publicly');
    foreach(['xlsx','xls'] as $format) {
        [$s,$html]=request($importUrl);
        [$s,$body]=request($importUrl,import_fields($html)+['catalog_sheet'=>import_sheet([$header,[strtoupper($format).' purifier','Purifiers','hero-kitchen-1.jpg']],$format)]);
        $catalog=test_catalog();
        check($s===303 && end($catalog)['slug']===$format.'-purifier',strtoupper($format).' imports and creates the product URL from its name');
    }
    [$s,$html]=request($importUrl);
    [$s,$body]=request($importUrl,import_fields($html)+['catalog_sheet'=>import_sheet([$header,['XLSX purifier','Purifiers','hero-kitchen-1.jpg']])]);
    check(str_contains($body,'already exists') && count(test_catalog())===3,'An existing slug rejects an import');
    $fillRows=[$header];
    for($i=4;$i<=100;$i++) $fillRows[]=['Capacity product '.$i,'Purifiers','hero-kitchen-1.jpg'];
    [$s,$html]=request($importUrl);
    [$s,$body]=request($importUrl,import_fields($html)+['catalog_sheet'=>import_sheet(array_merge($fillRows,[['Over capacity','Purifiers','hero-kitchen-1.jpg']]))]);
    check(str_contains($body,'Available slots: 97') && count(test_catalog())===3,'Over-capacity batch leaves the catalog unchanged');
    [$s,$body]=request($importUrl,import_fields($html)+['catalog_sheet'=>import_sheet($fillRows)]);
    check($s===303 && count(test_catalog())===100,'Import can fill the catalog to exactly 100 products');
    [$s,$html]=request('/admin.php');
    $version=catalog_version(test_catalog());
    $overflow=product_fields($html)+['main_image'=>upload_image()]; $overflow['version']=$version;
    [$s,$body]=request('/admin.php?new=1',$overflow);
    check(str_contains($body,'Available slots: 0') && count(test_catalog())===100,'Server rejects single entry at 100 products');
    db_save_document('content',$baseline);

    $beforeHero=db_document('content');
    [$s,$html]=request('/admin.php?section=hero'); check($s===200 && str_contains($html,'id="hero-form"'),'Focused homepage hero editor loads');
    $heroPost=hero_fields($html); $heroPost['title']='A custom home hero'; $heroPost['accent']='Edited in the dashboard'; $heroPost['primary_label']='Talk to us'; $heroPost['primary_url']='/contact'; $heroPost['accent_color']='#123abc'; $heroPost['overlay_opacity']=70; $heroPost['autoplay']=0; $heroPost['interval']=7; $heroPost['stats']=[['value'=>'250+','label'=>'Custom installations','icon'=>'drop']];
    $heroPost['hero_images[0]']=upload_image();
    [$s,$body,$to]=request('/admin.php?section=hero',$heroPost); $saved=hero_content(hydrate_content(db_document('content'))); foreach($saved['images'] as $image) if(str_starts_with($image,'uploads/'))$files[]=basename($image);
    check($s===303 && $to==='/admin.php?section=hero' && $saved['title']==='A custom home hero','Hero changes persist in MySQL');
    [$s,$home]=request('/'); check($s===200 && str_contains($home,'A custom home hero') && str_contains($home,'Custom installations') && str_contains($home,'--hero-accent-color:#123abc') && str_contains($home,'data-autoplay="0"') && str_contains($home,'href="/contact"'),'Hero copy, statistics, colours, links and slider settings render on homepage');
    $afterHero=db_document('content'); unset($beforeHero['hero'],$afterHero['hero']); check($beforeHero===$afterHero,'Hero saves preserve products and other website content');
    [$s,$body]=request('/admin.php?section=hero',$heroPost); check(str_contains($body,'hero changed in another window'),'Stale hero saves rejected');
    [$s,$html]=request('/admin.php?section=hero'); $unsafe=hero_fields($html); $unsafe['primary_url']='javascript:alert(1)'; $unsafe['title']='Unsaved draft kept';
    [$s,$body]=request('/admin.php?section=hero',$unsafe); check(str_contains($body,'Use a site link') && hero_content(hydrate_content(db_document('content')))['primary_url']==='/contact','Unsafe hero button URLs rejected');
    check(str_contains($body,'value="Unsaved draft kept"'),'Validation errors preserve unsaved hero text');
    [$s,$html]=request('/admin.php?section=hero'); $minimal=hero_fields($html); $minimal['keep_hero_images']=[]; $minimal['stats']=[]; $minimal['trust']=''; $minimal['avatars']=''; $minimal['show_badge']=0; $minimal['show_primary']=0; $minimal['show_secondary']=0; $minimal['show_proof']=0; $minimal['show_stats']=0;
    [$s,$body]=request('/admin.php?section=hero',$minimal); $saved=hero_content(hydrate_content(db_document('content'))); check($s===303 && $saved['images']===[] && $saved['stats']===[] && $saved['trust']===[],'Empty hero images, statistics and highlights remain empty');
    [$s,$html]=request('/admin.php?section=hero'); $hidden=hero_fields($html); $hidden['enabled']=0;
    [$s,$body]=request('/admin.php?section=hero',$hidden); [$s,$home]=request('/'); check(!str_contains($home,'id="home"'),'Hero can be hidden entirely');
    [$s,$html]=request('/admin.php?section=hero'); $shown=hero_fields($html); $shown['enabled']=1; request('/admin.php?section=hero',$shown); [$s,$home]=request('/'); check(str_contains($home,'id="home"'),'Hero visibility can be restored');
    [$s,$preview]=request('/?hero_preview=1'); check($s===200 && str_contains($preview,'hero-preview.js'),'Authenticated preview uses actual hero rendering');
    $serviceUrl='/admin.php?section=services';
    $beforeServices=db_document('content');
    [$s,$form]=request($serviceUrl.'&new=1');
    $servicePost=[
        'action'=>'save_service','csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),
        'title'=>'Test water analysis','description'=>'A new public service','price'=>'Ask for a quote',
        'button'=>'Book analysis','url'=>'/contact#analysis','points'=>"Water sample\nDetailed report",
    ];
    $serviceIndex=count($beforeServices['services']);
    [$s,$html]=request($serviceUrl,array_replace($servicePost,['url'=>'javascript:example()']));
    check($s!==303 && str_contains($html,'Enter a website link') && db_document('content')===$beforeServices,'Services reject unsafe button links');
    [$s,$html,$to]=request($serviceUrl,$servicePost+['main_image'=>upload_image()]);
    $afterServices=db_document('content');
    if(isset($afterServices['services'][$serviceIndex]['image'])) $files[]=basename($afterServices['services'][$serviceIndex]['image']);
    check($s===303 && $to===$serviceUrl && count($afterServices['services'])===$serviceIndex+1,'Service and image publish to MySQL');
    $serviceImage=$afterServices['services'][$serviceIndex]['image'];
    [$s,$image]=request('/assets/uploads.php?file='.basename($serviceImage)); check($s===200 && str_starts_with($image,"\x89PNG"),'Uploaded service image is publicly served');
    foreach(['/','/services/'] as $path) {
        [$s,$page]=request($path);
        check($s===200 && str_contains($page,'Test water analysis') && str_contains($page,'Detailed report') && str_contains($page,'href="/contact#analysis"'),'Service updates appear on '.$path);
    }
    [$s,$html]=request($serviceUrl);
    $mutate=['csrf'=>hidden_value($html,'csrf'),'version'=>hidden_value($html,'version'),'service_index'=>(string)$serviceIndex];
    [$s,$html]=request($serviceUrl,$mutate+['action'=>'move_service_up']);
    check($s===303 && db_document('content')['services'][$serviceIndex-1]['title']==='Test water analysis','Service order can change');
    [$s,$html]=request($serviceUrl,$mutate+['action'=>'delete_service']);
    check($s!==303 && str_contains($html,'services list changed'),'Stale service deletion rejected');
    [$s,$form]=request($serviceUrl.'&edit='.($serviceIndex-1));
    $updatedPost=array_replace($servicePost,['version'=>hidden_value($form,'version'),'service_index'=>(string)($serviceIndex-1),'price'=>'Updated quote']);
    [$s,$html]=request($serviceUrl,$updatedPost);
    $updatedService=db_document('content')['services'][$serviceIndex-1];
    check($s===303 && $updatedService['price']==='Updated quote' && $updatedService['image']===$serviceImage,'Service edits keep the previous image');
    [$s,$form]=request($serviceUrl.'&edit='.($serviceIndex-1));
    [$s,$html]=request($serviceUrl,['action'=>'delete_service','csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'service_index'=>(string)($serviceIndex-1)]);
    check($s===303 && db_document('content')===$beforeServices,'Service deletion preserves the other website content');
    $headingPost=service_headings($beforeServices['settings']);
    $headingPost['services_title']='Browse our services'; $headingPost['page_services_title']='Water care services';
    [$s,$form]=request($serviceUrl);
    [$s,$html]=request($serviceUrl,$headingPost+['action'=>'save_service_headings','csrf'=>hidden_value($form,'csrf'),'heading_version'=>hidden_value($form,'heading_version')]);
    check($s===303 && db_document('content')['settings']['services_title']==='Browse our services','Service headings persist');
    [$s,$home]=request('/'); [$s,$servicesPage]=request('/services/');
    check(str_contains($home,'Browse our services') && str_contains($servicesPage,'Water care services'),'New headings display on both pages');
    $brandsUrl='/admin.php?section=brands';
    $beforeBrands=db_document('content');
    [$s,$form]=request($brandsUrl);
    check($s===200 && str_contains($form,'Brands we deal in') && str_contains($form,'name="brands"'),'Brands editor loads existing settings');
    $brandsPost=brand_editor_values($beforeBrands);
    $brandsPost['brands']="New & First\nSecond Brand\nThird Brand\nFourth Brand\nFifth Brand\nSixth Brand\nSeventh Brand\nSecond Brand";
    $brandsPost['brand_feature_title']='Our purifier brands';
    $brandsPost['brand_feature_card_label']='Available for service';
    $brandsPost['brand_feature_more']='More brands we support';
    $brandsPost['brand_feature_disclaimer']='Independent service provider';
    $brandsPost+=['action'=>'save_brands','csrf'=>hidden_value($form,'csrf'),'brand_version'=>hidden_value($form,'brand_version')];
    [$s,$html]=request($brandsUrl,array_replace($brandsPost,['csrf'=>'invalid']));
    check($s===403 && db_document('content')===$beforeBrands,'Invalid CSRF cannot update brands');
    [$s,$html,$to]=request($brandsUrl,$brandsPost);
    check($s===303 && $to===$brandsUrl,'Brand changes publish');
    $afterBrands=db_document('content');
    $expectedBrands=$beforeBrands;
    foreach(BRAND_COPY_FIELDS as $key=>$label) $expectedBrands['settings'][$key]=$brandsPost[$key];
    $expectedBrands['settings']['brands']=['New & First','Second Brand','Third Brand','Fourth Brand','Fifth Brand','Sixth Brand','Seventh Brand'];
    check($afterBrands===$expectedBrands,'Only brand settings change in MySQL and duplicate names are removed');
    [$s,$home]=request('/');
    check($s===200 && !str_contains($home,'class="brand-gallery"'),'Homepage omits the gallery when no brand has a logo');
    [$s,$page]=request('/products/');
    check($s===200 && str_contains($page,'New &amp; First') && str_contains($page,'Seventh Brand'),'Products page uses the same brand list');
    [$s,$html]=request($brandsUrl,$brandsPost);
    check($s!==303 && str_contains($html,'brands section changed'),'Stale brands edits are rejected');
    [$s,$form]=request($brandsUrl);
    $logoPost=['action'=>'save_brand_logo','brand'=>'New & First','csrf'=>hidden_value($form,'csrf'),'brand_version'=>hidden_value($form,'brand_version')];
    [$s,$html]=request($brandsUrl,$logoPost);
    check($s!==303 && str_contains($html,'Choose one logo image'),'Brand logo upload requires an image');
    [$s,$html,$to]=request($brandsUrl,$logoPost+['brand_logo'=>upload_image()]);
    $logoPath=brand_logo(db_document('content')['settings'],'New & First');
    $files[]=basename($logoPath);
    check($s===303 && $to===$brandsUrl && str_starts_with($logoPath,'uploads/'),'Uploading a logo publishes it for the selected brand');
    [$s,$home]=request('/');
    preg_match('~<section class="brand-gallery-section".*?</section>~s',$home,$logoSection);
    check($s===200 && substr_count($logoSection[0]??'','<img ')===1 && str_contains($logoSection[0],'alt="New &amp; First"') &&
        !str_contains($logoSection[0],'Available for service'),'Homepage gallery displays the logo image and accessible brand name without captions');
    [$s,$form]=request($brandsUrl);
    [$s,$html]=request($brandsUrl,array_replace($logoPost,['action'=>'remove_brand_logo','brand_version'=>hidden_value($form,'brand_version')]));
    check($s===303 && brand_logo(db_document('content')['settings'],'New & First')==='','Removing a logo hides it from the homepage');
    $contactInfoUrl='/admin.php?section=contact-info';
    $beforeContactInfo=db_document('content');
    [$s,$form]=request($contactInfoUrl);
    check($s===200 && str_contains($form,e($beforeContactInfo['settings']['address'])) && str_contains($form,'Instagram profile link'),'Contact info editor loads current business details');
    $contactInfoPost=[
        'address'=>'25 West Road, Jhansi','phone'=>'+91 81234 56780','whatsapp'=>'8234567890',
        'map_url'=>'https://maps.app.goo.gl/example','facebook_url'=>'https://www.facebook.com/example-contact',
        'instagram_url'=>'https://www.instagram.com/example-contact/',
        'action'=>'save_contact_info','csrf'=>hidden_value($form,'csrf'),'contact_info_version'=>hidden_value($form,'contact_info_version'),
    ];
    [$s,$body]=request($contactInfoUrl,array_replace($contactInfoPost,['facebook_url'=>'javascript:example()']));
    check($s!==303 && str_contains($body,'full HTTP or HTTPS URL') && db_document('content')===$beforeContactInfo,'Invalid social URLs cannot change contact info');
    [$s,$body,$to]=request($contactInfoUrl,$contactInfoPost);
    $expectedContactInfo=$beforeContactInfo;
    foreach(CONTACT_INFO_FIELDS as $key=>$label) $expectedContactInfo['settings'][$key]=$contactInfoPost[$key];
    $expectedContactInfo['settings']['phone']='+918123456780';
    $expectedContactInfo['settings']['whatsapp']='918234567890';
    check($s===303 && $to===$contactInfoUrl && db_document('content')===$expectedContactInfo,'Contact settings save independently and normalize phone numbers');
    foreach(['/','/contact/','/services/'] as $path) {
        [$s,$page]=request($path);
        check($s===200 && str_contains($page,'href="tel:+918123456780"') && str_contains($page,'https://wa.me/918234567890') &&
            str_contains($page,'25 West Road, Jhansi') && str_contains($page,'href="https://maps.app.goo.gl/example"') &&
            str_contains($page,'href="https://www.facebook.com/example-contact"') &&
            str_contains($page,'href="https://www.instagram.com/example-contact/"'),'Contact details and links update on '.$path);
    }
    [$s,$page]=request('/service-area/?area=sadar-bazar');
    check($s===200 && str_contains($page,'Call +918123456780 or message us on WhatsApp'),'Local service FAQ uses the updated phone number');
    [$s,$body]=request($contactInfoUrl,$contactInfoPost);
    check($s!==303 && str_contains($body,'contact info changed'),'Stale contact edits are rejected');
    [$s,$form]=request($contactInfoUrl);
    $clearLinks=array_replace($contactInfoPost,['map_url'=>'','facebook_url'=>'','instagram_url'=>'','contact_info_version'=>hidden_value($form,'contact_info_version')]);
    [$s,$body]=request($contactInfoUrl,$clearLinks);
    [$publicStatus,$page]=request('/contact/');
    check($s===303 && $publicStatus===200 && str_contains($page,'https://maps.google.com/?q=25%20West%20Road%2C%20Jhansi') &&
        !str_contains($page,'aria-label="Social media"'),'Blank optional links hide social profiles and use address-based directions');
    $areasUrl='/admin.php?section=areas';
    $beforeAreas=db_document('content');
    [$s,$form]=request($areasUrl);
    check($s===200 && str_contains($form,'name="areas"') && str_contains($form,'Civil Lines'),'Service areas editor loads the existing coverage list');
    $areasPost=area_editor_values($beforeAreas);
    $newAreas=['Sipri Bazar','Civil Lines','New & Central Colony','प्रेम नगर','बड़ागांव'];
    $areasPost['areas']=implode("\n",$newAreas);
    $areasPost['areas_title']='Our coverage across';
    $areasPost['areas_accent']='Jhansi and nearby';
    $areasPost['areas_intro']='Contact us for a local service visit.';
    $areasPost+=['action'=>'save_areas','csrf'=>hidden_value($form,'csrf'),'area_version'=>hidden_value($form,'area_version')];
    [$s,$body]=request($areasUrl,array_replace($areasPost,['areas'=>"Sipri Bazar\nsipri-bazar"]));
    check($s!==303 && str_contains($body,'use the same page link') && db_document('content')===$beforeAreas,'Duplicate service area links are rejected');
    [$s,$body,$to]=request($areasUrl,$areasPost);
    $expectedAreas=$beforeAreas;
    $expectedAreas['areas']=$newAreas;
    foreach(AREA_COPY_FIELDS as $key=>$label) $expectedAreas['settings'][$key]=$areasPost[$key];
    check($s===303 && $to===$areasUrl && db_document('content')===$expectedAreas,'Coverage and section text publish without changing other content');
    foreach(['/','/portfolio/'] as $path) {
        [$s,$page]=request($path);
        preg_match_all('~class="area-chip-name">([^<]+)~',$page,$areaChips);
        check($s===200 && str_contains($page,'Our coverage across') && $areaChips[1]===array_map('e',$newAreas),'Service area text and ordered buttons appear on '.$path);
    }
    [$s,$directory]=request('/service-area/');
    check($s===200 && str_contains($directory,'New &amp; Central Colony') && !str_contains($directory,'all 12 Jhansi neighbourhoods'),'Service area directory reflects the new list');
    foreach(['Civil Lines','New & Central Colony','प्रेम नगर','बड़ागांव'] as $area) {
        [$s,$page]=request('/service-area/?area='.rawurlencode(area_slug($area)));
        check($s===200 && str_contains($page,e($area)),'Service area page opens for '.$area);
    }
    [$s,$page]=request('/service-area/?area=nagra');
    check($s===404,'Removed area no longer has a public service page');
    [$s,$body]=request($areasUrl,$areasPost);
    check($s!==303 && str_contains($body,'service areas changed'),'Stale area edits are rejected');
    $amcUrl='/admin.php?section=amc';
    $beforeAmc=db_document('content');
    [$s,$form]=request($amcUrl);
    check($s===200 && str_contains($form,'Essential Care') && str_contains($form,'Section text and defaults'),'AMC editor loads existing plans and settings');
    foreach(['/','/services/'] as $path) {
        [$s,$page]=request($path);
        check($s===200 && str_contains($page,'MOST POPULAR') && str_contains($page,'Ask about this plan'),'Existing AMC copy still appears on '.$path);
    }
    $copyPost=array_replace(amc_editor_values($beforeAmc),[
        'amc_title'=>'Maintenance for every home','amc_badge'=>'Recommended plan',
        'amc_button'=>'Ask us about maintenance','amc_footnote'=>'Confirm coverage when you book.',
        'action'=>'save_amc_section','csrf'=>hidden_value($form,'csrf'),'amc_section_version'=>hidden_value($form,'amc_section_version'),
    ]);
    [$s,$body,$to]=request($amcUrl,$copyPost);
    $afterAmcCopy=db_document('content');
    $expectedAmc=$beforeAmc;
    foreach(AMC_SECTION_FIELDS as $key=>$label) $expectedAmc['settings'][$key]=$copyPost[$key];
    check($s===303 && $to===$amcUrl && $afterAmcCopy===$expectedAmc,'AMC section copy saves independently of existing plans');
    [$s,$form]=request($amcUrl.'&new=1');
    $newPlan=[
        'action'=>'save_plan','csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'plan_index'=>'',
        'name'=>'Test filter care','price'=>'₹999','period'=>'/ quarter','description'=>'Routine filter maintenance.',
        'features'=>"Priority filter checks\nTwo visits",'featured'=>'1','button'=>'Book filter care','url'=>'/contact#filter-care',
    ];
    [$s,$body]=request($amcUrl,array_replace($newPlan,['url'=>'javascript:example()']));
    check($s!==303 && str_contains($body,'Enter a valid booking link') && db_document('content')===$afterAmcCopy,'AMC booking links are validated');
    [$s,$body,$to]=request($amcUrl,$newPlan);
    $addedPlanIndex=count($beforeAmc['plans']);
    $savedPlan=db_document('content')['plans'][$addedPlanIndex]??[];
    check($s===303 && $to===$amcUrl && ($savedPlan['featured']??false)===true && $savedPlan['features']===['Priority filter checks','Two visits'],'AMC plan and its features publish to MySQL');
    foreach(['/','/services/'] as $path) {
        [$s,$page]=request($path);
        check($s===200 && str_contains($page,'Maintenance for every home') && str_contains($page,'Recommended plan') &&
            str_contains($page,'Confirm coverage when you book.') && str_contains($page,'Ask us about maintenance') &&
            str_contains($page,'Test filter care') && str_contains($page,'₹999') && str_contains($page,'/ quarter') &&
            str_contains($page,'href="/contact#filter-care"') && str_contains($page,'Book filter care'),'AMC section and new plan appear on '.$path);
    }
    [$s,$form]=request($amcUrl);
    $planRow=['csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'plan_index'=>(string)$addedPlanIndex];
    [$s,$body]=request($amcUrl,$planRow+['action'=>'move_plan_up']);
    $movedIndex=$addedPlanIndex-1;
    check($s===303 && db_document('content')['plans'][$movedIndex]['name']==='Test filter care','AMC plans can be reordered');
    [$s,$body]=request($amcUrl,$planRow+['action'=>'delete_plan']);
    check($s!==303 && str_contains($body,'AMC plans changed'),'Stale AMC deletion is rejected');
    [$s,$form]=request($amcUrl.'&edit='.$movedIndex);
    $updatedPlan=array_replace($newPlan,['version'=>hidden_value($form,'version'),'plan_index'=>(string)$movedIndex,'price'=>'₹1,099','featured'=>'0']);
    [$s,$body]=request($amcUrl,$updatedPlan);
    $savedPlan=db_document('content')['plans'][$movedIndex];
    check($s===303 && $savedPlan['price']==='₹1,099' && $savedPlan['featured']===false,'Plan pricing and featured status can be edited');
    [$s,$form]=request($amcUrl.'&edit='.$movedIndex);
    [$s,$body]=request($amcUrl,['action'=>'delete_plan','csrf'=>hidden_value($form,'csrf'),'plan_index'=>(string)$movedIndex,'version'=>hidden_value($form,'version')]);
    check($s===303 && db_document('content')===$afterAmcCopy,'AMC plan deletion preserves the remaining plans and website content');
    $reviewsUrl='/admin.php?section=testimonials';
    $beforeReviews=db_document('content');
    [$s,$form]=request($reviewsUrl);
    check($s===200 && str_contains($form,e($beforeReviews['reviews'][0]['name'])),'Testimonials editor loads existing reviews');
    $testimonialCopy=array_replace(testimonial_editor_values($beforeReviews),[
        'reviews_heading'=>'What our customers say','reviews_accent'=>'In their own words',
        'reviews_badge'=>'Customer feedback','reviews_overall_rating'=>'4.8',
        'page_testimonials_title'=>'Testimonials from local customers',
        'action'=>'save_testimonial_copy','csrf'=>hidden_value($form,'csrf'),'review_copy_version'=>hidden_value($form,'review_copy_version'),
    ]);
    [$s,$body,$to]=request($reviewsUrl,$testimonialCopy);
    $afterReviewCopy=db_document('content');
    $expectedReviewCopy=$beforeReviews;
    foreach(TESTIMONIAL_COPY_FIELDS as $key=>$label) $expectedReviewCopy['settings'][$key]=$testimonialCopy[$key];
    check($s===303 && $to===$reviewsUrl && $afterReviewCopy===$expectedReviewCopy,'Testimonial section text saves independently of reviews');
    [$s,$form]=request($reviewsUrl.'&new=1');
    $newReview=[
        'action'=>'save_review','csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'review_index'=>'',
        'name'=>'आरव & Family','area'=>'Civil Lines','time'=>'August 2026','text'=>"Clear service advice.\nWe would book again.",'stars'=>'4',
    ];
    [$s,$body]=request($reviewsUrl,array_replace($newReview,['stars'=>'6']));
    check($s!==303 && str_contains($body,'Choose a rating') && db_document('content')===$afterReviewCopy,'Invalid review ratings are rejected');
    [$s,$body,$to]=request($reviewsUrl,$newReview);
    $reviewIndex=count($beforeReviews['reviews']);
    $savedReview=db_document('content')['reviews'][$reviewIndex]??[];
    check($s===303 && $to===$reviewsUrl && ($savedReview['stars']??null)===4 && ($savedReview['from_google']??null)===false,'New testimonial and optional rating save in MySQL');
    foreach(['/','/testimonials/','/service-area/?area=civil-lines'] as $path) {
        [$s,$page]=request($path);
        check($s===200 && str_contains($page,'आरव &amp; Family') && str_contains($page,'Clear service advice.') &&
            str_contains($page,'aria-label="4 out of 5 stars"'),'Published review and rating appear on '.$path);
    }
    [$s,$page]=request('/testimonials/');
    $reviewCardPattern='~<article class="review-card [^"]*" data-review-index="'.$reviewIndex.'">(.*?)</article>~s';
    preg_match($reviewCardPattern,$page,$reviewCard);
    check(str_contains($page,'What our customers say') && str_contains($page,'Testimonials from local customers') && str_contains($page,'Customer feedback') &&
        str_contains($page,'<strong>4.8</strong>') && str_contains($reviewCard[1]??'','Clear service advice.') &&
        !str_contains($reviewCard[1],'google-card-mark'),'Saved headings display and direct testimonials omit the Google badge');
    [$s,$form]=request($reviewsUrl);
    $reviewRow=['csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'review_index'=>(string)$reviewIndex];
    [$s,$body]=request($reviewsUrl,$reviewRow+['action'=>'move_review_up']);
    $movedReviewIndex=$reviewIndex-1;
    check($s===303 && db_document('content')['reviews'][$movedReviewIndex]['name']==='आरव & Family','Testimonials can be reordered');
    [$s,$body]=request($reviewsUrl,$reviewRow+['action'=>'delete_review']);
    check($s!==303 && str_contains($body,'testimonials changed'),'Stale testimonial deletion is rejected');
    [$s,$form]=request($reviewsUrl.'&edit='.$movedReviewIndex);
    $editedReview=array_replace($newReview,['version'=>hidden_value($form,'version'),'review_index'=>(string)$movedReviewIndex,'stars'=>'0','from_google'=>'1']);
    [$s,$body]=request($reviewsUrl,$editedReview);
    $savedReview=db_document('content')['reviews'][$movedReviewIndex];
    check($s===303 && $savedReview['stars']===0 && $savedReview['from_google']===true,'Testimonials can be edited with optional stars and Google attribution');
    [$s,$form]=request($reviewsUrl.'&edit='.$movedReviewIndex);
    [$s,$body]=request($reviewsUrl,['action'=>'delete_review','csrf'=>hidden_value($form,'csrf'),'review_index'=>(string)$movedReviewIndex,'version'=>hidden_value($form,'version')]);
    check($s===303 && db_document('content')===$afterReviewCopy,'Review deletion preserves other website content');
    $faqUrl='/admin.php?section=faq';
    $beforeFaq=db_document('content');
    [$s,$form]=request($faqUrl);
    check($s===200 && str_contains($form,e($beforeFaq['faqs'][0]['question'])),'FAQ editor loads existing questions');
    $faqCopy=array_replace(faq_editor_values($beforeFaq),[
        'faq_title'=>'Questions before booking','faq_button_label'=>'Contact our service team','faq_button_url'=>'/contact#booking',
        'action'=>'save_faq_copy','csrf'=>hidden_value($form,'csrf'),'faq_copy_version'=>hidden_value($form,'faq_copy_version'),
    ]);
    [$s,$body]=request($faqUrl,array_replace($faqCopy,['faq_button_url'=>'javascript:example()']));
    check($s!==303 && str_contains($body,'Enter a valid contact link') && db_document('content')===$beforeFaq,'FAQ contact link is validated');
    [$s,$body,$to]=request($faqUrl,$faqCopy);
    $afterFaqCopy=db_document('content');
    $expectedFaqCopy=$beforeFaq;
    foreach(FAQ_COPY_FIELDS as $key=>$label) $expectedFaqCopy['settings'][$key]=$faqCopy[$key];
    check($s===303 && $to===$faqUrl && $afterFaqCopy===$expectedFaqCopy,'FAQ section text and button save independently');
    [$s,$form]=request($faqUrl.'&new=1');
    $newFaq=[
        'action'=>'save_faq','csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'faq_index'=>'',
        'question'=>'Do you test inlet & outlet water?','answer'=>"We check the inlet first.\nWe can also check the outlet.",
    ];
    [$s,$body]=request($faqUrl,array_replace($newFaq,['answer'=>'']));
    check($s!==303 && str_contains($body,'Enter both a question and an answer') && db_document('content')===$afterFaqCopy,'FAQ requires both a question and answer');
    [$s,$body,$to]=request($faqUrl,$newFaq);
    $faqIndex=count($beforeFaq['faqs']);
    check($s===303 && $to===$faqUrl && db_document('content')['faqs'][$faqIndex]['answer']===$newFaq['answer'],'FAQ questions and multiline answers save to MySQL');
    foreach(['/','/testimonials/'] as $path) {
        [$s,$page]=request($path);
        check($s===200 && str_contains($page,e($newFaq['question'])) && str_contains($page,$newFaq['answer']) &&
            str_contains($page,'Questions before booking') && str_contains($page,'href="/contact#booking"') &&
            str_contains($page,'Contact our service team') && str_contains($page,'aria-controls="faq-answer-'.$faqIndex.'"'),'Saved FAQ and section text appear on '.$path);
    }
    [$s,$form]=request($faqUrl);
    $faqRow=['csrf'=>hidden_value($form,'csrf'),'version'=>hidden_value($form,'version'),'faq_index'=>(string)$faqIndex];
    [$s,$body]=request($faqUrl,$faqRow+['action'=>'move_faq_up']);
    $movedFaqIndex=$faqIndex-1;
    check($s===303 && db_document('content')['faqs'][$movedFaqIndex]['question']===$newFaq['question'],'FAQ questions can be reordered');
    [$s,$body]=request($faqUrl,$faqRow+['action'=>'delete_faq']);
    check($s!==303 && str_contains($body,'FAQ list changed'),'Stale FAQ deletion is rejected');
    [$s,$form]=request($faqUrl.'&edit='.$movedFaqIndex);
    $editedFaq=array_replace($newFaq,['version'=>hidden_value($form,'version'),'faq_index'=>(string)$movedFaqIndex,'answer'=>'Ask for a water quality check.']);
    [$s,$body]=request($faqUrl,$editedFaq);
    check($s===303 && db_document('content')['faqs'][$movedFaqIndex]['answer']===$editedFaq['answer'],'FAQ answers can be updated');
    [$s,$form]=request($faqUrl.'&edit='.$movedFaqIndex);
    [$s,$body]=request($faqUrl,['action'=>'delete_faq','csrf'=>hidden_value($form,'csrf'),'faq_index'=>(string)$movedFaqIndex,'version'=>hidden_value($form,'version')]);
    check($s===303 && db_document('content')===$afterFaqCopy,'FAQ deletion preserves other website content');
    $inboxUrl='/admin.php?section=inquiries';
    $enquiryCounts=db()->prepare('SELECT COUNT(*) FROM contact_submissions WHERE request_key=?');
    foreach(['home'=>['/','/#booking-form'],'contact'=>['/contact/','/contact#booking-form']] as $source=>[$publicPath,$returnPath]) {
        [$s,$form]=request($publicPath);
        $requestKey=hidden_value($form,'request_key');
        $contactRequestKeys[]=$requestKey;
        $enquiry=[
            'csrf'=>hidden_value($form,'csrf'),'request_key'=>$requestKey,'source'=>$source,
            'name'=>'Integration customer '.$source,'phone'=>'+91 98765 43210','service'=>'RO repair & service',
            'message'=>"Please check the inlet.\nMessage for <admin> only.",
        ];
        check($s===200 && $requestKey!=='' && $enquiry['csrf']!=='' && str_contains($form,'action="/contact-submit.php"'),'Native contact form is available on '.$publicPath);
        foreach(['phone'=>'no phone','csrf'=>'invalid','website'=>'filled'] as $key=>$value) {
            [$s,$body,$to]=request('/contact-submit.php',array_replace($enquiry,[$key=>$value]));
            $enquiryCounts->execute([$requestKey]);
            check($s===303 && $to===$returnPath && (int)$enquiryCounts->fetchColumn()===0,'Invalid '.$key.' does not save a contact enquiry');
        }
        [$s,$confirmation,$to]=request('/contact-submit.php',$enquiry);
        check($s===303 && $to===$returnPath && !str_contains($to,$enquiry['phone']),'Successful contact submission redirects without personal details in the URL');
        [$s,$confirmation]=request($publicPath);
        check($s===200 && str_contains($confirmation,'Your enquiry was sent.') && str_contains($confirmation,'Continue on WhatsApp'),'Contact submission confirms success and offers WhatsApp follow-up');
        request('/contact-submit.php',$enquiry);
        $enquiryCounts->execute([$requestKey]);
        check((int)$enquiryCounts->fetchColumn()===1,'Retrying the same form does not duplicate the enquiry');
        $changed=array_replace($enquiry,['message'=>'New details for a second enquiry.']);
        request('/contact-submit.php',$changed);
        [$s,$retryForm]=request($publicPath);
        $freshKey=hidden_value($retryForm,'request_key');
        check($s===200 && str_contains($retryForm,'This form already sent an enquiry.') &&
            str_contains($retryForm,$changed['message']) && $freshKey!=='' && $freshKey!==$requestKey,
            'Editing a previously submitted form keeps the new details and issues a fresh request key');
        if($source==='contact') {
            $contactRequestKeys[]=$freshKey;
            request('/contact-submit.php',array_replace($changed,['request_key'=>$freshKey,'csrf'=>hidden_value($retryForm,'csrf')]));
            $enquiryCounts->execute([$freshKey]);
            check((int)$enquiryCounts->fetchColumn()===1,'A second enquiry can be sent after reviewing the changed details');
        }
    }
    [$s,$inbox]=request($inboxUrl);
    $contactPosition=strpos($inbox,'Integration customer contact');
    $homePosition=strpos($inbox,'Integration customer home');
    check($s===200 && $contactPosition!==false && $homePosition>$contactPosition && str_contains($inbox,'href="tel:+919876543210"') &&
        str_contains($inbox,'RO repair &amp; service') && str_contains($inbox,'Message for &lt;admin&gt; only.') &&
        str_contains($inbox,'Submitted from') && str_contains($inbox,'<time datetime='),'Admin inbox shows both enquiries, newest first, with complete escaped details');
    [$s,$html]=request('/admin.php'); request('/admin.php',['action'=>'logout','csrf'=>hidden_value($html,'csrf')]);
    [$s,$html]=request('/login'); $token=hidden_value($html,'csrf');
    [$s,$body]=request('/login',['action'=>'login','csrf'=>$token,'email'=>'wrong@example.test','password'=>'ProductTest-493782']); check($s===401,'Incorrect email rejected');
    [$s,$body]=request('/login',['action'=>'login','csrf'=>$token,'email'=>'admin@example.test','password'=>'ProductTest-493782']); check($s===303,'Email and password login');
} finally {
    if($backup===null) db()->exec("DELETE FROM site_documents WHERE document_key='content'"); else db_save_document('content',$backup);
    if($adminBackup===false) db()->exec('DELETE FROM site_admins'); else db()->prepare('UPDATE site_admins SET email=?,password_hash=? WHERE id=1')->execute([$adminBackup['email'],$adminBackup['password_hash']]);
    db()->exec('DELETE FROM admin_login_attempts');
    foreach(array_unique($files) as $file) if(preg_match('/^image-[a-f0-9]+\.(jpg|png|webp)$/',$file)) @unlink(dirname(__DIR__).'/app/uploads/'.$file);
    foreach($importFixtures as $fixture) @unlink($fixture);
    if($contactRequestKeys) {
        $removeContactTest=db()->prepare('DELETE FROM contact_submissions WHERE request_key=?');
        foreach($contactRequestKeys as $requestKey) $removeContactTest->execute([$requestKey]);
    }
    @unlink($cookie);
}
