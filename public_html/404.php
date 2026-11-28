<?php
http_response_code(404);
require dirname(__DIR__).'/app/config/config.php';
require dirname(__DIR__).'/app/helpers/functions.php';
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Page not found | <?= e(default_content()['settings']['site_name']) ?></title><link rel="stylesheet" href="/assets/css/style.css"></head><body><main class="section"><div class="container"><h1>Page not found</h1><p>The page you requested could not be found.</p><a class="button button-gold" href="/">Return home</a></div></main></body></html>