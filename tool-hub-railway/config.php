<?php
return [
 'dsn'=>'mysql:host='.getenv('MYSQLHOST').';port='.(getenv('MYSQLPORT')?:'3306').';dbname='.getenv('MYSQLDATABASE').';charset=utf8mb4',
 'user'=>getenv('MYSQLUSER'), 'password'=>getenv('MYSQLPASSWORD'),
 'setup_key'=>getenv('SETUP_KEY')?:'CHANGE_NOT_CONFIGURED',
 'line_token'=>getenv('LINE_TOKEN')?:'', 'cron_key'=>getenv('CRON_KEY')?:'', 'timezone'=>'Asia/Bangkok'
];
