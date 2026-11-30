<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/app/config/config.php';
require dirname(__DIR__).'/app/helpers/auth.php';
$passed=[];
function auth_check(bool $condition,string $label): void {
    global $passed;
    if(!$condition) throw new RuntimeException($label);
    $passed[]=$label;
}
admin_session_start(false);
try {
    $cookie=session_get_cookie_params();
    auth_check(session_name()==='shreeji_admin' && $cookie['httponly'] && $cookie['samesite']==='Strict','Admin session uses its own HttpOnly, SameSite cookie');
    $account=['email'=>'admin@example.test','password_hash'=>password_hash('SessionTest-472891',PASSWORD_DEFAULT)];
    auth_check(!admin_session_authenticated($account),'Anonymous sessions cannot authenticate');
    $before=session_id(); $csrf=$_SESSION['csrf'];
    admin_session_login($account);
    auth_check(session_id()!==$before,'Sign-in rotates the session ID');
    auth_check($_SESSION['csrf']!==$csrf,'Sign-in rotates the CSRF token');
    auth_check(admin_session_authenticated($account),'Valid authenticated sessions are accepted');
    $_SESSION['expires']=time()-1;
    auth_check(!admin_session_authenticated($account) && !isset($_SESSION['admin']),'Expired sessions lose administrator access');
    admin_session_login($account);
    $changed=$account; $changed['email']='changed@example.test';
    auth_check(!admin_session_authenticated($changed),'Changing the account email invalidates old sessions');
    admin_session_login($account);
    $changed=$account; $changed['password_hash']=password_hash('Replacement-472891',PASSWORD_DEFAULT);
    auth_check(!admin_session_authenticated($changed),'Changing the password invalidates old sessions');
    admin_session_login($account);
    auth_check(!admin_session_authenticated(null),'Removing an account invalidates its session');
    admin_session_login($account);
    $changed=$account; $changed['email']='';
    auth_check(!admin_session_authenticated($changed),'Password-only accounts cannot bypass email authentication');
} finally {
    admin_session_logout();
}
auth_check($_SESSION===[] && session_status()===PHP_SESSION_NONE,'Sign-out clears and destroys the session');
foreach($passed as $label) echo 'PASS: '.$label."\n";
