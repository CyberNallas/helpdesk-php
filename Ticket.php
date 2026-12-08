<?php

class Ticket
{
    private string $title;
    private string $priority;
    private string $status;

    public function __construct(string $title, string $priority = 'normale', string $status = 'ouvert')
    {
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    public function changeTitle(string $title): void
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        $this->title = $title;
    }

    public function changePriority(string $priority): void
    {
        $priorities = ['basse', 'normale', 'haute', 'critique'];

        if (!in_array($priority, $priorities, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        $statuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $statuses, true)) {
            throw new InvalidArgumentException("État invalide.");
        }

        $this->status = $status;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
