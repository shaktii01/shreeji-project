<?php
declare(strict_types=1);
require_once __DIR__.'/app/config/config.php';
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';

$areaParam = $_GET['area'] ?? '';
$slug = is_string($areaParam) ? trim($areaParam) : '';
$areaName = $slug !== '' ? find_area_by_slug($areas, $slug) : null;
$isIndexMode = ($slug === '');
$isNotFound = (!$isIndexMode && $areaName === null);

if ($isNotFound) {
  http_response_code(404);
}

$pageKey = 'portfolio';
$heroPhoneDisplay = preg_replace('/^(\+91)(\d{5})(\d{5})$/', '$1 $2 $3', site_phone()) ?: site_phone();
$pageTitles = ['home'=>cms_text('service-area', 'text_c067c6a15fbd'),'services'=>cms_text('service-area', 'text_e11543770929'),'products'=>cms_text('service-area', 'text_d06a7104e67f'),'portfolio'=>cms_text('service-area', 'text_23edc164e2de'),'testimonials'=>cms_text('service-area', 'text_12ba87ff3ac5'),'contact'=>cms_text('service-area', 'text_6975275cae6b')];
$canonicalBase = rtrim(SITE_URL, '/');

if ($areaName !== null) {
  $profile = area_seo_profile($areaName);
  $areaReviews = area_reviews($reviews, $areaName);
  $pageTitle = cms_text('service-area', 'text_cc021f7e070f') . $areaName . ', Jhansi | Sales, Repair & AMC | ' . $settings['site_name'];
  $description = cms_text('service-area', 'text_899246772a4d') . $areaName . ', Jhansi. Genuine spares, water TDS check & same-day technician visits from ₹250. Call ' . $heroPhoneDisplay . '.';
  $pageUrl = $canonicalBase . area_url($areaName);

  $serviceSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => cms_text('service-area', 'text_a2bbbd53f214') . $areaName . ', Jhansi',
    'description' => $description,
    'serviceType' => [cms_text('service-area', 'text_2c0f9e886c5d'), cms_text('service-area', 'text_030e7f2b1740'), cms_text('service-area', 'text_db27d0e99d72'), cms_text('service-area', 'text_565355a2d6c9'), cms_text('service-area', 'text_76983b28cfc8')],
    'provider' => [
      '@type' => 'LocalBusiness',
      'name' => $settings['site_name'],
      'telephone' => site_phone(),
      'url' => $canonicalBase,
      'openingHours' => $settings['structured_hours'],
      'address' => ['@type'=>'PostalAddress','streetAddress'=>$settings['address'],'addressLocality'=>'Jhansi','addressRegion'=>cms_text('service-area', 'text_9b33e10d3a17'),'postalCode'=>'284003','addressCountry'=>'IN']
    ],
    'areaServed' => [
      ['@type'=>'Place','name'=>$areaName . ', Jhansi, Uttar Pradesh'],
      ['@type'=>'City','name'=>'Jhansi']
    ],
    'url' => $pageUrl
  ];
  $faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn($item) => [
      '@type' => 'Question',
      'name' => $item['q'],
      'acceptedAnswer' => ['@type'=>'Answer','text'=>$item['a']]
    ], $profile['faqs'])
  ];
  $breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
      ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$canonicalBase.'/'],
      ['@type'=>'ListItem','position'=>2,'name'=>cms_text('service-area', 'text_637770d3aa9c'),'item'=>$canonicalBase.'/portfolio#areas'],
      ['@type'=>'ListItem','position'=>3,'name'=>$areaName.', Jhansi','item'=>$pageUrl]
    ]
  ];
  $flags = JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP;
  $extraHeadHtml =
    '<script type="application/ld+json">'.json_encode($serviceSchema, $flags).'</script>'.
    '<script type="application/ld+json">'.json_encode($faqSchema, $flags).'</script>'.
    '<script type="application/ld+json">'.json_encode($breadcrumbSchema, $flags).'</script>';
} elseif ($isIndexMode) {
  $pageTitle = cms_text('service-area', 'text_19c3fb6115b5') . $settings['site_name'];
  // Older saved descriptions contain the original fixed number of neighbourhoods.
  $description = str_replace('all 12 Jhansi neighbourhoods','the Jhansi neighbourhoods',cms_text('service-area','text_a6906e4e2e0d'));
  $pageUrl = $canonicalBase . '/service-area';
} else {
  $pageTitle = cms_text('service-area', 'text_0926677acee9') . $settings['site_name'];
  $description = cms_text('service-area', 'text_aa606c2ff7dd');
  $pageUrl = $canonicalBase . '/service-area';
}

