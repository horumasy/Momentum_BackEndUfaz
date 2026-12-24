<?php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
require_login();
$f=['categoryID'=>$_GET['categoryID']??'','priorityID'=>$_GET['priorityID']??'','statusID'=>$_GET['statusID']??'','dateFrom'=>$_GET['dateFrom']??'','dateTo'=>$_GET['dateTo']??''];
$list=$tasks->findFiltered($f);
?><!doctype html><html lang="en"><meta charset="utf-8"><title>Momentum report</title><style>body{font:14px Arial;margin:40px;color:#222}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ddd;padding:9px;text-align:left}h1{margin-bottom:4px}@media print{button{display:none}}</style><h1>Momentum — Task report</h1><p>Generated <?=e(date('Y-m-d H:i'))?> · <?=count($list)?> tasks</p><button onclick="window.print()">Print</button><table><thead><tr><th>Task</th><th>Category</th><th>Priority</th><th>Status</th><th>Due date</th><th>Progress</th><th>Tags</th></tr></thead><tbody><?php foreach($list as $t):?><tr><td><?=e($t->getTitle())?></td><td><?=e($t->getCategoryTitle())?></td><td><?=e($t->getPriorityTitle())?></td><td><?=e($t->getStatusTitle())?></td><td><?=e($t->getDueDate())?></td><td><?=$t->getProgress()?>%</td><td><?=e(implode(', ',$t->getTagTitles()))?></td></tr><?php endforeach;
?></tbody></table></html>
