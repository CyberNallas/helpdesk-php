<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

$user = new Client(1, "Alice", "alice@email.com");
$technician = new Technician(2, "Thomas", "thomas@email.com", "Réseau");

echo "Client est un User : " . ($user instanceof User ? "Oui" : "Non") . PHP_EOL;
echo "Technician est un User : " . ($technician instanceof User ? "Oui" : "Non") . PHP_EOL;

echo "ID client : " . $user->getId() . PHP_EOL;
echo "Nom client : " . $user->getName() . PHP_EOL;
echo "Email client : " . $user->getEmail() . PHP_EOL;
echo "Nom affiché client : " . $user->getDisplayName() . PHP_EOL;
echo "Rôle client : " . $user->getRole() . PHP_EOL;

echo "ID technicien : " . $technician->getId() . PHP_EOL;
echo "Nom technicien : " . $technician->getName() . PHP_EOL;
echo "Email technicien : " . $technician->getEmail() . PHP_EOL;
echo "Nom affiché technicien : " . $technician->getDisplayName() . PHP_EOL;
echo "Rôle technicien : " . $technician->getRole() . PHP_EOL;
echo "Spécialité technicien : " . $technician->getSpeciality() . PHP_EOL;

$ticket = new Ticket(
    1,
    "Ordinateur en panne",
    "Mon ordinateur ne démarre plus",
    "Haute",
    "Ouvert",
    $user
);

echo "Créateur du ticket : " . $ticket->getCreator()->getName() . PHP_EOL;
echo "Technicien avant affectation : " . ($ticket->getAssignedTechnician() === null ? "Aucun" : $ticket->getAssignedTechnician()->getName()) . PHP_EOL;

$ticket->assignTo($technician);

echo "Technicien après affectation : " . ($ticket->getAssignedTechnician()?->getName() ?? "Aucun") . PHP_EOL;

$comment1 = new Comment("Le problème est toujours présent.", $ticket->getId());
$comment2 = new Comment("Je vais vérifier votre ordinateur.", $ticket->getId());

$ticket->addComment($comment1);
$ticket->addComment($comment2);

echo "Nombre de commentaires : " . count($ticket->getComments()) . PHP_EOL;
foreach ($ticket->getComments() as $comment) {
    echo "Commentaire : " . $comment->getContent() . PHP_EOL;
}

echo "Tous les tests sont terminés !" . PHP_EOL;