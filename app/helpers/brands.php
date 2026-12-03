<?php
declare(strict_types=1);

function brand_logo(array $settings,string $brand): string {
    $logos=$settings['brand_logos']??[];
    if(isset($logos[$brand])) return $logos[$brand];

    $slug=strtolower(trim(preg_replace('/[^a-z0-9]+/i','-',$brand),'-'));
    $image='brand-'.$slug.'.webp';
    return is_file(dirname(__DIR__,2).'/assets/images/'.$image)?$image:'';
}
