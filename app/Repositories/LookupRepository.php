<?php
declare(strict_types=1);
require_once __DIR__ . '/../Classes/Category.php'; require_once __DIR__ . '/../Classes/Priority.php'; require_once __DIR__ . '/../Classes/Status.php'; require_once __DIR__ . '/../Classes/Tag.php';
final class LookupRepository
{
    public function __construct(private PDO $pdo) {}
    public function categories(): array { return array_map(fn($r)=>new Category((int)$r['categoryID'],$r['categoryTitle']),$this->pdo->query('SELECT categoryID,categoryTitle FROM categories ORDER BY categoryTitle')->fetchAll()); }
    public function priorities(): array { return array_map(fn($r)=>new Priority((int)$r['priorityID'],$r['priorityTitle'],(int)$r['sortOrder']),$this->pdo->query('SELECT priorityID,priorityTitle,sortOrder FROM priorities ORDER BY sortOrder')->fetchAll()); }
    public function statuses(): array { return array_map(fn($r)=>new Status((int)$r['statusID'],$r['statusTitle'],(bool)$r['isCompleted']),$this->pdo->query('SELECT statusID,statusTitle,isCompleted FROM statuses ORDER BY sortOrder')->fetchAll()); }
    public function tags(): array { return array_map(fn($r)=>new Tag((int)$r['tagID'],$r['tagTitle']),$this->pdo->query('SELECT tagID,tagTitle FROM tags ORDER BY tagTitle')->fetchAll()); }
}
