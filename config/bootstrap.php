<?php
declare(strict_types=1);
require_once __DIR__.'/config.php'; require_once __DIR__.'/../app/Support/helpers.php';
error_reporting(E_ALL); ini_set('display_errors',APP_DEBUG?'1':'0'); app_start();
require_once __DIR__.'/database.php';
require_once __DIR__.'/../app/Repositories/UserRepository.php';
require_once __DIR__.'/../app/Repositories/LookupRepository.php';
require_once __DIR__.'/../app/Repositories/TaskRepository.php';
require_once __DIR__.'/../app/Repositories/StatisticsRepository.php';
try{$pdo=Database::connection();}catch(PDOException $ex){error_log('Momentum DB: '.$ex->getMessage());http_response_code(503);exit(APP_DEBUG?'Database connection failed: '.e($ex->getMessage()):'Database unavailable. Check config/config.php.');}
$users=new UserRepository($pdo);
$tasks=new TaskRepository($pdo,current_user_id());
$lookups=new LookupRepository($pdo);
$stats=new StatisticsRepository($pdo,current_user_id());
