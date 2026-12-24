<?php
declare(strict_types=1);
final class Task
{
    public function __construct(
        private ?int $id, private string $title, private ?string $description,
        private string $startDate, private ?string $dueDate, private int $categoryId,
        private int $statusId, private int $priorityId, private int $progress = 0,
        private array $tagIds = [], private array $tagTitles = [],
        private ?string $categoryTitle = null, private ?string $statusTitle = null,
        private ?string $priorityTitle = null, private bool $archived = false
    ) {}
    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): ?string { return $this->description; }
    public function getStartDate(): string { return $this->startDate; }
    public function getDueDate(): ?string { return $this->dueDate; }
    public function getCategoryId(): int { return $this->categoryId; }
    public function getStatusId(): int { return $this->statusId; }
    public function getPriorityId(): int { return $this->priorityId; }
    public function getProgress(): int { return $this->progress; }
    public function getTagIds(): array { return $this->tagIds; }
    public function getTagTitles(): array { return $this->tagTitles; }
    public function getCategoryTitle(): ?string { return $this->categoryTitle; }
    public function getStatusTitle(): ?string { return $this->statusTitle; }
    public function getPriorityTitle(): ?string { return $this->priorityTitle; }
    public function isArchived(): bool { return $this->archived; }
    public function isCompleted(): bool { return $this->statusId === 3; }
    public function isOverdue(): bool { return !$this->archived && !$this->isCompleted() && $this->dueDate !== null && $this->dueDate < date('Y-m-d'); }
    public function isUpcoming(int $days = 3): bool { return !$this->archived && !$this->isCompleted() && $this->dueDate !== null && $this->dueDate >= date('Y-m-d') && $this->dueDate <= date('Y-m-d', strtotime('+' . $days . ' days')); }
}