require __DIR__.'/app/includes/head.php';
require __DIR__.'/app/includes/header.php';
?>
<main class="page-main page-area">
<?php if ($isNotFound || $isIndexMode): ?>
  <section class="page-hero area-seo-hero">
    <div class="container">
      <nav class="page-breadcrumb" aria-label="<?= e(cms_text('service-area', 'aria-label_2bd873d6c734')) ?>"><a href="<?= e(cms_text('service-area', 'url_8a5edab28263')) ?>"><?= e(cms_text('service-area', 'text_3a78695388b3')) ?></a><span aria-hidden="true">/</span><a href="<?= e(cms_text('service-area', 'url_0232f761909a')) ?>"><?= e(cms_text('service-area', 'text_1853eb2e9e5e')) ?></a><span aria-hidden="true">/</span><span aria-current="page"><?= e(cms_text('service-area', 'text_d09743507e9f')) ?></span></nav>
      <span class="eyebrow"><?= $isNotFound ? e(cms_text('service-area', 'text_9fd5073f005d')) : e(cms_text('service-area', 'text_6bbb19a04941')) ?></span>
      <h1><?= $isNotFound ? cms_markup('service-area', 'text_c5bd50baf653') : cms_markup('service-area', 'text_021423bc6f30') ?></h1>
      <p><?= $isNotFound ? e(cms_text('service-area', 'text_abddfc582a8d')) : e(cms_text('service-area', 'text_ad126b6d193f')) ?></p>
      <div class="page-hero-actions">
        <a class="button button-gold" href="<?= e(site_phone_url()) ?>"><?= e(cms_text('service-area', 'text_d6e645b7d2b2')) ?> <?= e($heroPhoneDisplay) ?></a>
        <a class="button button-inquiry" href="<?= e(wa(cms_text('service-area', 'text_12982c65e641'))) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('service-area', 'text_3f54fdae4dbf')) ?></a>
      </div>
    </div>
  </section>

  <section class="section area-directory-section">
    <div class="container">
      <div class="area-directory-grid">
        <?php foreach ($areas as $a): $p = area_seo_profile($a); ?>
          <a class="area-directory-card" href="<?= e(area_url($a)) ?>">
            <span class="area-dir-tag"><?= e(cms_text('service-area', 'text_da3b0cdeeb10')) ?></span>
            <h2><?= e(cms_text('service-area', 'text_856a864c29d3')) ?> <?= e($a) ?></h2>
            <p><?= e($p['nearby']) ?></p>
            <span class="area-dir-meta"><?= e($p['response_time']) ?> <?= e(cms_text('service-area', 'text_161660030aa6')) ?></span>
          </a>
        <?php endforeach ?>
      </div>
    </div>
  </section>
