<?php
declare(strict_types=1);
final class Tag { public function __construct(private int $id, private string $title) {} public function getId(): int { return $this->id; } public function getTitle(): string { return $this->title; } }
