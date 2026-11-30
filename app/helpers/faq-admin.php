<?php
declare(strict_types=1);

const FAQ_COPY_FIELDS = [
    'faq_eyebrow'=>'Small heading',
    'faq_title'=>'Main heading',
    'faq_intro'=>'Introduction',
    'faq_button_label'=>'Contact button text',
    'faq_button_url'=>'Contact button link',
];

function faq_editor_values(array $content): array {
    $fields=[];
    foreach(FAQ_COPY_FIELDS as $key=>$label) {
        $fields[$key]=$content['settings'][$key]??'';
    }
    $fields['faq_button_label']=$content['settings']['faq_button_label']??$content['copy']['home']['text_c56692de237b']??'Ask us on WhatsApp';
    return $fields;
}

function save_faq_action(string $action,array $post): string {
    if($action==='save_faq_copy') {
        $copy=admin_text_fields($post,FAQ_COPY_FIELDS,2000);
        if($copy['faq_title']==='') throw new RuntimeException('Enter a main heading for the FAQ section.');
        if(!safe_url($copy['faq_button_url'])) throw new RuntimeException('Enter a valid contact link or leave it blank to use WhatsApp.');
        $version=product_form_value($post,'faq_copy_version');
        update_site_content(static function(array $latest) use($version,$copy): array {
            if(!hash_equals(catalog_version(faq_editor_values($latest)),$version)) {
                throw new RuntimeException('The FAQ section text changed in another window. Reload before saving.');
            }
            $latest['settings']=array_replace($latest['settings'],$copy);
            return $latest;
        });
        return 'FAQ section updated.';
    }

    $version=product_form_value($post,'version');
    $rawIndex=product_form_value($post,'faq_index');
    if($rawIndex!=='' && !ctype_digit($rawIndex)) throw new RuntimeException('This question could not be found.');
    $index=$rawIndex===''?null:(int)$rawIndex;
    $item=[];
    if($action==='save_faq') {
        $item=admin_text_fields($post,['question'=>'Question','answer'=>'Answer'],4000);
        if(strlen($item['question'])>500) throw new RuntimeException('The question is too long.');
        if($item['question']==='' || $item['answer']==='') throw new RuntimeException('Enter both a question and an answer.');
    }

    $operation=match($action) {
        'save_faq'=>'save',
        'delete_faq'=>'delete',
        'move_faq_up'=>'up',
        'move_faq_down'=>'down',
    };
    update_site_content(static function(array $latest) use($version,$index,$operation,$item): array {
        if(!hash_equals(catalog_version($latest['faqs']),$version)) {
            throw new RuntimeException('The FAQ list changed in another window. Reload before saving.');
        }
        $latest['faqs']=edit_ordered_entries($latest['faqs'],$index,$operation,$item);
        return $latest;
    });

    return match($operation) {
        'save'=>$index===null?'Question published.':'Question updated.',
        'delete'=>'Question deleted.',
        default=>'FAQ order updated.',
    };
}
