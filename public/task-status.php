<?php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
require_writable_account();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('index.php');
verify_csrf();
$id=(int)($_POST['taskID']??0);
$status=(int)($_POST['statusID']??0);
try{
    $s=$pdo->prepare('SELECT COUNT(*) FROM statuses WHERE statusID=:id');
    $s->execute([':id'=>$status]);
    if($id<1||!(int)$s->fetchColumn())throw new RuntimeException();
    $tasks->updateStatus($id,$status);
    flash('success','Task status updated.');
}
catch(Throwable $e){
    flash('error','Could not update task status.');
}
redirect('index.php');
