<?php
declare(strict_types=1);

function contact_session_start(bool $secure): void {
    ini_set('session.use_strict_mode','1');
    ini_set('session.use_only_cookies','1');
    session_name('shreeji_contact');
    session_set_cookie_params(['httponly'=>true,'secure'=>$secure,'samesite'=>'Lax','path'=>'/']);
    session_start();
}

function contact_form_state(string $source,bool $secure): array {
    contact_session_start($secure);
    $_SESSION['contact_csrf']??=bin2hex(random_bytes(32));
    $state=$_SESSION['contact_result'][$source]??[];
    unset($_SESSION['contact_result'][$source]);
    $state['csrf']=$_SESSION['contact_csrf'];
    $state['request_key']??=bin2hex(random_bytes(16));
    session_write_close();
    return $state;
}

function contact_service_options(string $source): array {
    $keys=['text_0a50be60b3be','text_57eff5cc44a5','text_d4495015598c','text_b20b8c6b94ed','text_c300b6ab9609','text_3a58d8d32175'];
    return [...array_map(static fn(string $key): string => cms_text($source,$key),$keys),'Other'];
}

function contact_post_text(string $key): string {
    return is_string($_POST[$key]??null)?trim($_POST[$key]):'';
}

function contact_request_error(array $fields,string $source): ?string {
    if(!preg_match('/\A[^\r\n]{1,120}\z/u',$fields['name'])) return 'Enter your name using up to 120 characters.';
    if(!preg_match('/\A\+?[0-9 ()-]{1,31}\z/',$fields['phone']) ||
        !preg_match('/\A[0-9]{8,15}\z/',preg_replace('/[^0-9]/','',$fields['phone']))) {
        return 'Enter a phone number with 8 to 15 digits.';
    }
    if(!preg_match('/\A[^\r\n]{1,200}\z/u',$fields['service']) || !in_array($fields['service'],contact_service_options($source),true)) {
        return 'Choose a service from the list.';
    }
    if(!preg_match('/\A.{0,3000}\z/us',$fields['message'])) return 'Keep your message to 3,000 characters or fewer.';
    return null;
}

function save_contact_submission(string $requestKey,array $fields,string $source): bool {
    $submission=[$fields['name'],$fields['phone'],$fields['service'],$fields['message'],$source];
    $query=db()->prepare('INSERT INTO contact_submissions (request_key,customer_name,phone,service,message,source,submitted_at)
        VALUES (?,?,?,?,?,?,UTC_TIMESTAMP()) ON DUPLICATE KEY UPDATE id=id');
    $query->execute([$requestKey,...$submission]);
    if($query->rowCount()===1) return true;

    $existing=db()->prepare('SELECT customer_name, phone, service, message, source FROM contact_submissions WHERE request_key=?');
    $existing->execute([$requestKey]);
    return $existing->fetch(PDO::FETCH_NUM)===$submission;
}

function contact_whatsapp_followup(array $fields,array $settings): string {
    if(preg_replace('/\D/','',(string)$settings['whatsapp'])==='') return '';
    $message=strtr($settings['booking_message'],[
        '{service}'=>$fields['service'],
        '{name}'=>$fields['name'],
        '{phone}'=>$fields['phone'],
        '{message}'=>$fields['message']!==''?$fields['message']:$settings['booking_fallback'],
    ]);
    return wa($message);
}
