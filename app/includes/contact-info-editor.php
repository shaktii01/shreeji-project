<?php
$contactInfo=contact_info_values($settings);
$contactInfoVersion=catalog_version($contactInfo);
if(($_POST['action']??'')==='save_contact_info') {
    $submitted=array_filter($_POST,'is_string');
    $contactInfo=array_replace($contactInfo,array_intersect_key($submitted,$contactInfo));
    $contactInfoVersion=$submitted['contact_info_version']??'';
}
?>
<div class="page-heading">
    <div><h1>Contact info</h1><p>Update the address and ways customers can reach your business.</p></div>
    <a class="btn secondary" href="/contact/" target="_blank" rel="noopener">View Contact page <?= dash_icon('arrow') ?></a>
</div>
<form method="post" action="/admin.php?section=contact-info">
    <?php csrf_input() ?>
    <input type="hidden" name="action" value="save_contact_info">
    <input type="hidden" name="contact_info_version" value="<?= e($contactInfoVersion) ?>">
    <div class="form-layout">
        <section class="panel form-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('pin') ?></span><h2>Business details</h2></div>
            <?php product_input('address',CONTACT_INFO_FIELDS['address'],$contactInfo,'Street, area, city and PIN code',true,true); ?>
            <?php product_input('phone',CONTACT_INFO_FIELDS['phone'],$contactInfo,'e.g. +91 98765 43210',true); ?>
            <?php product_input('whatsapp',CONTACT_INFO_FIELDS['whatsapp'],$contactInfo,'e.g. +91 98765 43210',true); ?>
            <p class="field-hint">Include the country code or enter a 10-digit Indian mobile number.</p>
        </section>
        <section class="panel form-panel">
            <div class="panel-heading"><span class="panel-icon"><?= dash_icon('arrow') ?></span><h2>Maps and social profiles</h2></div>
            <?php product_input('map_url',CONTACT_INFO_FIELDS['map_url'],$contactInfo,'https://maps.app.goo.gl/…'); ?>
            <p class="field-hint">Leave this blank to generate directions from your business address.</p>
            <?php product_input('facebook_url',CONTACT_INFO_FIELDS['facebook_url'],$contactInfo,'https://www.facebook.com/your-page'); ?>
            <?php product_input('instagram_url',CONTACT_INFO_FIELDS['instagram_url'],$contactInfo,'https://www.instagram.com/your-profile'); ?>
            <p class="field-hint">Social links appear on the site once you add them.</p>
        </section>
    </div>
    <div class="form-footer"><span>Changes go live when you save.</span><div><button type="submit" class="btn primary"><?= dash_icon('check') ?> Save contact info</button></div></div>
</form>
