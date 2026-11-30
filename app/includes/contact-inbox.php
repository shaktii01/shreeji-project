<?php
$inboxUrl='/admin.php?section=inquiries';
$pageSize=25;
$enquiries=[];
$inboxError=false;
try {
    $total=(int)db()->query('SELECT COUNT(*) FROM contact_submissions')->fetchColumn();
    $lastPage=max(1,(int)ceil($total/$pageSize));
    $requestedPage=filter_var($_GET['page']??1,FILTER_VALIDATE_INT);
    $currentPage=min($lastPage,max(1,$requestedPage?:1));
    $query=db()->prepare('SELECT customer_name, phone, service, message, source, submitted_at
        FROM contact_submissions ORDER BY id DESC LIMIT ? OFFSET ?');
    $query->bindValue(1,$pageSize,PDO::PARAM_INT);
    $query->bindValue(2,($currentPage-1)*$pageSize,PDO::PARAM_INT);
    $query->execute();
    $enquiries=$query->fetchAll();
} catch(PDOException $exception) {
    error_log('Contact enquiries could not be loaded: '.$exception->getCode());
    $inboxError=true;
}
?>
<div class="page-heading">
    <div><h1>Contact enquiries</h1><p>Submissions from the homepage and Contact page, newest first.</p></div>
</div>
<?php if($inboxError): ?>
    <div class="alert error" role="alert">The inbox could not be loaded. Check the database connection and confirm the database installer has run.</div>
<?php else: ?>
    <section class="panel catalog-panel">
        <div class="catalog-heading"><h2>Inbox <span class="count-pill"><?= $total ?></span></h2></div>
        <?php if(!$enquiries): ?>
            <div class="empty-state"><h3>No enquiries yet</h3><p>New contact form submissions will appear here.</p></div>
        <?php else: ?>
            <ul class="contact-inbox-list">
                <?php foreach($enquiries as $enquiry): ?>
                    <?php
                    $timestamp=new DateTimeImmutable($enquiry['submitted_at'],new DateTimeZone('UTC'));
                    $displayTime=$timestamp->setTimezone(new DateTimeZone(date_default_timezone_get()));
                    $phoneLink=preg_replace('/[^0-9+]/','',$enquiry['phone']);
                    ?>
                    <li class="contact-inbox-item">
                        <div class="enquiry-heading">
                            <h3><?= e($enquiry['customer_name']) ?></h3>
                            <time datetime="<?= e($timestamp->format(DATE_ATOM)) ?>"><?= e($displayTime->format('j M Y, g:i a')) ?></time>
                        </div>
                        <dl class="enquiry-details">
                            <div><dt>Phone</dt><dd><a href="tel:<?= e($phoneLink) ?>"><?= e($enquiry['phone']) ?></a></dd></div>
                            <div><dt>Service</dt><dd><?= e($enquiry['service']) ?></dd></div>
                            <div><dt>Submitted from</dt><dd><?= $enquiry['source']==='home'?'Homepage':'Contact page' ?></dd></div>
                        </dl>
                        <?php if($enquiry['message']!==''): ?><p class="enquiry-message"><?= e($enquiry['message']) ?></p><?php endif ?>
                    </li>
                <?php endforeach ?>
            </ul>
            <?php if($lastPage>1): ?>
                <nav class="enquiry-pages" aria-label="Enquiry pages">
                    <?php if($currentPage>1): ?><a class="btn secondary" href="<?= e($inboxUrl.'&page='.($currentPage-1)) ?>">Previous</a><?php endif ?>
                    <span>Page <?= $currentPage ?> of <?= $lastPage ?></span>
                    <?php if($currentPage<$lastPage): ?><a class="btn secondary" href="<?= e($inboxUrl.'&page='.($currentPage+1)) ?>">Next</a><?php endif ?>
                </nav>
            <?php endif ?>
        <?php endif ?>
    </section>
<?php endif ?>
