<?php
$adminNavigation=[
    'Catalog'=>[
<<<<<<< HEAD
        ['/admin.php','Products','box',$productsPage && (!$editing || $editIndex!==null),count($products)],
=======
        ['/admin.php','Products','box',$productsPage && !$editing,count($products)],
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
        ['/admin.php?new=1','Add product','plus',$productsPage && $editing && $editIndex===null,null],
        ['/admin.php?section=import','Bulk import','upload',$importPage,null],
    ],
    'Website'=>[
        ['/admin.php?section=hero','Homepage hero','image',$heroPage,null],
        ['/admin.php?section=services','Services','grid',$servicesPage,null],
<<<<<<< HEAD
        ['/admin.php?section=areas','Service areas','pin',$areasPage,null],
        ['/admin.php?section=brands','Brands','tag',$brandsPage,null],
        ['/admin.php?section=amc','AMC plans','grid',$amcPage,null],
        ['/admin.php?section=testimonials','Testimonials','star',$testimonialsPage,null],
        ['/admin.php?section=faq','FAQs','help',$faqPage,null],
    ],
    'Contact'=>[
=======
        ['/admin.php?section=brands','Brands','tag',$brandsPage,null],
        ['/admin.php?section=areas','Service areas','pin',$areasPage,null],
        ['/admin.php?section=amc','AMC plans','grid',$amcPage,null],
        ['/admin.php?section=testimonials','Testimonials','star',$testimonialsPage,null],
        ['/admin.php?section=faq','FAQs','help',$faqPage,null],
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
        ['/admin.php?section=contact-info','Contact info','pin',$contactInfoPage,null],
        ['/admin.php?section=inquiries','Contact enquiries','inbox',$inboxPage,null],
    ],
];
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <a class="admin-wordmark" href="/admin.php" aria-label="Shree Ji Enterprises dashboard"><strong>SHREEJI</strong><span>ENTERPRISES</span></a>
        <button class="admin-nav-toggle" type="button" aria-expanded="false" aria-controls="admin-navigation"><?= dash_icon('menu') ?> Menu</button>
    </div>
    <nav id="admin-navigation" aria-label="Website management">
        <?php foreach($adminNavigation as $group=>$links): ?>
            <div class="nav-group">
                <p class="nav-caption"><?= e($group) ?></p>
                <?php foreach($links as [$url,$label,$icon,$active,$count]): ?>
                    <a href="<?= e($url) ?>" class="nav-link<?= $active?' active':'' ?>" <?= $active?'aria-current="page"':'' ?>>
                        <?= dash_icon($icon) ?><span><?= e($label) ?></span>
                        <?php if($count!==null): ?><span class="nav-count"><?= $count ?></span><?php endif ?>
                    </a>
                <?php endforeach ?>
            </div>
        <?php endforeach ?>
    </nav>
    <form class="sidebar-bottom" method="post" action="/admin.php">
        <?php csrf_input() ?>
        <button class="sign-out" name="action" value="logout"><?= dash_icon('logout') ?> <span>Sign out</span></button>
    </form>
</aside>
