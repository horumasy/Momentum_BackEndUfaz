<?php declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('login.php');
verify_csrf();
$email=trim($_POST['email']??'');
$password=(string)($_POST['password']??'');
$user=$users->findByEmail($email);
if(!$user||!password_verify($password,$user['passwordHash'])){
    flash('error','Incorrect email or password.');
    redirect('login.php');
}
session_regenerate_id(true);
$_SESSION['user_id']=(int)$user['userID'];
$_SESSION['username']=$user['username'];
unset($_SESSION['demo_mode']);
$_SESSION['show_welcome']=true;
$_SESSION['_csrf']=bin2hex(random_bytes(32));
redirect('index.php');
