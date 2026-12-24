<?php declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('register.php');
verify_csrf();
$name=trim($_POST['username']??'');
$email=trim($_POST['email']??'');
$pass=(string)($_POST['password']??'');
$confirm=(string)($_POST['confirmPassword']??'');
if(mb_strlen($name)<2||mb_strlen($name)>50||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8||$pass!==$confirm){
    flash('error','Check your username, email and password. Passwords must be at least 8 characters and match.');
    redirect('register.php');
}
if($users->findByEmail($email)){
    flash('error','An account with this email already exists.');
    redirect('register.php');
}
try{
    $id=$users->create($name,$email,$pass);
    session_regenerate_id(true);
    $_SESSION['user_id']=$id;
    $_SESSION['username']=$name;
    unset($_SESSION['demo_mode']);
    $_SESSION['show_welcome']=true;
    $_SESSION['_csrf']=bin2hex(random_bytes(32));
    flash('success','Your account is ready. Welcome to Momentum!');
    redirect('index.php');
}
catch(Throwable $e){
    error_log('Registration failed: '.$e->getMessage());
    flash('error','Could not create your account. Please try again.');
    redirect('register.php');
}
