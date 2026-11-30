<?php
declare(strict_types=1);

const AREA_COPY_FIELDS = [
    'areas_eyebrow'=>'Badge text',
    'areas_title'=>'Main heading',
    'areas_accent'=>'Highlighted heading',
    'areas_intro'=>'Introduction',
];

function area_editor_values(array $content): array {
    return array_intersect_key($content['settings'],AREA_COPY_FIELDS)+['areas'=>$content['areas']];
}

function save_area_settings(array $post): void {
    $settings=[];
    foreach(AREA_COPY_FIELDS as $key=>$label) {
        $settings[$key]=product_form_value($post,$key);
        $limit=$key==='areas_intro'?1000:150;
        if(strlen($settings[$key])>$limit) throw new RuntimeException($label.' is too long.');
    }
    if($settings['areas_title']==='') throw new RuntimeException('Enter a main heading for the service areas section.');

    $areas=split_list(product_form_value($post,'areas'));
    if(count($areas)>100) throw new RuntimeException('Enter up to 100 service areas.');

    $namesBySlug=[];
    foreach($areas as $name) {
        if(!preg_match('/^.{1,80}$/uD',$name) || !preg_match('/[\p{L}\p{N}]/u',$name)) {
            throw new RuntimeException('Use area names of up to 80 characters with at least one letter or number.');
        }
        $slug=area_slug($name);
        if(isset($namesBySlug[$slug])) {
            throw new RuntimeException('“'.$namesBySlug[$slug].'” and “'.$name.'” use the same page link. Keep one name or make them distinct.');
        }
        $namesBySlug[$slug]=$name;
    }

    $version=product_form_value($post,'area_version');
    update_site_content(static function(array $latest) use($settings,$areas,$version): array {
        if(!hash_equals(catalog_version(area_editor_values($latest)),$version)) {
            throw new RuntimeException('The service areas changed in another window. Reload before saving.');
        }
        $latest['settings']=array_replace($latest['settings'],$settings);
        $latest['areas']=$areas;
        return $latest;
    });
}
