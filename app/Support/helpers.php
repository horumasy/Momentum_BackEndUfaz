<?php
declare(strict_types=1);
function e(mixed $v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $p): never { header('Location: '.$p); exit; }
function app_start(): void { if(session_status()!==PHP_SESSION_ACTIVE){ session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']); session_start(); } }
function csrf_token(): string { if(empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { if(!hash_equals($_SESSION['_csrf']??'',(string)($_POST['_csrf']??''))){http_response_code(419);exit('Session expired. Refresh the page and try again.');} }
function flash(string $k, ?string $v=null): ?string { if($v!==null){$_SESSION['_flash'][$k]=$v;return null;} $x=$_SESSION['_flash'][$k]??null;unset($_SESSION['_flash'][$k]);return $x; }
function valid_date(?string $v): bool { if($v===null||$v==='')return true;$d=DateTime::createFromFormat('!Y-m-d',$v);return $d&&$d->format('Y-m-d')===$v; }
function current_user_id(): int { return (int)($_SESSION['user_id']??0); }
function is_demo_user(): bool { return !empty($_SESSION['demo_mode']); }
function require_login(): void { if(!current_user_id()) redirect('login.php'); }
function require_writable_account(): void { require_login(); if(is_demo_user()){flash('error','Sample account is read-only. Create an account to manage your own tasks.');redirect('index.php');} }
