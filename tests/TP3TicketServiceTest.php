<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$service = new TicketService(new InMemoryTicketRepository());
$user = new User(1, 'Alice', 'alice@example.com');

$ticket = $service->createTicket('Panne PC', 'Ne démarre plus', $user);
echo "Créé : #" . $ticket->getId() . " (" . $ticket->getStatus() . ")\n";

$service->closeTicket($ticket->getId());
echo "Après fermeture : " . $ticket->getStatus() . "\n";