<?php $socialLinks=site_social_links(); ?>
<?php if($socialLinks): ?>
    <nav class="contact-social-links" aria-label="Social media">
        <?php foreach($socialLinks as $label=>$url): ?>
            <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?></a>
        <?php endforeach ?>
    </nav>
<?php endif ?>
