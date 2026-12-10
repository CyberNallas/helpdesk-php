<?php

use App\Contract\NotifiableInterface;

class Comment implements NotifiableInterface
{
    private string $content;
    private int $ticketId;

    public function __construct(string $content, int $ticketId)
    {
        $this->content = $content;
        $this->ticketId = $ticketId;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a ete ajoute au ticket #'
            . $this->ticketId . '.';
    }
}
