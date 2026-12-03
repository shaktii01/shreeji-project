<?php
declare(strict_types=1);

function cms_defaults(): array {
    $copy = require dirname(__DIR__).'/data/editor-fields.php';
    return [
        'copy'=>$copy,
        'navigation'=>[
            ['label'=>'Home','url'=>'/','key'=>'home'], ['label'=>'Services','url'=>'/services','key'=>'services'],
            ['label'=>'Products','url'=>'/products','key'=>'products'], ['label'=>'Portfolio','url'=>'/portfolio','key'=>'portfolio'],
            ['label'=>'Testimonials','url'=>'/testimonials','key'=>'testimonials'], ['label'=>'Contact','url'=>'/contact','key'=>'contact'],
        ],
        'footer_links'=>[
            ['label'=>'Our services','url'=>'/services'], ['label'=>'Purifiers','url'=>'/products'],
            ['label'=>'AMC plans','url'=>'/services#amc'], ['label'=>'Service areas','url'=>'/service-area'],
            ['label'=>'Customer reviews','url'=>'/testimonials'], ['label'=>'FAQs','url'=>'/testimonials#faq'],
        ],
        'design'=>['logo'=>'','favicon'=>'','primary'=>'#0d1b2a','secondary'=>'#13283c','accent'=>'#c89c32','accent_dark'=>'#a87712','text'=>'#1c2a37','background'=>'#ffffff','muted'=>'#71808d','surface'=>'#faf9f6','font'=>'Inter','heading_font'=>'Cinzel','width'=>1160,'section_spacing'=>98,'radius'=>12,'custom_css'=>''],
        'seo'=>array_fill_keys(['home','services','products','portfolio','testimonials','contact','product','service-area'], ['title'=>'','description'=>'','share_image'=>'']),
        'layout'=>require dirname(__DIR__).'/data/layout-fields.php',
        'area_profiles'=>default_area_profiles(),
    ];
}

function cms_text(string $group, string $key): string {
    global $content;
    return (string)($content['copy'][$group][$key] ?? '');
}

function cms_markup(string $group,string $key): string {
    $text=e(cms_text($group,$key));
    return str_replace(['&lt;em&gt;','&lt;/em&gt;','&lt;strong&gt;','&lt;/strong&gt;'],['<em>','</em>','<strong>','</strong>'],$text);
}

function safe_url(string $url): bool {
    return $url === '' || (preg_match('~^(?:https?://|tel:|mailto:|/(?!/)|\#)~i', $url) === 1 && !preg_match('/[\x00-\x20\x7f\\\\<>"\']/', $url));
}

function cms_style(): string {
    global $content;
    $d = $content['design'];
    $vars=[];
    foreach (['primary'=>'navy','secondary'=>'navy-2','accent'=>'gold','accent_dark'=>'gold-dark','muted'=>'muted','surface'=>'cream'] as $key=>$var) {
        $vars[]='--'.$var.':'.(preg_match('/^#[a-f0-9]{6}$/i',(string)$d[$key])?$d[$key]:'#0d1b2a');
    }
    $font=in_array($d['font'],['Inter','Arial','Georgia','Verdana'],true)?$d['font']:'Inter';
    $heading=in_array($d['heading_font'],['Cinzel','Inter','Georgia','Arial'],true)?$d['heading_font']:'Cinzel';
    $color=fn($key,$fallback)=>preg_match('/^#[a-f0-9]{6}$/i',(string)$d[$key])?$d[$key]:$fallback;
    return '<style>:root{'.implode(';',$vars).';color:'.$color('text','#1c2a37').';background:'.$color('background','#ffffff').';font-family:'.$font.',sans-serif;--site-content-width:'.max(800,min(1800,(int)$d['width'])).'px}body{background:'.$color('background','#ffffff').';color:'.$color('text','#1c2a37').'}h1,h2,h3{font-family:'.$heading.',serif}.container{width:min(var(--site-content-width),calc(100% - 48px))}.section{padding-block:'.max(20,min(200,(int)$d['section_spacing'])).'px}.button{border-radius:'.max(0,min(60,(int)$d['radius'])).'px}.admin-logo{max-width:180px;max-height:64px;object-fit:contain}</style>';
}

function cms_render_layout(string $html): string {
    global $content,$cmsPage;
    $page=$cmsPage??basename((string)($_SERVER['SCRIPT_FILENAME']??''),'.php');
    if ($page==='index') $page='home';
    $layout=$content['layout'][$page]??[];
    if (!$layout) return $html;
    return preg_replace_callback('~(<main\b[^>]*>)(.*?)(</main>)~s', static function($main) use($layout) {
        $sections=[];
        preg_match_all('~<section\b[^>]*>.*?</section>~s',$main[2],$matches);
        foreach($matches[0] as $section) {
            preg_match('~^<section\b[^>]*\b(?:id)="([^"]+)"~',$section,$id);
            if (!$id) preg_match('~^<section\b[^>]*\bclass="([^" ]+)~',$section,$id);
            $sections[$id[1]??'section'][]=$section;
        }
        $rendered='';
        foreach($layout as $item) {
            $key=$item['key'];
            if (!empty($item['visible'])) $rendered.=implode('', $sections[$key]??[]);
            unset($sections[$key]);
        }
        foreach($sections as $remaining) $rendered.=implode('',$remaining);
        return $main[1].$rendered.$main[3];
    },$html) ?? $html;
}
