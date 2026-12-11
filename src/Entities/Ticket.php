<?php

namespace App\Entities;

use DateTimeImmutable;
use RuntimeException;

class Ticket
{
    private string $status = "ouvert";
    private ?Technician $technician = null;
    private DateTimeImmutable $createdAt;
    /** @var Comment[] */
    private array $comments = [];

    public function __construct(
        private int $id,
        private string $title,
        private string $description,
        private string $priority,
        string $status = "ouvert",
        private ?User $creator = null
    ) {
        $this->status = $status;
        $this->createdAt = new DateTimeImmutable();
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

    public function getCreator(): ?User
    {
        return $this->creator;
    }

    public function getTechnician(): ?Technician
    {
        return $this->technician;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    /** @return Comment[] */
    public function getComments(): array
    {
        return $this->comments;
    }

    public function assignTo(Technician $technician): void
    {
        if ($this->status === "ferme") {
            throw new RuntimeException("Impossible d'assigner un ticket fermé.");
        }

        $this->technician = $technician;
        $this->status = "en_cours";
    }

    public function close(): void
    {
        $this->status = "ferme";
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }
}