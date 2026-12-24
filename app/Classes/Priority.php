<?php
declare(strict_types=1);
final class Priority {
    public function __construct(private int $id, private string $title, private int $weight = 0) {
    }
    public function getId(): int {
        return $this->id;
    }
    public function getTitle(): string {
        return $this->title;
    }
    public function getWeight(): int {
        return $this->weight;
    }
}
