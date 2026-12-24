<?php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
require_writable_account();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('index.php');
verify_csrf();
$id=(int)($_POST['taskID']??0);
if($id>0){
    $tasks->delete($id);
    flash('success','Task permanently deleted.');
}
redirect('index.php');
