<main class="login-shell">
<<<<<<< HEAD
    <section class="login-panel" aria-labelledby="login-title">
        <div class="login-form-wrap">
            <span class="login-lock"><?= dash_icon('lock') ?></span>
            <h2 id="login-title">Sign in</h2>
            <p>Use your administrator email and password.</p>
            <?php if(!$account): ?><div class="alert error" role="status">Administrator setup is required. Run <code>php database/create-admin.php</code> from the project folder.</div><?php endif ?>
            <?php if($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif ?>
            <form method="post" action="/login" class="login-form">
                <?php csrf_input() ?>
                <label class="field"><span>Email address</span><input name="email" type="email" autocomplete="username" required></label>
                <label class="field"><span>Password</span><span class="password-wrap">
                    <input name="password" type="password" id="login-password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" aria-controls="login-password" aria-pressed="false">Show</button>
                </span></label>
                <button class="btn primary wide" name="action" value="login">Sign in to dashboard</button>
=======
    <section class="login-story" aria-labelledby="login-story-title">
        <a class="admin-wordmark" href="/" aria-label="<?= e($settings['site_name']) ?> home">
            <strong>SHREEJI</strong><span>ENTERPRISES</span>
        </a>
        <div class="login-story-copy">
            <h1 id="login-story-title">Website studio</h1>
            <p>Manage the Shree Ji product catalog, website content and customer enquiries.</p>
        </div>
    </section>
    <section class="login-panel" aria-labelledby="login-title">
        <div class="login-form-wrap">
            <span class="login-lock"><?= dash_icon('lock') ?></span>
            <h2 id="login-title"><?= $account?'Sign in':'Create your admin account' ?></h2>
            <p><?= $account?'Use your administrator email and password.':'Use the private setup key from your website configuration.' ?></p>
            <?php if($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif ?>
            <form method="post" action="/login" class="login-form">
                <?php csrf_input() ?>
                <?php if(!$account): ?><label class="field"><span>Private setup key</span><input name="setup_key" type="password" required autocomplete="off"></label><?php endif ?>
                <label class="field"><span>Email address</span><input name="email" type="email" autocomplete="username" required></label>
                <label class="field"><span>Password</span><span class="password-wrap">
                    <input name="password" type="password" id="login-password" autocomplete="<?= $account?'current-password':'new-password' ?>" <?= !$account?'minlength="12" maxlength="72"':'' ?> required>
                    <button type="button" class="password-toggle" aria-controls="login-password" aria-pressed="false">Show</button>
                </span></label>
                <button class="btn primary wide" name="action" value="<?= $account?'login':'setup' ?>"><?= $account?'Sign in to dashboard':'Create account' ?></button>
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
            </form>
            <a class="back-store" href="/">Back to website</a>
        </div>
    </section>
</main>
