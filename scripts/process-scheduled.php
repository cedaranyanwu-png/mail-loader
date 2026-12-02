<?php
declare(strict_types=1);
require dirname(__DIR__).'/config/bootstrap.php';
require dirname(__DIR__).'/vendor/autoload.php';
$pdo=db();
$rows=$pdo->query("SELECT id FROM campaigns WHERE status='scheduled' AND scheduled_at IS NOT NULL AND scheduled_at <= datetime('now','localtime') ORDER BY id LIMIT 10")->fetchAll();
foreach($rows as $row){
  $_GET['action']='send_campaign';
  $payload=json_encode(['id'=>(int)$row['id']]);
  $ch=curl_init(rtrim(envv('MAIL_LOADER_BASE_URL','http://127.0.0.1'),'/').'/api.php?action=send_campaign');
  curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$payload,CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-Mail-Loader-Cron: '.envv('CRON_TOKEN') ],CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>300]);
  $result=curl_exec($ch);curl_close($ch);
  echo $result.PHP_EOL;
}
