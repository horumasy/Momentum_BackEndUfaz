<?php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
require_writable_account();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('index.php');
verify_csrf();
$id=(int)($_POST['taskID']??0);
$archived=(bool)($_POST['archived']??false);
if($id>0){
    $tasks->setArchived($id,$archived);
    flash('success',$archived?'Task moved to archive.':'Task restored from archive.');
}
redirect('index.php');
