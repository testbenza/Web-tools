<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
for ($i=0;$i<30;$i++) {
 try { $c=require __DIR__.'/config.php'; $db=new PDO($c['dsn'],$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); break; }
 catch (PDOException $e) { if ($i===29) throw $e; sleep(2); }
}
foreach (explode(';',file_get_contents(__DIR__.'/schema.sql')) as $sql) {
 if (trim($sql)!=='') $db->exec(preg_replace('/CREATE TABLE /i','CREATE TABLE IF NOT EXISTS ',trim($sql),1));
}
