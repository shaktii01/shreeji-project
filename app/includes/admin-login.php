<main class="login-shell">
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
            </form>
            <a class="back-store" href="/">Back to website</a>
        </div>
    </section>
</main>
