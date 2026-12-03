<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

$pages = [
    '/' => 'index.php',
    '/login' => 'login.php',
    '/contact' => 'contact.php',
    '/services' => 'services.php',
    '/products' => 'products.php',
    '/product' => 'product.php',
    '/portfolio' => 'portfolio.php',
    '/service-area' => 'service-area.php',
    '/testimonials' => 'testimonials.php',
    '/robots.txt' => 'robots.php',
    '/sitemap.xml' => 'sitemap.php',
];
$page = $pages[rtrim($path, '/') ?: '/'] ?? null;

if (preg_match('~^/(product|service-area)/([a-z0-9-]+)/?$~iD', $path, $match)) {
    $type = strtolower($match[1]);
    $_GET[$type === 'product' ? 'slug' : 'area'] = $match[2];
    $page = $pages['/'.$type];
} elseif (preg_match('~^/assets/uploads/(image-[a-f0-9]+\.(?:jpg|png|webp))$~iD', $path, $match)) {
    $_GET['file'] = $match[1];
    $page = 'assets/uploads.php';
}

if ($page !== null) {
    $_SERVER['SCRIPT_FILENAME'] = $root.'/'.$page;
    require $_SERVER['SCRIPT_FILENAME'];
    return true;
}

$file = substr($path, 1);
$scripts = [...array_values($pages), '404.php', 'admin.php', 'contact-submit.php', 'theme.php', 'assets/uploads.php'];
if (in_array($file, $scripts, true) || preg_match('~^/assets/(?:css|js|images)/[a-z0-9_-]+\.(?:css|js|png|jpe?g|webp|svg)$~iD', $path)) {
    return false;
}

require $root.'/404.php';
return true;
