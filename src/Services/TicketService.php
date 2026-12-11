<?php

namespace App\Services;

use App\Entities\Comment;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    private int $nextId = 1;

    public function __construct(
        private TicketRepositoryInterface $repository
    ) {}

    public function createTicket(
        string $title,
        string $description,
        User $creator,
        string $priority = 'moyenne',
        ?int $id = null
    ): Ticket {
        if (trim($title) === '') {
            throw new InvalidArgumentException("Le titre du ticket est obligatoire.");
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException("La description du ticket est obligatoire.");
        }

        $ticketId = $id ?? $this->nextId++;
        if ($ticketId >= $this->nextId) {
            $this->nextId = $ticketId + 1;
        }

        $ticket = new Ticket(
            $ticketId,
            trim($title),
            trim($description),
            $priority,
            'ouvert',
            $creator
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);
        if ($ticket === null) {
            throw new TicketNotFoundException("Ticket #$id introuvable.");
        }

        return $ticket;
    }

    /** @return array<int, Ticket> */
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new RuntimeException("Le ticket #$id est déjà fermé.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }

    public function assignTicket(int $ticketId, Technician $technician): Ticket
    {
        $ticket = $this->getTicket($ticketId);

        if ($ticket->getStatus() === 'ferme') {
            throw new RuntimeException("Impossible d'assigner un ticket déjà fermé.");
        }

        $ticket->assignTo($technician);

        return $this->repository->save($ticket);
    }

    public function addComment(int $ticketId, string $content): Comment
    {
        $ticket = $this->getTicket($ticketId);

        if (trim($content) === '') {
            throw new InvalidArgumentException("Le commentaire ne peut pas être vide.");
        }

        $comment = new Comment(trim($content), $ticket->getId());
        $ticket->addComment($comment);
        $this->repository->save($ticket);

        return $comment;
    }
}