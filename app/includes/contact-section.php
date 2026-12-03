<?php
$contactFields=$contactForm['fields']??[];
$contactTitleTag=$pageKey==='contact'?'h1':'h2';
$bookingTitleTag=$pageKey==='contact'?'h2':'h3';
?>
<section class="contact-section section" id="free-demo">
    <div class="container contact-layout">
        <div class="contact-copy">
            <span class="eyebrow"><?= e(cms_text($pageKey,'text_90bc80da668d')) ?></span>
            <<?= $contactTitleTag ?> class="contact-title"><?= e($settings['contact_title']) ?></<?= $contactTitleTag ?>>
            <p><?= e($settings['contact_intro']) ?></p>
            <div class="contact-details">
                <div class="contact-detail"><span>☎</span><div><small><?= e(cms_text($pageKey,'text_2da453099c53')) ?></small><a href="<?= e(site_phone_url()) ?>"><?= e(site_phone()) ?></a></div></div>
                <div class="contact-detail"><span>◷</span><div><small><?= e(cms_text($pageKey,'text_2f49f1bf037e')) ?></small><b><?= e($settings['hours']) ?></b></div></div>
                <div class="contact-detail"><span>⌖</span><div><small><?= e(cms_text($pageKey,'text_b6a655d1d08f')) ?></small><a href="<?= e(site_map_url()) ?>" target="_blank" rel="noopener noreferrer"><?= e($settings['address']) ?></a></div></div>
            </div>
            <?php require __DIR__.'/contact-social-links.php'; ?>
        </div>
        <div class="contact-card" id="contact">
            <div class="contact-card-heading">
                <span><?= e(cms_text($pageKey,'text_086e9efe466b')) ?></span>
                <<?= $bookingTitleTag ?> class="booking-title"><?= e(cms_text($pageKey,'text_9f691d238a89')) ?></<?= $bookingTitleTag ?>>
                <p>Send your details so our team can help with your request.</p>
            </div>
            <form class="contact-form" id="booking-form" method="post" action="/contact-submit.php">
                <?php if(!empty($contactForm['saved'])): ?>
                    <div class="contact-result contact-result-success" role="status">
                        <strong>Your enquiry was sent.</strong>
                        <?php if($contactForm['whatsapp']!==''): ?>
                            <a href="<?= e($contactForm['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">Continue on WhatsApp ↗</a>
                        <?php endif ?>
                    </div>
                <?php elseif(isset($contactForm['error'])): ?>
                    <div class="contact-result contact-result-error" role="alert"><?= e($contactForm['error']) ?></div>
                <?php endif ?>
                <input type="hidden" name="csrf" value="<?= e($contactForm['csrf']) ?>">
                <input type="hidden" name="request_key" value="<?= e($contactForm['request_key']) ?>">
                <input type="hidden" name="source" value="<?= e($pageKey) ?>">
                <div hidden><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="form-row">
                    <label><?= e(cms_text($pageKey,'text_2c6b2e253c01')) ?>
                        <input required name="name" maxlength="120" value="<?= e($contactFields['name']??'') ?>" placeholder="<?= e(cms_text($pageKey,'placeholder_9ef01f4f20b7')) ?>" autocomplete="name">
                    </label>
                    <label><?= e(cms_text($pageKey,'text_306f1bb20677')) ?>
                        <input required name="phone" type="tel" maxlength="32" value="<?= e($contactFields['phone']??'') ?>" placeholder="<?= e(cms_text($pageKey,'placeholder_b8afcd29c682')) ?>" autocomplete="tel">
                    </label>
                </div>
                <label><?= e(cms_text($pageKey,'text_80b5925dc9ed')) ?>
                    <select required name="service">
                        <?php foreach(contact_service_options($pageKey) as $option): ?>
                            <option value="<?= e($option) ?>" <?= ($contactFields['service']??null)===$option?'selected':'' ?>><?= e($option) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label><?= e(cms_text($pageKey,'text_e87784a6471e')) ?>
                    <textarea name="message" rows="3" maxlength="3000" placeholder="<?= e(cms_text($pageKey,'placeholder_3cb8dadddf3a')) ?>"><?= e($contactFields['message']??'') ?></textarea>
                </label>
                <button class="button button-gold form-submit" type="submit">Send enquiry</button>
                <p class="form-note">We’ll use your contact details to respond to this enquiry.</p>
            </form>
        </div>
    </div>
</section>
