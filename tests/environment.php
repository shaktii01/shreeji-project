<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/app/config/config.php';
require dirname(__DIR__).'/app/helpers/database.php';
function environment_check(bool $condition,string $label): void {
    if(!$condition) throw new RuntimeException($label);
    echo 'PASS: '.$label."\n";
}
$values=parse_environment(<<<'ENV'
# Whole-line comment
DB_NAME=shreeji
DB_PASSWORD=""
SINGLE='literal # value = preserved'
DOUBLE="line one\nline two\t\"quoted\"" # comment
COMMENT=value # inline comment
export EXPORTED=present
ENV);
environment_check($values['DB_NAME']==='shreeji' && $values['DB_PASSWORD']==='','Database name and empty XAMPP password parse');
environment_check($values['SINGLE']==='literal # value = preserved','Quoted comments and equals signs remain literal');
environment_check($values['DOUBLE']==="line one\nline two\t\"quoted\"",'Double-quoted escapes parse');
environment_check($values['COMMENT']==='value' && $values['EXPORTED']==='present','Comments and export syntax parse');
foreach(['BROKEN LINE','KEY="unclosed'] as $input) {
    $rejected=false;
    try { parse_environment($input); } catch(RuntimeException $error) { $rejected=true; }
    environment_check($rejected,'Malformed environment configuration rejected');
}
putenv('CMS_ENV_TEST_INTEGER=123');
environment_check(environment_integer('CMS_ENV_TEST_INTEGER',10,1,200)===123,'Numeric environment values are connected');
putenv('CMS_ENV_TEST_INTEGER=invalid');
$rejected=false;
try { environment_integer('CMS_ENV_TEST_INTEGER',10,1,200); } catch(RuntimeException $error) { $rejected=true; }
environment_check($rejected,'Invalid numeric settings rejected');
putenv('CMS_ENV_TEST_INTEGER');
environment_check(database_config()['name']===environment_value('DB_NAME'),'Database configuration uses loaded environment');
environment_check(date_default_timezone_get()===environment_value('APP_TIMEZONE','Asia/Kolkata'),'Application timezone uses environment');
environment_check(ADMIN_SESSION_LIFETIME===environment_integer('ADMIN_SESSION_LIFETIME',3600,300,86400),'Admin session setting uses environment');
environment_check(UPLOAD_MAX_BYTES===environment_integer('UPLOAD_MAX_BYTES',6000000,1024,50000000),'Upload limit uses environment');
