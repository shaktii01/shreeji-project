<?php
declare(strict_types=1);
require __DIR__.'/app/config/config.php';
require __DIR__.'/app/helpers/functions.php';
require __DIR__.'/app/data/content.php';
header('Content-Type: text/css; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache');
// Serve advanced CSS as a stylesheet so it cannot break out of an HTML style element.
echo (string)$content['design']['custom_css'];
