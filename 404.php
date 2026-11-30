<?php
http_response_code(404);
require __DIR__.'/app/config/config.php';
require __DIR__.'/app/helpers/functions.php';
require __DIR__.'/app/data/content.php';
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(cms_text('404', 'text_09f047c2ded5')) ?> <?= e($settings['site_name']) ?></title><link rel="stylesheet" href="<?= e(cms_text('404', 'url_2262f03b78a9')) ?>"><?= cms_style() ?><link rel="stylesheet" href="/theme.php"></head><body><main class="section"><div class="container"><h1><?= e(cms_text('404', 'text_a469ab4ca4e5')) ?></h1><p><?= e(cms_text('404', 'text_53499f49a29c')) ?></p><a class="button button-gold" href="<?= e(cms_text('404', 'url_8a5edab28263')) ?>"><?= e(cms_text('404', 'text_bbcc935e4263')) ?></a></div></main></body></html>