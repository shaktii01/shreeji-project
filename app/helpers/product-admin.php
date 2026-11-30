<?php
declare(strict_types=1);

function catalog_version(array $products): string {
    return hash('sha256',json_encode($products,JSON_THROW_ON_ERROR));
}

function product_form_value(array $source,string $key): string {
    if(!is_scalar($source[$key]??'')) throw new RuntimeException('Please check the '.str_replace('_',' ',$key).' field.');
    return trim((string)($source[$key]??''));
}

function admin_text_fields(array $post,array $labels,int $limit): array {
    $values=[];
    foreach($labels as $key=>$label) {
        $values[$key]=product_form_value($post,$key);
        if(strlen($values[$key])>$limit) throw new RuntimeException($label.' is too long.');
    }
    return $values;
}

function edit_ordered_entries(array $items,?int $index,string $operation,array $entry=[]): array {
    if($index===null && $operation==='save') {
        $items[]=$entry;
        return $items;
    }
    if($index===null || !isset($items[$index])) throw new RuntimeException('This entry no longer exists.');
    if($operation==='save') {
        $items[$index]=array_replace($items[$index],$entry);
    } elseif($operation==='delete') {
        array_splice($items,$index,1);
    } else {
        $other=$index+($operation==='up'?-1:1);
        if(!isset($items[$other])) throw new RuntimeException('This entry cannot move further in that direction.');
        [$items[$index],$items[$other]]=[$items[$other],$items[$index]];
    }
    return $items;
}

function product_from_form(array $source): array {
    $product=[];
    foreach(['name','slug','type','capacity','price','tag','warranty','ideal_for','summary','description'] as $key) {
        $product[$key]=product_form_value($source,$key);
        if(strlen($product[$key])>($key==='description'?20000:2000)) throw new RuntimeException('The '.str_replace('_',' ',$key).' field is too long.');
    }
    if($product['name']==='') throw new RuntimeException('Enter a product name.');
    if($product['type']==='') throw new RuntimeException('Enter a product category.');
    if($product['slug']==='') $product['slug']=product_slug($product);
    if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/',$product['slug'])) throw new RuntimeException('Use lowercase letters, numbers and hyphens for the product URL.');
    if($product['price']==='') $product['price']='Request price';
    $product['features']=split_list(product_form_value($source,'features'));
    $product['specs']=parse_specs(product_form_value($source,'specs'));
    if(count($product['features'])>50 || count($product['specs'])>50) throw new RuntimeException('Use up to 50 features and specifications.');
    return $product;
}

/** Validate every selected image before moving anything into the media folder. */
function product_upload_candidates(array $files): array {
    $result=[];
    foreach($files as $file) {
        $error=(int)($file['error']??UPLOAD_ERR_NO_FILE);
        if($error===UPLOAD_ERR_NO_FILE) continue;
        if($error!==UPLOAD_ERR_OK) throw new RuntimeException('An image could not be uploaded. Check the file size and try again.');
        $tmp=(string)($file['tmp_name']??'');
        if(!is_uploaded_file($tmp) || (int)($file['size']??0)>UPLOAD_MAX_BYTES) throw new RuntimeException('Each image must be smaller than '.round(UPLOAD_MAX_BYTES/1000000,1).' MB.');
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $extension=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
        $size=@getimagesize($tmp);
        if(!$extension || !$size || $size[0]*$size[1]>UPLOAD_MAX_PIXELS) throw new RuntimeException('Use JPG, PNG or WebP images up to '.round(UPLOAD_MAX_PIXELS/1000000,1).' megapixels.');
        $result[]=['tmp'=>$tmp,'extension'=>$extension];
    }
    if(count($result)>12) throw new RuntimeException('Upload up to 12 images at a time.');
    return $result;
}

function product_upload_file_list(array $file): array {
    if(!is_array($file['name']??null)) return [$file];
    $list=[];
    foreach($file['name'] as $i=>$name) $list[]=['name'=>$name,'tmp_name'=>$file['tmp_name'][$i]??'','size'=>$file['size'][$i]??0,'error'=>$file['error'][$i]??UPLOAD_ERR_NO_FILE];
    return $list;
}

function product_store_uploads(array $candidates,array &$created): array {
    $directory=dirname(__DIR__).'/uploads';
    if(!is_dir($directory) && !mkdir($directory,0755,true)) throw new RuntimeException('The image folder could not be created.');
    $images=[];
    foreach($candidates as $candidate) {
        $name='image-'.bin2hex(random_bytes(12)).'.'.$candidate['extension'];
        $path=$directory.'/'.$name;
        if(!move_uploaded_file($candidate['tmp'],$path)) throw new RuntimeException('The image could not be saved. Please try again.');
        $created[]=$path;
        $images[]='uploads/'.$name;
    }
    return $images;
}

/** Save only the catalog, preserving all other website data. */
function product_catalog_mutate(string $version,callable $change): void {
    update_site_content(static function(array $latest) use($version,$change): array {
        if(!hash_equals(catalog_version($latest['products']),$version)) throw new RuntimeException('The catalog changed in another window. Reload this page before saving.');
        $latest['products']=$change($latest['products']);
        return $latest;
    });
}
