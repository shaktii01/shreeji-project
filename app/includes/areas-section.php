<?php
$areaList = array_values(array_filter($areas, static fn(string $name): bool => $name !== ''));
?>
<section class="areas-section section" id="areas" data-areas-section>
  <div class="areas-backdrop" aria-hidden="true">
    <div class="areas-fort-layer">
      <img src="<?= e(cms_text('areas-section', 'url_c9d8f8443aad')) ?>" alt="" loading="lazy">
    </div>

    <svg class="areas-city-map" viewBox="0 0 1440 520" preserveAspectRatio="xMidYMid slice">
      <defs>
        <linearGradient id="goldRouteGrad" x1="0%" y1="50%" x2="100%" y2="50%">
          <stop offset="0%" stop-color="#f6d87e" stop-opacity="0"/>
          <stop offset="35%" stop-color="#e8bd56" stop-opacity=".85"/>
          <stop offset="70%" stop-color="#fff0b8" stop-opacity=".95"/>
          <stop offset="100%" stop-color="#c99b32" stop-opacity="0"/>
        </linearGradient>
        <linearGradient id="gridLineGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#9cc3df" stop-opacity=".12"/>
          <stop offset="50%" stop-color="#e4ba58" stop-opacity=".22"/>
          <stop offset="100%" stop-color="#9cc3df" stop-opacity=".04"/>
        </linearGradient>
        <filter id="routeGlow" x="-20%" y="-20%" width="140%" height="140%">
          <feGaussianBlur stdDeviation="3.5" result="blur"/>
          <feMerge>
            <feMergeNode in="blur"/>
            <feMergeNode in="SourceGraphic"/>
          </feMerge>
        </filter>
      </defs>

      <!-- Subtle perspective city street grid -->
      <g class="map-grid-lines" stroke="url(#gridLineGrad)" stroke-width="1" fill="none">
        <path d="M-40 385 Q 240 310 560 355 T 1180 340"/>
        <path d="M-20 435 Q 280 350 620 400 T 1240 390"/>
        <path d="M30 480 Q 320 395 700 445 T 1360 440"/>
        <path d="M85 330 L 390 495"/>
        <path d="M170 305 L 495 495"/>
        <path d="M265 290 L 615 495"/>
        <path d="M360 295 L 745 495"/>
        <path d="M40 365 L 270 500"/>
        <path d="M980 345 L 1460 465"/>
        <path d="M1080 330 L 1460 410"/>
      </g>

      <!-- Glowing golden city routes & animated light trails -->
      <g filter="url(#routeGlow)" fill="none">
        <path class="map-route-base" d="M-30 458 Q 160 415 242 355 T 560 340 T 940 365 T 1460 305" stroke="url(#goldRouteGrad)" stroke-width="2.2" opacity=".6"/>
        <path class="map-route-trail" d="M-30 458 Q 160 415 242 355 T 560 340 T 940 365 T 1460 305" stroke="#ffe799" stroke-width="2.6" stroke-linecap="round"/>

        <path class="map-route-base" d="M40 495 Q 210 385 375 385 T 760 408 T 1185 352 T 1470 370" stroke="url(#goldRouteGrad)" stroke-width="1.5" opacity=".45"/>
        <path class="map-route-trail map-trail-slow" d="M40 495 Q 210 385 375 385 T 760 408 T 1185 352 T 1470 370" stroke="#f5cb63" stroke-width="2" stroke-linecap="round"/>

        <path class="map-route-base" d="M840 480 Q 1120 355 1455 318" stroke="url(#goldRouteGrad)" stroke-width="1.8" opacity=".55"/>
        <path class="map-route-trail map-trail-right" d="M840 480 Q 1120 355 1455 318" stroke="#ffe799" stroke-width="2.2" stroke-linecap="round"/>
      </g>

      <!-- Subtle intersection glow nodes -->
      <g class="map-nodes" fill="#ffe496">
        <circle cx="155" cy="402" r="2.5" opacity=".75"/>
        <circle cx="242" cy="355" r="3.4" opacity=".9"/>
        <circle cx="332" cy="368" r="2.2" opacity=".7"/>
        <circle cx="485" cy="348" r="2.2" opacity=".55"/>
        <circle cx="1145" cy="365" r="2.4" opacity=".6"/>
        <circle cx="1310" cy="330" r="2.6" opacity=".65"/>
      </g>
    </svg>

    <!-- Sophisticated glowing 3D gold location pin on the left -->
    <div class="areas-pin-3d">
      <div class="pin-ground-glow"></div>
      <div class="pin-orbit"></div>
      <svg class="pin-3d-svg" viewBox="0 0 140 175" fill="none">
        <defs>
          <linearGradient id="pinBodyGold" x1="28" y1="14" x2="112" y2="148" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#fff4c4"/>
            <stop offset="28%" stop-color="#ebc260"/>
            <stop offset="68%" stop-color="#b98723"/>
            <stop offset="100%" stop-color="#6e4b0e"/>
          </linearGradient>
          <linearGradient id="pinSideGold" x1="78" y1="18" x2="115" y2="140" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#a1741d"/>
            <stop offset="55%" stop-color="#5b3e0b"/>
            <stop offset="100%" stop-color="#2c1d04"/>
          </linearGradient>
          <linearGradient id="pinRimHighlight" x1="26" y1="16" x2="72" y2="96" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#ffffff" stop-opacity=".85"/>
            <stop offset="100%" stop-color="#f7cf6c" stop-opacity=".1"/>
          </linearGradient>
          <radialGradient id="pinInnerShadow" cx="50%" cy="45%" r="55%">
            <stop offset="0%" stop-color="#141923"/>
            <stop offset="70%" stop-color="#0a0e15"/>
            <stop offset="100%" stop-color="#7c5714"/>
          </radialGradient>
        </defs>
        <!-- Extruded 3D depth layer -->
        <path d="M77 14C48.5 14 26 36.2 26 64.5C26 101.5 68.5 148 74.8 154.5C76 155.8 78 155.8 79.2 154.5C85.5 148 124 101.5 124 64.5C124 36.2 105.5 14 77 14Z" fill="url(#pinSideGold)"/>
        <!-- Front metallic gold face -->
        <path d="M68 14C39.5 14 17 36.5 17 65C17 102 59.5 148.5 65.8 155C67 156.3 69 156.3 70.2 155C76.5 148.5 117 102 117 65C117 36.5 96.5 14 68 14Z" fill="url(#pinBodyGold)" stroke="url(#pinRimHighlight)" stroke-width="1.5"/>
        <!-- Inner cutout bevel & dark core -->
        <circle cx="69" cy="63" r="21.5" fill="#704c0f"/>
        <circle cx="67" cy="63" r="19" fill="url(#pinInnerShadow)" stroke="#f5cf6e" stroke-width="1.2" stroke-opacity=".65"/>
      </svg>
    </div>

    <!-- Subtle ambient floating gold particles -->
    <div class="areas-particles">
      <span style="left:11%;top:32%;--pd:0s"></span>
      <span style="left:22%;top:58%;--pd:1.2s"></span>
      <span style="left:31%;top:22%;--pd:2.4s"></span>
      <span style="left:66%;top:24%;--pd:.8s"></span>
      <span style="left:75%;top:54%;--pd:1.9s"></span>
      <span style="left:84%;top:35%;--pd:3.1s"></span>
      <span style="left:48%;top:16%;--pd:2.7s"></span>
      <span style="left:58%;top:64%;--pd:.4s"></span>
    </div>
  </div>

  <div class="container areas-container">
    <div class="areas-heading">
      <?php if($settings['areas_eyebrow']!==''): ?><div class="areas-eyebrow-wrap">
        <span class="eyebrow-line" aria-hidden="true"></span>
        <span class="areas-eyebrow-pill">
          <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6-5.7-6-10.5a6 6 0 1 1 12 0C18 15.3 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.2"/></svg>
          <?= e($settings['areas_eyebrow']) ?>
        </span>
        <span class="eyebrow-line" aria-hidden="true"></span>
      </div><?php endif ?>
      <h2><?= e($settings['areas_title']) ?><?php if($settings['areas_accent']!==''): ?> <em><?= e($settings['areas_accent']) ?></em><?php endif ?></h2>
      <?php if($settings['areas_intro']!==''): ?><p><?= e($settings['areas_intro']) ?></p><?php endif ?>
    </div>

    <?php if ($areaList): ?>
      <div class="area-chips" role="list" aria-label="<?= e(cms_text('areas-section', 'aria-label_61ae6d008f1b')) ?>">
        <?php foreach ($areaList as $i => $area): ?>
          <a class="area-chip"
            role="listitem"
            href="<?= e(area_url($area)) ?>"
            style="--chip-i:<?= $i ?>">
            <span class="area-chip-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6-5.7-6-10.5a6 6 0 1 1 12 0C18 15.3 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.2" fill="currentColor"/></svg>
            </span>
            <span class="area-chip-name"><?= e($area) ?></span>
            <span class="area-chip-arrow" aria-hidden="true"><?= e(cms_text('areas-section', 'text_161660030aa6')) ?></span>
          </a>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>
</section>

