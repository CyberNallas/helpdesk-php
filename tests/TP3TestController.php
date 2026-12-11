<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));
$user = new User(1, 'Alice', 'alice@example.com');

echo "1-2. Liste initiale : " . count($controller->index()) . " ticket(s)\n";

$created = $controller->create('Écran noir', 'Le moniteur ne s\'allume plus', $user, 'haute');
echo "5. Ticket créé : #" . $created->getId() . " (" . $created->getStatus() . ")\n";

echo "1-2. Liste après création : " . count($controller->index()) . " ticket(s)\n";
echo "3. Détail #" . $created->getId() . " : " . $controller->show($created->getId())->getTitle() . "\n";

try {
    $controller->show(999);
} catch (TicketNotFoundException $e) {
    echo "4. Identifiant inexistant géré : " . $e->getMessage() . "\n";
}

$closed = $controller->close($created->getId());
echo "6-7. Ticket fermé : #" . $closed->getId() . " -> statut " . $closed->getStatus() . "\n";