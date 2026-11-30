<?php
declare(strict_types=1);

function admin_session_start(bool $secure): void {
    ini_set('session.use_strict_mode','1');
    ini_set('session.use_only_cookies','1');
    ini_set('session.gc_maxlifetime',(string)ADMIN_SESSION_LIFETIME);
    session_name('shreeji_admin');
    session_set_cookie_params(['httponly'=>true,'secure'=>$secure,'samesite'=>'Strict','path'=>'/']);
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function admin_account_fingerprint(array $account): string {
    return hash('sha256',strtolower((string)$account['email'])."\0".(string)$account['password_hash']);
}

function admin_session_authenticated(?array $account): bool {
    $valid=$account!==null && trim((string)($account['email']??''))!==''
        && is_string($_SESSION['admin']??null)
        && hash_equals(admin_account_fingerprint($account),$_SESSION['admin'])
        && (int)($_SESSION['expires']??0)>time();
    if ($valid) $_SESSION['expires']=time()+ADMIN_SESSION_LIFETIME;
    else unset($_SESSION['admin'],$_SESSION['expires']);
    return $valid;
}

function admin_session_login(array $account): void {
    session_regenerate_id(true);
    $_SESSION=[
        'admin'=>admin_account_fingerprint($account),
        'expires'=>time()+ADMIN_SESSION_LIFETIME,
        'csrf'=>bin2hex(random_bytes(32)),
    ];
}

function admin_session_logout(): void {
    $_SESSION=[];
    $cookie=session_get_cookie_params();
    setcookie(session_name(),'',[
        'expires'=>time()-42000,'path'=>$cookie['path'],'domain'=>$cookie['domain'],
        'secure'=>$cookie['secure'],'httponly'=>true,'samesite'=>'Strict',
    ]);
    session_destroy();
}
