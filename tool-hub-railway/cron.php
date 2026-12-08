<?php
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
require __DIR__.'/bootstrap.php';
foreach(q("SELECT l.id,l.due,u.line_id,e.name FROM loans l JOIN users u ON u.id=l.user_id JOIN equipment e ON e.id=l.equipment_id WHERE l.status='borrowed' AND l.due<=DATE_ADD(CURDATE(),INTERVAL 1 DAY)") as $l){$kind=$l['due']<date('Y-m-d')?'overdue':'due';if(q('SELECT 1 FROM notices WHERE loan_id=? AND kind=?',[$l['id'],$kind])->fetchColumn())continue;if(lineSend($l['line_id'],'แจ้งเตือนคืน '.$l['name'].' กำหนด '.$l['due'].' '.($kind==='overdue'?'เกินกำหนดแล้ว':'ใกล้ครบกำหนด'))){q('INSERT IGNORE INTO notices(loan_id,kind) VALUES(?,?)',[$l['id'],$kind]);}}
