<?php
declare(strict_types=1);

const AMC_SECTION_FIELDS = [
    'amc_eyebrow'=>'Small heading',
    'amc_title'=>'Main heading',
    'amc_accent'=>'Highlighted heading',
    'amc_intro'=>'Introduction',
    'amc_badge'=>'Featured badge text',
    'amc_button'=>'Default booking button text',
    'amc_footnote'=>'Footnote',
];

function amc_editor_values(array $content): array {
    $legacyCopy=$content['copy']['home'];
    $fallbacks=[
        'amc_badge'=>$legacyCopy['text_9b1995f9db36'],
        'amc_button'=>$legacyCopy['text_e7d61fde91f4'],
        'amc_footnote'=>$legacyCopy['text_6b18ec0ada8c'],
    ];
    $values=[];
    foreach(AMC_SECTION_FIELDS as $key=>$label) $values[$key]=$content['settings'][$key]??$fallbacks[$key]??'';
    return $values;
}

function amc_text_fields(array $post,array $labels): array {
    $result=[];
    foreach($labels as $key=>$label) {
        $value=product_form_value($post,$key);
        $limit=in_array($key,['description','features','amc_intro','amc_footnote','url'],true)?3000:250;
        if(strlen($value)>$limit) throw new RuntimeException($label.' is too long.');
        $result[$key]=$value;
    }
    return $result;
}

function save_amc_action(string $action,array $post): string {
    if($action==='save_amc_section') {
        $copy=amc_text_fields($post,AMC_SECTION_FIELDS);
        if($copy['amc_title']==='') throw new RuntimeException('Enter a main heading for the AMC section.');
        $version=product_form_value($post,'amc_section_version');
        update_site_content(static function(array $latest) use($version,$copy): array {
            if(!hash_equals(catalog_version(amc_editor_values($latest)),$version)) {
                throw new RuntimeException('The AMC section text changed in another window. Reload before saving.');
            }
            $latest['settings']=array_replace($latest['settings'],$copy);
            return $latest;
        });
        return 'AMC section updated.';
    }

    $version=product_form_value($post,'version');
    $rawIndex=product_form_value($post,'plan_index');
    if($rawIndex!=='' && !ctype_digit($rawIndex)) throw new RuntimeException('This plan could not be found.');
    $index=$rawIndex===''?null:(int)$rawIndex;
    $plan=[];
    if($action==='save_plan') {
        $plan=amc_text_fields($post,[
            'name'=>'Plan name','description'=>'Description','price'=>'Price','period'=>'Billing period',
            'features'=>'Features','button'=>'Button label','url'=>'Button link',
        ]);
        if($plan['name']==='') throw new RuntimeException('Enter a plan name.');
        if(!safe_url($plan['url'])) throw new RuntimeException('Enter a valid booking link or leave it blank.');
        $plan['features']=split_list($plan['features']);
        $plan['featured']=($post['featured']??'')==='1';
    }

    update_site_content(static function(array $latest) use($action,$version,$index,$plan): array {
        $plans=$latest['plans'];
        if(!hash_equals(catalog_version($plans),$version)) {
            throw new RuntimeException('The AMC plans changed in another window. Reload before saving.');
        }
        $operation=match($action) {
            'save_plan'=>'save',
            'delete_plan'=>'delete',
            'move_plan_up'=>'up',
            'move_plan_down'=>'down',
        };
        $latest['plans']=edit_ordered_entries($plans,$index,$operation,$plan);
        return $latest;
    });

    return match($action) {
        'save_plan'=>$index===null?'AMC plan published.':'AMC plan updated.',
        'delete_plan'=>'AMC plan deleted.',
        default=>'AMC plan order updated.',
    };
}
