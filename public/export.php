<?php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
require_login();
$f=['categoryID'=>$_GET['categoryID']??'','priorityID'=>$_GET['priorityID']??'','statusID'=>$_GET['statusID']??'','dateFrom'=>$_GET['dateFrom']??'','dateTo'=>$_GET['dateTo']??''];
$list=$tasks->findFiltered($f);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="taskflow-export-'.date('Y-m-d').'.csv"');
$out=fopen('php://output','w');
fwrite($out,"\xEF\xBB\xBF");
fputcsv($out,['ID','Title','Description','Category','Priority','Status','Start date','Due date','Progress','Tags']);
foreach($list as $t)fputcsv($out,[$t->getId(),$t->getTitle(),$t->getDescription(),$t->getCategoryTitle(),$t->getPriorityTitle(),$t->getStatusTitle(),$t->getStartDate(),$t->getDueDate(),$t->getProgress(),implode(', ',$t->getTagTitles())]);
fclose($out);
