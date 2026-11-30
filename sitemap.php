<?php
declare(strict_types=1);
require __DIR__.'/app/config/config.php';
require __DIR__.'/app/helpers/functions.php';
require __DIR__.'/app/data/content.php';
header('Content-Type: application/xml; charset=utf-8');
$urls=['/','/services','/products','/portfolio','/testimonials','/contact','/service-area'];
foreach($products as $i=>$product) $urls[]=product_url($product,$i);
foreach($areas as $area) $urls[]=area_url($area);
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach(array_unique($urls) as $url) echo '<url><loc>'.e(SITE_URL.$url).'</loc></url>';
echo '</urlset>';
