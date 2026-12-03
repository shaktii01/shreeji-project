<?php
declare(strict_types=1);

/** Read legacy hero content until the new focused editor is saved for the first time. */
function hero_content(array $content): array {
    $s=$content['settings']; $copy=$content['copy']['home']??[];
    $visible=true; foreach($content['layout']['home']??[] as $row) if($row['key']==='home') $visible=(bool)$row['visible'];
    $defaults=[
        'enabled'=>$visible,'badge'=>$s['hero_badge'],'kicker'=>$s['hero_kicker'],'title'=>$s['hero_title'],'accent'=>$s['hero_accent'],'description'=>$s['hero_description'],
        'trust'=>$s['hero_trust']??[],'primary_label'=>$s['hero_cta'],'primary_url'=>$copy['url_856a1258200b']??'#free-demo','secondary_label'=>$copy['text_a4ab7c2fff2e']??'Our services','secondary_url'=>$copy['url_72a4597c9923']??'#services',
        'show_badge'=>true,'show_primary'=>true,'show_secondary'=>true,'show_proof'=>true,'show_stats'=>true,'show_indicators'=>true,
        'proof_label'=>$copy['text_aef4c366018f']??'Trusted by Jhansi families','rating'=>$s['rating'],'stars'=>5,'avatars'=>[$copy['text_8de0b3c47f11']??'S',$copy['text_6da43b944e49']??'J',$copy['text_a9f51566bd67']??'E'],
        'images'=>$s['hero_images'],'autoplay'=>true,'interval'=>4,'background_color'=>'#102238','overlay_color'=>'#061421','overlay_opacity'=>60,'position'=>'center center','mobile_position'=>'center center',
        'text_color'=>'#ffffff','accent_color'=>'#cfa74a','button_color'=>'#c89c32','button_text'=>'#102238','secondary_color'=>'#ffffff','alignment'=>'center','mobile_alignment'=>'center',
        'font'=>'Cinzel','text_case'=>'uppercase','title_size'=>54,'mobile_title_size'=>29,'height'=>720,'mobile_height'=>760,'copy_width'=>720,
        'stats'=>[
            ['value'=>$copy['text_22cbc6c1934d']??'15+','label'=>$copy['text_dfa80a281c6c']??'Years of Experience','icon'=>'award'],
            ['value'=>$copy['text_7ce4bf58a514']??'10K+','label'=>$copy['text_c0d5cf1740ac']??'Happy Customers','icon'=>'users'],
            ['value'=>$copy['text_b7442fa74ead']??'50+','label'=>$copy['text_817342e59acd']??'RO Models Available','icon'=>'layers'],
            ['value'=>$copy['text_1ba1707542cc']??'₹199','label'=>$copy['text_d52d46b321d6']??'Service Charge','icon'=>'service'],
        ],
    ];
    return array_replace($defaults,is_array($content['hero']??null)?$content['hero']:[]);
}

function hero_version(array $hero): string { return hash('sha256',json_encode($hero,JSON_THROW_ON_ERROR)); }

/** Preserve safely displayable form values when validation reports an error. */
function hero_form_draft(array $previous,array $post): array {
    $draft=$previous;
    foreach($previous as $key=>$sample) {
        if(is_bool($sample)) $draft[$key]=!empty($post[$key]);
        elseif(is_int($sample) && is_scalar($post[$key]??null)) $draft[$key]=(int)$post[$key];
        elseif(is_string($sample) && is_scalar($post[$key]??null)) $draft[$key]=(string)$post[$key];
    }
    foreach(['trust','avatars'] as $key) if(is_string($post[$key]??null)) $draft[$key]=split_list($post[$key]);
    if(is_array($post['stats']??null)) {
        $draft['stats']=[];
        foreach(array_slice($post['stats'],0,8) as $row) if(is_array($row)) {
            $stat=[]; foreach(['value','label','icon'] as $key) $stat[$key]=is_scalar($row[$key]??null)?(string)$row[$key]:'';
            $draft['stats'][]=$stat;
        }
    }
    return $draft;
}

