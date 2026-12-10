<?php

use App\Contract\NotifiableInterface;

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->creator = $creator;
    }

    public function display(): void
    {
        echo $this->id . PHP_EOL;
        echo $this->title . PHP_EOL;
        echo $this->description . PHP_EOL;
        echo $this->priority . PHP_EOL;
        echo $this->status . PHP_EOL;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id
            . ' "' . $this->title . '"'
            . ' est actuellement ' . $this->status . '.';
    }

    public function changeTitle(string $newTitle): void
    {
        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        $this->priority = $newPriority;
    }

    public function changeStatus(string $newStatus): void
    {
        $this->status = $newStatus;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }
}