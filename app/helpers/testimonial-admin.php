<?php
declare(strict_types=1);

const TESTIMONIAL_COPY_FIELDS = [
    'reviews_heading'=>'Main heading',
    'reviews_accent'=>'Highlighted heading',
    'reviews_intro'=>'Introduction',
    'reviews_badge'=>'Review badge text',
    'reviews_overall_rating'=>'Overall rating',
    'page_testimonials_eyebrow'=>'Small heading',
    'page_testimonials_title'=>'Main heading',
    'page_testimonials_accent'=>'Highlighted heading',
    'page_testimonials_intro'=>'Introduction',
];

function testimonial_editor_values(array $content): array {
    $settings=$content['settings'];
    $legacy=$content['copy']['reviews-section']??[];
    $defaults=[
        'reviews_heading'=>$legacy['text_0c77fe09ab33']??'Client',
        'reviews_accent'=>$legacy['text_6d09cf574882']??'Stories',
        'reviews_badge'=>$legacy['text_1533e2c39ae5']??'Verified Google Reviews',
        'reviews_overall_rating'=>trim(explode('/',(string)($settings['rating']??'4.9'),2)[0]),
    ];
    $fields=[];
    foreach(TESTIMONIAL_COPY_FIELDS as $key=>$label) $fields[$key]=$settings[$key]??$defaults[$key]??'';
    return $fields;
}

function save_testimonial_action(string $action,array $post): string {
    if($action==='save_testimonial_copy') {
        $copy=admin_text_fields($post,TESTIMONIAL_COPY_FIELDS,1500);
        if($copy['reviews_heading']==='' || $copy['page_testimonials_title']==='') {
            throw new RuntimeException('Enter a main heading for the review section and the Testimonials page.');
        }
        $overall=$copy['reviews_overall_rating'];
        if($overall!=='' && (!preg_match('/^[0-5](?:\.[0-9]{1,2})?$/D',$overall) || (float)$overall>5)) {
            throw new RuntimeException('Enter an overall rating between 0 and 5, or leave it blank.');
        }
        $version=product_form_value($post,'review_copy_version');
        update_site_content(static function(array $latest) use($copy,$version): array {
            if(!hash_equals(catalog_version(testimonial_editor_values($latest)),$version)) {
                throw new RuntimeException('The testimonial section text changed in another window. Reload before saving.');
            }
            $latest['settings']=array_replace($latest['settings'],$copy);
            return $latest;
        });
        return 'Testimonial section updated.';
    }

    $version=product_form_value($post,'version');
    $rawIndex=product_form_value($post,'review_index');
    if($rawIndex!=='' && !ctype_digit($rawIndex)) throw new RuntimeException('This testimonial could not be found.');
    $index=$rawIndex===''?null:(int)$rawIndex;
    $review=[];
    if($action==='save_review') {
        $review=admin_text_fields($post,['name'=>'Customer name','area'=>'Location','time'=>'Date label'],250);
        $review['text']=product_form_value($post,'text');
        if($review['name']==='' || $review['text']==='') throw new RuntimeException('Enter the customer’s name and testimonial.');
        if(strlen($review['text'])>5000) throw new RuntimeException('The testimonial is too long.');
        $stars=product_form_value($post,'stars');
        if(!in_array($stars,['0','1','2','3','4','5'],true)) throw new RuntimeException('Choose a rating from one to five stars, or select No rating.');
        $review['stars']=(int)$stars;
        $review['from_google']=($post['from_google']??'')==='1';
    }

    update_site_content(static function(array $latest) use($action,$version,$index,$review): array {
        $reviews=$latest['reviews'];
        if(!hash_equals(catalog_version($reviews),$version)) {
            throw new RuntimeException('The testimonials changed in another window. Reload before saving.');
        }
        $operation=match($action) {
            'save_review'=>'save',
            'delete_review'=>'delete',
            'move_review_up'=>'up',
            'move_review_down'=>'down',
        };
        $latest['reviews']=edit_ordered_entries($reviews,$index,$operation,$review);
        return $latest;
    });

    return match($action) {
        'save_review'=>$index===null?'Testimonial published.':'Testimonial updated.',
        'delete_review'=>'Testimonial deleted.',
        default=>'Testimonial order updated.',
    };
}
