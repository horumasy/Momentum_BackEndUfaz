<?php
declare(strict_types=1);
final class Status {
    public function __construct(private int $id, private string $title, private bool $isCompleted = false) {
    }
    public function getId(): int {
        return $this->id;
    }
    public function getTitle(): string {
        return $this->title;
    }
    public function isCompleted(): bool {
        return $this->isCompleted;
    }
}
