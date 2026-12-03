<?php
declare(strict_types=1);
require_once __DIR__.'/brands.php';

const BRAND_COPY_FIELDS = [
    'brand_feature_eyebrow'=>'Small heading',
    'brand_feature_title'=>'Main heading',
    'brand_feature_accent'=>'Highlighted heading',
    'brand_feature_intro'=>'Introduction',
    'brand_feature_card_label'=>'Brand card subtitle',
    'brand_feature_more'=>'Heading for additional brands',
    'brand_feature_disclaimer'=>'Disclaimer',
];

function brand_editor_values(array $content): array {
    $settings=$content['settings'];
    $values=[];
    foreach(BRAND_COPY_FIELDS as $key=>$label) {
        $fallback=$key==='brand_feature_card_label'?($content['copy']['home']['text_607320106242']??'Water Purifiers'):'';
        $values[$key]=$settings[$key]??$fallback;
    }
    $values['brands']=$settings['brands'];
    $values['brand_logos']=$settings['brand_logos']??[];
    return $values;
}

function save_brand_settings(array $post): void {
    $values=[];
    foreach(BRAND_COPY_FIELDS as $key=>$label) {
        if(!array_key_exists($key,$post)) continue;
        $values[$key]=product_form_value($post,$key);
        $limit=in_array($key,['brand_feature_intro','brand_feature_disclaimer'],true)?3000:250;
        if(strlen($values[$key])>$limit) throw new RuntimeException($label.' is too long.');
    }
    if(($values['brand_feature_title']??null)==='') throw new RuntimeException('Enter a main heading for the brands section.');

    $brands=split_list(product_form_value($post,'brands'));
    if(count($brands)>100) throw new RuntimeException('Enter up to 100 brands.');
    foreach($brands as $name) {
        if(!preg_match('/^.{1,80}$/usD',$name)) throw new RuntimeException('Keep each brand name to 80 characters or fewer.');
    }
    $values['brands']=array_values(array_unique($brands));
    $version=product_form_value($post,'brand_version');

    update_site_content(static function(array $latest) use($values,$version): array {
        if(!hash_equals(catalog_version(brand_editor_values($latest)),$version)) {
            throw new RuntimeException('The brands section changed in another window. Reload the page before saving.');
        }
        $latest['settings']=array_replace($latest['settings'],$values);
        return $latest;
    });
}

function save_brand_logo(string $action,array $post,array $files,array &$created): void {
    $brand=product_form_value($post,'brand');
    $version=product_form_value($post,'brand_version');
    $candidates=product_upload_candidates(product_upload_file_list($files['brand_logo']??[]));
    if($action==='save_brand_logo' && count($candidates)!==1) {
        throw new RuntimeException('Choose one logo image to upload.');
    }

    update_site_content(static function(array $latest) use($action,$brand,$version,$candidates,&$created): array {
        $current=brand_editor_values($latest);
        if(!hash_equals(catalog_version($current),$version) || !in_array($brand,$current['brands'],true)) {
            throw new RuntimeException('The brands section changed in another window. Reload the page before saving.');
        }
        $logos=$current['brand_logos'];
        $logos[$brand]=$action==='save_brand_logo'?product_store_uploads($candidates,$created)[0]:'';
        $latest['settings']['brand_logos']=$logos;
        return $latest;
    });
}
