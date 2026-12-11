<?php

namespace App\Repositories;

use App\Entities\Ticket;

interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;

    /** @return array<int, Ticket> */
    public function findAll(): array;

    public function delete(int $id): bool;
}