function hero_from_form(array $post): array {
    $hero=[];
    foreach(['badge','kicker','title','accent','description','primary_label','primary_url','secondary_label','secondary_url','proof_label','rating'] as $key) {
        $hero[$key]=product_form_value($post,$key);
        if(strlen($hero[$key])>($key==='description'?3000:500)) throw new RuntimeException('The '.str_replace('_',' ',$key).' field is too long.');
    }
    if($hero['title']==='') throw new RuntimeException('Enter a hero heading.');
    foreach(['primary','secondary'] as $button) if(!safe_url($hero[$button.'_url'])) throw new RuntimeException('Use a site link, HTTPS, HTTP, tel or mailto URL for the '.$button.' button.');
    foreach(['enabled','show_badge','show_primary','show_secondary','show_proof','show_stats','show_indicators','autoplay'] as $key) $hero[$key]=!empty($post[$key]);
    foreach(['primary','secondary'] as $button) if($hero['show_'.$button] && ($hero[$button.'_label']==='' || $hero[$button.'_url']==='')) throw new RuntimeException('Enter a label and a link for each enabled button.');
    foreach(['trust'=>10,'avatars'=>5] as $key=>$limit) {
        $hero[$key]=split_list(product_form_value($post,$key));
        if(count($hero[$key])>$limit) throw new RuntimeException('Use up to '.$limit.' '.$key.' entries.');
        foreach($hero[$key] as $text) if(strlen($text)>200) throw new RuntimeException('Keep each '.$key.' entry under 200 characters.');
    }
    foreach(['background_color','overlay_color','text_color','accent_color','button_color','button_text','secondary_color'] as $key) {
        $hero[$key]=product_form_value($post,$key);
        if(!preg_match('/^#[a-f0-9]{6}$/i',$hero[$key])) throw new RuntimeException('Choose a valid '.str_replace('_',' ',$key).'.');
    }
    foreach(['stars'=>[0,5],'interval'=>[2,30],'overlay_opacity'=>[0,95],'title_size'=>[24,110],'mobile_title_size'=>[20,60],'height'=>[400,1200],'mobile_height'=>[400,1400],'copy_width'=>[320,1100]] as $key=>[$min,$max]) {
        $number=filter_var($post[$key]??null,FILTER_VALIDATE_INT);
        if($number===false || $number<$min || $number>$max) throw new RuntimeException('Set '.str_replace('_',' ',$key).' between '.$min.' and '.$max.'.');
        $hero[$key]=$number;
    }
    foreach(['alignment'=>['left','center','right'],'mobile_alignment'=>['left','center','right'],'font'=>['Cinzel','Inter','Georgia','Arial'],'text_case'=>['uppercase','none'],'position'=>['center center','center top','center bottom','left center','right center'],'mobile_position'=>['center center','center top','center bottom','left center','right center']] as $key=>$allowed) {
        $hero[$key]=product_form_value($post,$key);
        if(!in_array($hero[$key],$allowed,true)) throw new RuntimeException('Choose a valid '.str_replace('_',' ',$key).'.');
    }
    $hero['stats']=[];
    if(!is_array($post['stats']??[])) throw new RuntimeException('The statistics are invalid.');
    foreach($post['stats']??[] as $row) {
        if(!is_array($row)) throw new RuntimeException('The statistics are invalid.');
        $stat=[]; foreach(['value','label','icon'] as $key) $stat[$key]=product_form_value($row,$key);
        if($stat['value']==='' && $stat['label']==='') continue;
        if(strlen($stat['value'])>100 || strlen($stat['label'])>150 || !in_array($stat['icon'],['award','users','layers','service','drop','check'],true)) throw new RuntimeException('Check the statistic values and icons.');
        $hero['stats'][]=$stat;
    }
    if(count($hero['stats'])>8) throw new RuntimeException('Use up to eight hero statistics.');
    return $hero;
}

