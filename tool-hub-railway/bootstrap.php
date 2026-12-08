<?php
declare(strict_types=1);
if(!is_file(__DIR__.'/config.php')) { http_response_code(503); exit('Copy config.example.php to config.php and configure database.'); }
$c=require __DIR__.'/config.php'; date_default_timezone_set($c['timezone']);
$db=new PDO($c['dsn'],$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
$db->exec("SET time_zone = '+07:00'");
function q($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function lineSend($id,$message){global $c;if(!$id||!$c['line_token']||!function_exists('curl_init'))return false;$h=curl_init('https://api.line.me/v2/bot/message/push');curl_setopt_array($h,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>8,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$c['line_token'],'Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode(['to'=>$id,'messages'=>[['type'=>'text','text'=>$message]]],JSON_UNESCAPED_UNICODE)]);curl_exec($h);$ok=curl_getinfo($h,CURLINFO_HTTP_CODE)===200;curl_close($h);return $ok;}
if(PHP_SAPI!=='cli'){session_set_cookie_params(['httponly'=>true,'secure'=>(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off') || ($_SERVER['HTTP_X_FORWARDED_PROTO']??'')==='https','samesite'=>'Lax']);session_start();$_SESSION['csrf']??=bin2hex(random_bytes(32));header('X-Content-Type-Options: nosniff');header('Referrer-Policy: same-origin');}
function csrf(){echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function photo($key){if(empty($_FILES[$key])||$_FILES[$key]['error']===UPLOAD_ERR_NO_FILE)return null;$f=$_FILES[$key];if($f['error']!==UPLOAD_ERR_OK||$f['size']>5000000)throw new Exception('รูปภาพต้องไม่เกิน 5 MB');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;if(!$ext||!getimagesize($f['tmp_name']))throw new Exception('รองรับ JPG PNG WEBP เท่านั้น');$n=bin2hex(random_bytes(24)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],__DIR__.'/storage/'.$n))throw new Exception('บันทึกรูปไม่ได้');return $n;}