<?php else: ?>
  <?php
    $areaWaMsg = cms_text('service-area', 'text_3627b9236f33') . $areaName . ', Jhansi and would like to book an RO purifier service / inquiry.';
    $relatedAreaNames = [];
    foreach (($profile['related_slugs'] ?? []) as $relSlug) {
      $match = find_area_by_slug($areas, $relSlug);
      if ($match !== null && $match !== $areaName) $relatedAreaNames[] = $match;
    }
    $otherAreas = array_values(array_filter($areas, static fn($a) => $a !== $areaName && !in_array($a, $relatedAreaNames, true)));
  ?>
  <section class="page-hero area-seo-hero">
    <div class="container">
      <nav class="page-breadcrumb" aria-label="<?= e(cms_text('service-area', 'aria-label_2bd873d6c734')) ?>">
        <a href="<?= e(cms_text('service-area', 'url_8a5edab28263')) ?>"><?= e(cms_text('service-area', 'text_3a78695388b3')) ?></a><span aria-hidden="true">/</span>
        <a href="<?= e(cms_text('service-area', 'url_0232f761909a')) ?>"><?= e(cms_text('service-area', 'text_1853eb2e9e5e')) ?></a><span aria-hidden="true">/</span>
        <a href="<?= e(cms_text('service-area', 'url_de65e49208d2')) ?>"><?= e(cms_text('service-area', 'text_d09743507e9f')) ?></a><span aria-hidden="true">/</span>
        <span aria-current="page"><?= e($areaName) ?><?= e(cms_text('service-area', 'text_af5e0f2e9033')) ?></span>
      </nav>
      <span class="eyebrow"><?= e(cms_text('service-area', 'text_05e03cb54e6d')) ?> <?= e($areaName) ?><?= e(cms_text('service-area', 'text_af5e0f2e9033')) ?></span>
      <h1><?= e(cms_text('service-area', 'text_856a864c29d3')) ?> <em><?= e($areaName) ?><?= e(cms_text('service-area', 'text_27c4f1ecd6aa')) ?></em></h1>
      <p><?= e($profile['intro']) ?></p>
      <div class="page-hero-actions">
        <a class="button button-gold" href="<?= e(site_phone_url()) ?>"><?= e(cms_text('service-area', 'text_d6e645b7d2b2')) ?> <?= e($heroPhoneDisplay) ?></a>
        <a class="button button-inquiry" href="<?= e(wa($areaWaMsg)) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('service-area', 'text_7dd43bc8121a')) ?> <?= e($areaName) ?></a>
        <a class="button button-outline" href="<?= e(cms_text('service-area', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('service-area', 'text_a7e2b5cbc5e5')) ?></a>
      </div>
      <div class="page-hero-note">
        <span aria-hidden="true"><?= e(cms_text('service-area', 'text_3191b52693ec')) ?></span> <?= e($profile['response_time']) ?> <i></i>
        <span aria-hidden="true"><?= e(cms_text('service-area', 'text_1dabba21cdad')) ?></span> <?= e(cms_text('service-area', 'text_f3c25880d354')) ?> <i></i>
        <span aria-hidden="true"><?= e(cms_text('service-area', 'text_1dabba21cdad')) ?></span> <?= e(cms_text('service-area', 'text_bca7eeea78e0')) ?>
      </div>
    </div>
  </section>

  <section class="section area-pillars-section" id="local-services">
    <div class="container">
      <div class="area-section-head">
        <span class="eyebrow"><?= e(cms_text('service-area', 'text_d1459987eb0c')) ?> <?= e($areaName) ?></span>
        <h2><?= e(cms_text('service-area', 'text_5ee1787bb66f')) ?> <em><?= e(cms_text('service-area', 'text_ffe5939be83e')) ?> <?= e($areaName) ?></em></h2>
        <p><?= e(cms_text('service-area', 'text_eb2a63b5b1a6')) ?> <?= e($areaName) ?><?= e(cms_text('service-area', 'text_27c4f1ecd6aa')) ?></p>
      </div>

      <div class="area-pillars-grid">
        <article class="area-pillar-card">
          <span class="area-pillar-num"><?= e(cms_text('service-area', 'text_938db8c9f82c')) ?></span>
          <div class="area-pillar-head">
            <h3><?= e(cms_text('service-area', 'text_19bfdf554032')) ?></h3>
            <span><?= e(cms_text('service-area', 'text_34bfb7473ff0')) ?></span>
          </div>
          <p><?= e($profile['repair_note']) ?></p>
          <ul>
            <li><?= e(cms_text('service-area', 'text_519c0213ce04')) ?></li>
            <li><?= e(cms_text('service-area', 'text_8c9ef20767a8')) ?></li>
            <li><?= e(cms_text('service-area', 'text_84a614d4dc9d')) ?></li>
          </ul>
          <a class="area-pillar-link" href="<?= e(wa(cms_text('service-area', 'text_aabbe4106d6b') . $areaName . ', Jhansi.')) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('service-area', 'text_614e9fc9e152')) ?> <?= e($areaName) ?> <?= e(cms_text('service-area', 'text_161660030aa6')) ?></a>
        </article>

        <article class="area-pillar-card area-pillar-featured">
          <span class="area-pillar-num"><?= e(cms_text('service-area', 'text_a953f09a1b6b')) ?></span>
          <div class="area-pillar-head">
            <h3><?= e(cms_text('service-area', 'text_5d182139e10e')) ?></h3>
            <span><?= e(cms_text('service-area', 'text_807796b720b7')) ?></span>
          </div>
          <p><?= e($profile['install_note']) ?></p>
          <ul>
            <li><?= e(cms_text('service-area', 'text_58158da675c2')) ?></li>
            <li><?= e(cms_text('service-area', 'text_62fac52aeacb')) ?></li>
            <li><?= e(cms_text('service-area', 'text_1f7b05e02e86')) ?></li>
          </ul>
          <a class="area-pillar-link" href="<?= e(wa(cms_text('service-area', 'text_65c1f053bbce') . $areaName . ', Jhansi.')) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('service-area', 'text_72d980a2c050')) ?> <?= e($areaName) ?> <?= e(cms_text('service-area', 'text_161660030aa6')) ?></a>
        </article>

        <article class="area-pillar-card">
          <span class="area-pillar-num"><?= e(cms_text('service-area', 'text_0b8efa5a3bf1')) ?></span>
          <div class="area-pillar-head">
            <h3><?= e(cms_text('service-area', 'text_0d32a1a1415e')) ?></h3>
            <span><?= e(cms_text('service-area', 'text_1e183a4a87b1')) ?></span>
          </div>
          <p><?= e($profile['maintenance_note']) ?></p>
          <ul>
            <li><?= e(cms_text('service-area', 'text_c344e2ea3690')) ?></li>
            <li><?= e(cms_text('service-area', 'text_8e8bd338db02')) ?></li>
            <li><?= e(cms_text('service-area', 'text_e33b2d65de5a')) ?></li>
          </ul>
          <a class="area-pillar-link" href="<?= e(wa(cms_text('service-area', 'text_029b9c7ce056') . $areaName . ', Jhansi.')) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('service-area', 'text_a1799607f1a0')) ?> <?= e($areaName) ?> <?= e(cms_text('service-area', 'text_161660030aa6')) ?></a>
        </article>
      </div>
    </div>
  </section>

  <section class="section area-profile-section" id="local-coverage">
    <div class="container">
      <div class="area-section-head">
        <span class="eyebrow"><?= e(cms_text('service-area', 'text_ee8aca597215')) ?></span>
        <h2><?= e(cms_text('service-area', 'text_077dc4c880d3')) ?> <em><?= e($areaName) ?><?= e(cms_text('service-area', 'text_af5e0f2e9033')) ?></em></h2>
        <p><?= e(cms_text('service-area', 'text_395959110e80')) ?> <?= e($profile['nearby']) ?>.</p>
      </div>
      <div class="area-info-grid">
        <article class="area-info-card">
          <small><?= e(cms_text('service-area', 'text_55df74468dde')) ?></small>
          <h3><?= e($profile['water_source']) ?></h3>
          <p><?= e(cms_text('service-area', 'text_4d26aa0fc913')) ?></p>
        </article>
        <article class="area-info-card">
          <small><?= e(cms_text('service-area', 'text_fc4613fdd3cc')) ?></small>
          <h3><?= e($profile['tds_range']) ?></h3>
          <p><?= e(cms_text('service-area', 'text_dcdf9ab93f73')) ?></p>
        </article>
        <article class="area-info-card">
          <small><?= e(cms_text('service-area', 'text_36e9612eb260')) ?></small>
          <h3><?= e($profile['recommended']) ?></h3>
          <p><?= e(cms_text('service-area', 'text_4f39d0d521a2')) ?></p>
        </article>
        <article class="area-info-card">
          <small><?= e(cms_text('service-area', 'text_8b92f74c1b10')) ?></small>
          <h3><?= e($profile['response_time']) ?></h3>
          <p><?= e(cms_text('service-area', 'text_3e0e6f5f8588')) ?> <?= e($areaName) ?> <?= e(cms_text('service-area', 'text_34ee2149e790')) ?></p>
        </article>
      </div>
    </div>
  </section>

  <?php
    $areaSlugKey = area_slug($areaName);
    $areaProductIndices = match ($areaSlugKey) {
      'medical-college-road', 'bundelkhand-university', 'kanpur-road', 'sadar-bazar' => [0, 1, 3],
      'gwalior-road' => [0, 4, 1],
      default => [0, 1, 2],
    };
    $areaProducts = [];
    foreach ($areaProductIndices as $idx) {
      if (isset($products[$idx])) $areaProducts[$idx] = $products[$idx];
    }
    if (!$areaProducts) $areaProducts = array_slice($products, 0, 3, true);
  ?>
  <section class="section area-products-section" id="local-products">
    <div class="container">
      <div class="area-section-head">
        <span class="eyebrow"><?= e(cms_text('service-area', 'text_59e5d85f147d')) ?> <?= e($areaName) ?></span>
        <h2><?= e(cms_text('service-area', 'text_79b643478568')) ?> <em><?= e($areaName) ?></em></h2>
        <p><?= e(cms_text('service-area', 'text_0d136a390590')) ?> <?= e($areaName) ?><?= e(cms_text('service-area', 'text_df3112e3a7d7')) ?></p>
      </div>
      <div class="product-grid">
        <?php foreach ($areaProducts as $productIndex => $p): ?>
          <?php require __DIR__.'/app/includes/product-card.php'; ?>
        <?php endforeach ?>
      </div>
      <div class="catalog-more">
        <a class="button button-gold" href="<?= e(cms_text('service-area', 'url_d66ca189b1e7')) ?>"><?= e(cms_text('service-area', 'text_ebf5b0d11b9c')) ?></a>
      </div>
    </div>
  </section>

  <?php if (!empty($areaReviews)): ?>
    <section class="section area-reviews-section" id="local-reviews">
      <div class="container">
        <div class="area-section-head">
          <span class="eyebrow"><?= e(cms_text('service-area', 'text_bc718afd54eb')) ?></span>
          <h2><?= e(cms_text('service-area', 'text_2d122b16068a')) ?> <em><?= e($areaName) ?></em></h2>
          <p><?= e(cms_text('service-area', 'text_03ecaf18aafd')) ?> <?= e($areaName) ?><?= e(cms_text('service-area', 'text_27c4f1ecd6aa')) ?></p>
        </div>
        <div class="area-reviews-grid">
          <?php foreach ($areaReviews as $rev): $stars=review_rating($rev); ?>
            <article class="area-review-card">
              <div class="area-review-top">
                <span class="area-review-avatar"><?= e(review_initial($rev['name'])) ?></span>
                <div>
                  <strong><?= e((string)$rev['name']) ?></strong>
                  <small><?= e((string)$rev['area']) ?></small>
                </div>
                <?php if($stars): ?><span class="area-review-stars" aria-label="<?= $stars ?> out of 5 stars"><?= str_repeat('★',$stars).str_repeat('☆',5-$stars) ?></span><?php endif ?>
              </div>
              <p>“<?= e((string)$rev['text']) ?>”</p>
              <?php if(!empty($rev['time'])): ?><span class="area-review-time"><?= e($rev['time']) ?></span><?php endif ?>
            </article>
          <?php endforeach ?>
        </div>
      </div>
    </section>
  <?php endif ?>

  <section class="faq-section section area-faq-section" id="area-faq">
    <div class="container faq-layout">
      <div class="faq-intro">
        <span class="eyebrow"><?= e($areaName) ?> <?= e(cms_text('service-area', 'text_9856b7433f84')) ?></span>
        <h2><?= e(cms_text('service-area', 'text_70c8de438eee')) ?> <em><?= e($areaName) ?></em></h2>
        <p><?= e(cms_text('service-area', 'text_38566d9b3174')) ?> <?= e($areaName) ?><?= e(cms_text('service-area', 'text_936431f966bc')) ?></p>
        <div class="area-faq-ctas">
          <a class="button button-gold" href="<?= e(site_phone_url()) ?>"><?= e(cms_text('service-area', 'text_d6e645b7d2b2')) ?> <?= e($heroPhoneDisplay) ?></a>
          <a class="button button-inquiry" href="<?= e(wa($areaWaMsg)) ?>" target="_blank" rel="noopener noreferrer"><?= e(cms_text('service-area', 'text_05e7402e5820')) ?></a>
        </div>
      </div>
      <div class="faq-list">
        <?php foreach ($profile['faqs'] as $i => $f): ?>
          <article class="faq-item <?= $i === 0 ? 'faq-open' : '' ?>">
            <button type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
              <span><?= e($f['q']) ?></span>
              <span><?= e(cms_text('service-area', 'text_641b9bedb453')) ?></span>
            </button>
            <p <?= $i === 0 ? '' : 'hidden' ?>><?= e($f['a']) ?></p>
          </article>
        <?php endforeach ?>
      </div>
    </div>
  </section>

  <section class="section area-nearby-section">
    <div class="container">
      <div class="area-nearby-box">
        <div>
          <span class="eyebrow"><?= e(cms_text('service-area', 'text_28db22490f54')) ?></span>
          <h2><?= e(cms_text('service-area', 'text_051d0148b167')) ?> <em><?= e(cms_text('service-area', 'text_f8e71e1fc6ea')) ?></em></h2>
        </div>
        <?php if ($relatedAreaNames): ?>
          <div class="area-nearby-group">
            <small><?= e(cms_text('service-area', 'text_65862fc75ed4')) ?> <?= e($areaName) ?>:</small>
            <div class="area-nearby-links">
              <?php foreach ($relatedAreaNames as $rel): ?>
                <a class="is-nearby" href="<?= e(area_url($rel)) ?>"><?= e(cms_text('service-area', 'text_d4163de01955')) ?> <?= e($rel) ?> <?= e(cms_text('service-area', 'text_161660030aa6')) ?></a>
              <?php endforeach ?>
            </div>
          </div>
        <?php endif ?>
        <div class="area-nearby-group">
          <small><?= e(cms_text('service-area', 'text_8ef79c106fc5')) ?></small>
          <div class="area-nearby-links">
            <?php foreach ($otherAreas as $other): ?>
              <a href="<?= e(area_url($other)) ?>"><?= e($other) ?> <?= e(cms_text('service-area', 'text_161660030aa6')) ?></a>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif ?>
</main>
<?php require __DIR__.'/app/includes/footer.php'; ?>