function hero_save(string $version,array $hero,array $images,array &$created): void {
    db()->beginTransaction();
    try {
        db()->prepare('INSERT IGNORE INTO site_documents (document_key,payload) VALUES (?,?)')->execute(['content','{}']);
        $query=db()->prepare('SELECT payload FROM site_documents WHERE document_key=? FOR UPDATE'); $query->execute(['content']);
        $latest=hydrate_content(json_decode($query->fetchColumn(),true,512,JSON_THROW_ON_ERROR));
        $previous=hero_content($latest);
        if(!hash_equals(hero_version($previous),$version)) throw new RuntimeException('The hero changed in another window. Reload this page before saving.');
        $keep=$_POST['keep_hero_images']??[];
        if(!is_array($keep)) throw new RuntimeException('Check the selected background images.');
        foreach($keep as $image) if(!is_string($image) || !in_array($image,$previous['images'],true)) throw new RuntimeException('A selected background image is no longer available.');
        if(count($keep)+count($images)>12) throw new RuntimeException('Keep up to twelve background images.');
        $hero['images']=array_values(array_unique(array_merge($keep,product_store_uploads($images,$created))));
        $latest['hero']=$hero;
        foreach($latest['layout']['home'] as &$row) if($row['key']==='home') $row['visible']=$hero['enabled']; unset($row);
        save_content($latest); db()->commit();
    } catch(Throwable $error) { if(db()->inTransaction()) db()->rollBack(); throw $error; }
}

function hero_icon(string $icon): string {
    $icons=[
        'award'=>'<circle cx="12" cy="8" r="5"/><path d="m9 12-1 9 4-2 4 2-1-9"/>',
        'users'=>'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M22 21v-2a4 4 0 0 0-3-3.9"/><circle cx="9" cy="7" r="4"/><path d="M16 3a4 4 0 0 1 0 8"/>',
        'layers'=>'<path d="m12 2 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 17l9 5 9-5"/>',
        'service'=>'<circle cx="12" cy="12" r="7"/><path d="M9 8h6M9 11h6M12 8a3 3 0 0 1 0 6H9l6 5"/>',
        'drop'=>'<path d="M12 2C9 6 5 10 5 15a7 7 0 0 0 14 0c0-5-4-9-7-13Z"/>',
        'check'=>'<circle cx="12" cy="12" r="9"/><path d="m7 12 3 3 7-7"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$icon]??$icons['award']).'</svg>';
}

function hero_css_variables(array $hero): string {
    $vars=[];
    foreach(['background_color','overlay_color','text_color','accent_color','button_color','button_text','secondary_color'] as $key) $vars[]='--hero-'.str_replace('_','-',$key).':'.$hero[$key];
    foreach(['title_size','mobile_title_size','height','mobile_height','copy_width'] as $key) $vars[]='--hero-'.str_replace('_','-',$key).':'.(int)$hero[$key].'px';
    $vars[]='--hero-overlay-opacity:'.((int)$hero['overlay_opacity']/100);
    $vars[]='--hero-font:'.$hero['font']; $vars[]='--hero-case:'.$hero['text_case'];
    $vars[]='--hero-position:'.$hero['position']; $vars[]='--hero-mobile-position:'.$hero['mobile_position'];
    $vars[]='--hero-align:'.$hero['alignment']; $vars[]='--hero-mobile-align:'.$hero['mobile_alignment'];
    $justify=['left'=>'flex-start','center'=>'center','right'=>'flex-end'];
    $vars[]='--hero-justify:'.$justify[$hero['alignment']]; $vars[]='--hero-mobile-justify:'.$justify[$hero['mobile_alignment']];
    $vars[]='--hero-stat-columns:'.max(1,min(4,count($hero['stats'])));
    return implode(';',$vars);
}
