<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Service/TicketService.php';

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);

$client = new Client(1, "Lucas Martin", "lucas@email.com");
$tech = new Technician(2, "Karim Dupont", "karim@email.com", "Réseau");

$ticket = $service->createTicket(
    1,
    "Ordinateur lent",
    "Le PC met 10 minutes à démarrer",
    "moyenne",
    $client
);

echo "Ticket créé : #" . $ticket->getId() . " - " . $ticket->getTitle() . PHP_EOL;

$service->assignTicket($ticket->getId(), $tech);
echo "Technicien affecté : " . $ticket->getAssignedTechnician()->getName() . PHP_EOL;

$service->addComment($ticket->getId(), "Vérification en cours.");
echo "Nombre de commentaires : " . count($ticket->getComments()) . PHP_EOL;

$service->closeTicket($ticket->getId());
echo "Statut après fermeture : " . $ticket->getStatus() . PHP_EOL;