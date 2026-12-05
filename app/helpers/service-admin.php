<?php
declare(strict_types=1);

const SERVICE_HEADING_FIELDS = [
    'services_eyebrow'=>'Small heading',
    'services_title'=>'Main heading',
    'services_accent'=>'Highlighted heading',
    'service_intro'=>'Introduction',
    'page_services_eyebrow'=>'Small heading',
    'page_services_title'=>'Main heading',
    'page_services_accent'=>'Highlighted heading',
    'page_services_intro'=>'Introduction',
];

function service_headings(array $settings): array {
    return array_intersect_key($settings,SERVICE_HEADING_FIELDS);
}

function service_from_form(array $post): array {
    $service=admin_text_fields($post,[
        'title'=>'Service name','price'=>'Price label','description'=>'Description',
        'button'=>'Button label','url'=>'Button link','points'=>'Highlights',
    ],5000);
    if($service['title']==='') throw new RuntimeException('Enter a service name.');
    if(!safe_url($service['url'])) throw new RuntimeException('Enter a website link, section anchor, telephone or email link.');
    $service['points']=split_list($service['points']);
    if(count($service['points'])>20) throw new RuntimeException('Use up to 20 service highlights.');
    return $service;
}

function save_service_action(string $action,array $post,array $files,array &$created): string {
    if($action==='save_service_headings') {
        $version=product_form_value($post,'heading_version');
        $headings=admin_text_fields($post,SERVICE_HEADING_FIELDS,2000);
        foreach(['services_title','page_services_title'] as $key) {
            if($headings[$key]==='') throw new RuntimeException('Enter a main heading for both sections.');
        }
        update_site_content(static function(array $latest) use($headings,$version): array {
            if(!hash_equals(catalog_version(service_headings($latest['settings'])),$version)) {
                throw new RuntimeException('The headings changed in another window. Reload this page before saving.');
            }
            $latest['settings']=array_replace($latest['settings'],$headings);
            return $latest;
        });
        return 'Service headings updated.';
    }

    $version=product_form_value($post,'version');
    $rawIndex=product_form_value($post,'service_index');
    if($rawIndex!=='' && !ctype_digit($rawIndex)) throw new RuntimeException('This service could not be found.');
    $index=$rawIndex===''?null:(int)$rawIndex;
    $service=$action==='save_service'?service_from_form($post):[];
    $images=$action==='save_service'?product_upload_candidates(product_upload_file_list($files['main_image']??[])):[];
    if(count($images)>1) throw new RuntimeException('Choose one service image.');

    $removeImage=($post['remove_image']??'')==='1';
    update_site_content(static function(array $latest) use($action,$version,$index,$service,$images,$removeImage,&$created): array {
        $services=$latest['services'];
        if(!hash_equals(catalog_version($services),$version)) {
            throw new RuntimeException('The services list changed in another window. Reload this page before saving.');
        }
        if(($index!==null && !isset($services[$index])) || ($index===null && $action!=='save_service')) {
            throw new RuntimeException('This service no longer exists.');
        }
        if($action==='delete_service') {
            array_splice($services,$index,1);
        } elseif($action==='save_service') {
            $previous=$index===null?[]:$services[$index];
            $uploaded=$images?product_store_uploads($images,$created):[];
            $updated=array_replace($previous,$service,['image'=>$uploaded[0]??($removeImage?'':($previous['image']??''))]);
            if($index===null) $services[]=$updated;
            else $services[$index]=$updated;
        } else {
            $other=$index+($action==='move_service_up'?-1:1);
            if(!isset($services[$other])) throw new RuntimeException('This service is already at the end of the list.');
            [$services[$index],$services[$other]]=[$services[$other],$services[$index]];
        }
        $latest['services']=$services;
        return $latest;
    });

    return match($action) {
        'delete_service'=>'Service deleted.',
        'save_service'=>$index===null?'Service published.':'Service updated.',
        default=>'Service order updated.',
    };
}
