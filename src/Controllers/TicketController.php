<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Services\TicketService;
use Throwable;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {}

    /** @return array<int, Ticket> */
    public function index(): array
    {
        try {
            return $this->ticketService->getAllTickets();
        } catch (Throwable $e) {
            throw $e;
        }
    }

    public function show(int $id): Ticket
    {
        try {
            return $this->ticketService->getTicket($id);
        } catch (Throwable $e) {
            throw $e;
        }
    }

    public function create(
        string $title,
        string $description,
        User $creator,
        string $priority = 'moyenne'
    ): Ticket {
        try {
            return $this->ticketService->createTicket($title, $description, $creator, $priority);
        } catch (Throwable $e) {
            throw $e;
        }
    }

    public function close(int $id): Ticket
    {
        try {
            return $this->ticketService->closeTicket($id);
        } catch (Throwable $e) {
            throw $e;
        }
    }
}