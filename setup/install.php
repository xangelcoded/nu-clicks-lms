<?php
require_once __DIR__.'/../app/bootstrap.php';
$sql = file_get_contents(__DIR__.'/../database/nuclicks_production.sql');
$pdo = new PDO('mysql:host='.env_value('DB_HOST','127.0.0.1').';port='.env_value('DB_PORT','3306'), env_value('DB_USERNAME','root'), env_value('DB_PASSWORD',''), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$pdo->exec($sql);
echo 'NUCLICKS database installed. Open public/index.php.';
