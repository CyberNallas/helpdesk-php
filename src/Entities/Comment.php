<?php

namespace App\Entities;

use DateTimeImmutable;

class Comment
{
    private DateTimeImmutable $createdAt;

    public function __construct(
        private string $content,
        private int $ticketId
    ) {
        $this->createdAt = new DateTimeImmutable();
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getTicketId(): int
    {
        return $this->ticketId;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}