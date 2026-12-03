<?php
declare(strict_types=1);

require_once __DIR__.'/app/config/config.php';
header('Cache-Control: no-store');
if(($_SERVER['REQUEST_METHOD']??'')!=='POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Please submit the contact form to send an enquiry.');
}
require_once __DIR__.'/app/helpers/functions.php';
require_once __DIR__.'/app/data/content.php';
require_once __DIR__.'/app/helpers/contact-form.php';

$source=contact_post_text('source')==='home'?'home':'contact';
$returnTo=$source==='home'?'/#booking-form':'/contact#booking-form';
contact_session_start($isHttps);
$fields=[];
foreach(['name','phone','service','message'] as $key) $fields[$key]=contact_post_text($key);
$requestKey=contact_post_text('request_key');
$validKey=preg_match('/\A[a-f0-9]{32}\z/',$requestKey)===1;
$token=contact_post_text('csrf');
$error=null;
if(!isset($_SESSION['contact_csrf']) || !hash_equals($_SESSION['contact_csrf'],$token) || !$validKey) {
    $error='Your form session expired. Please try again.';
} elseif(contact_post_text('website')!=='') {
    $error='Your enquiry could not be sent. Please try again.';
} else {
    $error=contact_request_error($fields,$source);
}

if($error===null) {
    try {
        if(save_contact_submission($requestKey,$fields,$source)) {
            $_SESSION['contact_result'][$source]=['saved'=>true,'whatsapp'=>contact_whatsapp_followup($fields,$settings)];
        } else {
            $error='This form already sent an enquiry. Review your details and send again to submit a new enquiry.';
            $validKey=false;
        }
    } catch(PDOException $exception) {
        error_log('Contact enquiry could not be saved: '.$exception->getCode());
        $error='We couldn’t save your enquiry. Please try again or call our team.';
    }
}
if($error!==null) {
    $_SESSION['contact_result'][$source]=[
        'error'=>$error,
        'fields'=>[
            'name'=>substr($fields['name'],0,480),
            'phone'=>substr($fields['phone'],0,32),
            'service'=>substr($fields['service'],0,800),
            'message'=>substr($fields['message'],0,12000),
        ],
        'request_key'=>$validKey?$requestKey:null,
    ];
}
session_write_close();
header('Location: '.$returnTo,true,303);
exit;
