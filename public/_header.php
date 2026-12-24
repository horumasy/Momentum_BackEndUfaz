<?php
$pageTitle=$pageTitle??APP_NAME; $displayName=$_SESSION['username']??'User';
$currentPage=basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#e8ebe4">
<title><?=e($pageTitle)?> · <?=e(APP_NAME)?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="momentum-app">
<header class="site-header">
  <a class="brand" href="index.php" aria-label="Momentum home"><span class="brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4.8 12.5 4.5 4.4L19.5 6.8"/></svg></span><span class="brand-word">momentum<span class="brand-dot">.</span></span></a>
  <nav class="main-nav" aria-label="Main navigation">
    <a class="nav-link <?=$currentPage==='index.php'?'active':''?>" href="index.php">Overview</a>
    <?php if(!is_demo_user()):?><a class="nav-link" href="task-form.php">Create task <span class="nav-plus">＋</span></a><?php endif;?>
    <a class="nav-link <?=$currentPage==='analytics.php'?'active':''?>" href="analytics.php">Statistics</a>
    <a class="nav-link <?=!empty($_GET['archived'])?'active':''?>" href="index.php?archived=1">Archive</a>
  </nav>
  <div class="header-account">
    <span class="header-avatar"><?=e(strtoupper(substr($displayName,0,1)))?></span>
    <span class="account-name"><?=e($displayName)?><small><?=is_demo_user()?'Sample preview':'Personal space'?></small></span>
    <?php if(is_demo_user()):?><a class="button button-primary header-action" href="register.php">Create account</a><?php else:?><a class="button button-quiet header-action" href="logout.php">Log out</a><?php endif;?>
  </div>
</header>
<main class="main-content">
<?php if(is_demo_user()):?><div class="demo-banner"><span>✦</span><div><b>You’re exploring the sample workspace.</b><small>This is a read-only preview. Create your own account to start building your streak.</small></div><a href="register.php">Create account <span>→</span></a></div><?php endif;?>
<?php if($m=flash('success')): ?><div class="alert success"><?=e($m)?></div><?php endif; ?>
<?php if($m=flash('error')): ?><div class="alert error"><?=e($m)?></div><?php endif; ?>
<div class="workspace-glass">
