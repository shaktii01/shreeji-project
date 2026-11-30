<?php
declare(strict_types=1);
require __DIR__.'/app/config/config.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nAllow: /\nDisallow: /admin.php\nDisallow: /app/\nDisallow: /storage/\nDisallow: /database/\nDisallow: /tests/\nSitemap: ".SITE_URL."/sitemap.xml\n";
