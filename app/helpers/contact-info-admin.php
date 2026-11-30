<?php
declare(strict_types=1);

const CONTACT_INFO_FIELDS = [
    'address'=>'Business address',
    'phone'=>'Phone number',
    'whatsapp'=>'WhatsApp number',
    'map_url'=>'Google Maps link',
    'facebook_url'=>'Facebook page link',
    'instagram_url'=>'Instagram profile link',
];

function contact_info_values(array $settings): array {
    $values=[];
    foreach(CONTACT_INFO_FIELDS as $key=>$label) $values[$key]=$settings[$key]??'';
    return $values;
}

function save_contact_info(array $post): void {
    $values=admin_text_fields($post,CONTACT_INFO_FIELDS,2000);
    if($values['address']==='') throw new RuntimeException('Enter the business address.');
    if(!preg_match('/\A.{1,600}\z/us',$values['address'])) throw new RuntimeException('Keep the business address to 600 characters or fewer.');

    foreach(['phone','whatsapp'] as $key) {
        $digits=preg_replace('/\D/','',$values[$key]);
        if(!str_starts_with($values[$key],'+') && preg_match('/\A[6-9][0-9]{9}\z/',$digits)) {
            $digits='91'.$digits;
        }
        if(!preg_match('/\A\+?[0-9 ()-]{1,31}\z/',$values[$key]) || !preg_match('/\A[1-9][0-9]{7,14}\z/',$digits)) {
            throw new RuntimeException('Enter a valid '.CONTACT_INFO_FIELDS[$key].' with its country code.');
        }
        $values[$key]=$key==='whatsapp'?$digits:'+' . $digits;
    }
    foreach(['map_url','facebook_url','instagram_url'] as $key) {
        if($values[$key]!=='' && !valid_contact_web_url($values[$key])) {
            throw new RuntimeException('Enter a full HTTP or HTTPS URL for '.CONTACT_INFO_FIELDS[$key].'.');
        }
    }

    $version=product_form_value($post,'contact_info_version');
    update_site_content(static function(array $latest) use($values,$version): array {
        if(!hash_equals(catalog_version(contact_info_values($latest['settings'])),$version)) {
            throw new RuntimeException('The contact info changed in another window. Reload before saving.');
        }
        $latest['settings']=array_replace($latest['settings'],$values);
        return $latest;
    });
}
