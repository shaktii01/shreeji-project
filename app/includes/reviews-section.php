<?php
$reviewList = array_values($reviews ?? []);
$reviewCount = count($reviewList);
$ratingNumber = preg_replace('/\s*\/.*$/', '', (string)($settings['rating'] ?? '4.9')) ?: '4.9';
$avatarColors = ['#9b51e0', '#16a34a', '#ec4899', '#0284c7', '#d97706', '#0d9488'];
?>
<section class="reviews-section section" id="reviews" data-reviews-carousel>
  <div class="container">
    <div class="reviews-header-center">
      <div class="google-reviews-pill">
        <svg class="google-g-svg" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
          <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1Z"/>
          <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z"/>
          <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62Z"/>
          <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53Z"/>
        </svg>
        <span>Verified Google Reviews</span>
        <span class="pill-sep" aria-hidden="true">&bull;</span>
        <strong><?= e(trim($ratingNumber)) ?></strong>
        <span class="pill-star" aria-hidden="true">&#9733;</span>
      </div>

      <h2>Client <em>Stories</em></h2>
      <p><?= e($settings['reviews_intro'] ?: 'झाँसी के सैकड़ों परिवारों ने हमें Google पर 5-स्टार दिए हैं।') ?></p>
    </div>

    <?php if ($reviewCount > 0): ?>
      <div class="reviews-viewport">
        <div class="review-track" id="review-track">
          <?php foreach ($reviewList as $i => $r):
            $name = (string)($r['name'] ?? 'Customer');
            $initial = strtoupper(substr(trim($name), 0, 1) ?: 'C');
            $color = $avatarColors[$i % count($avatarColors)];
            $timeAgo = trim((string)($r['time'] ?? '')) ?: 'Recently';
          ?>
            <article class="review-card <?= $i === 1 ? 'is-active' : '' ?>" data-review-index="<?= $i ?>">
              <div class="review-top">
                <span class="review-avatar" style="background:<?= e($color) ?>"><?= e($initial) ?></span>
                <div class="review-author">
                  <div class="review-name-row">
                    <b><?= e($name) ?></b>
                    <svg class="verified-blue-tick" viewBox="0 0 24 24" width="14" height="14" aria-label="Verified customer">
                      <circle cx="12" cy="12" r="10" fill="none" stroke="#3b82f6" stroke-width="1.8"/>
                      <path d="m8.5 12.2 2.3 2.3 4.7-5" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <small><?= e((string)($r['area'] ?? 'Jhansi')) ?></small>
                </div>
                <svg class="google-g-svg google-card-mark" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                  <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1Z"/>
                  <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z"/>
                  <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62Z"/>
                  <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53Z"/>
                </svg>
              </div>

              <div class="review-meta-row">
                <div class="review-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <span class="review-time"><?= e($timeAgo) ?></span>
              </div>

              <p class="review-quote">“<?= e((string)($r['text'] ?? '')) ?>”</p>

              <div class="verified">
                <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.8 12.2 2.2 2.2 4.2-4.6"/></svg>
                <span>Verified Customer &middot; Posted on Google</span>
              </div>
            </article>
          <?php endforeach ?>
        </div>
      </div>

      <?php if ($reviewCount > 1): ?>
        <div class="reviews-controls">
          <button type="button" class="reviews-arrow reviews-prev" aria-label="Previous reviews">&lsaquo;</button>
          <div class="reviews-dots" role="tablist" aria-label="Choose review slide">
            <?php foreach ($reviewList as $i => $r): ?>
              <button type="button"
                class="reviews-dot <?= $i === 1 ? 'is-active' : '' ?>"
                data-slide-to="<?= $i ?>"
                aria-label="Show review <?= $i + 1 ?>"
                aria-selected="<?= $i === 1 ? 'true' : 'false' ?>"></button>
            <?php endforeach ?>
          </div>
          <button type="button" class="reviews-arrow reviews-next" aria-label="Next reviews">&rsaquo;</button>
        </div>
      <?php endif ?>
    <?php endif ?>
  </div>
</section>
