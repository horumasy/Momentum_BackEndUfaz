<?php declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('login.php');
verify_csrf();
$u=$pdo->query("SELECT userID,username FROM users WHERE email='sample@taskflow.local' LIMIT 1")->fetch();
if(!$u){
    flash('error','Sample account is unavailable.');
    redirect('login.php');
}
session_regenerate_id(true);
$_SESSION['user_id']=(int)$u['userID'];
$_SESSION['username']='Sample User';
$_SESSION['demo_mode']=true;
$_SESSION['show_welcome']=true;
$_SESSION['_csrf']=bin2hex(random_bytes(32));
redirect('index.php');
