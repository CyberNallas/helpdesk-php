
<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

$user = new Client(1, "Alice", "alice@email.com");

$technician = new Technician(2, "Thomas", "thomas@email.com", "Réseau");

assert($user instanceof User);
assert($technician instanceof User);

assert($user->getId() === 1);
assert($user->getName() === "Alice");
assert($user->getEmail() === "alice@email.com");
assert($user->getDisplayName() === "Alice");
assert($user->getRole() === "Client");

assert($technician->getId() === 2);
assert($technician->getName() === "Thomas");
assert($technician->getEmail() === "thomas@email.com");
assert($technician->getDisplayName() === "Thomas");
assert($technician->getRole() === "Technicien");
assert($technician->getSpeciality() === "Réseau");

$ticket = new Ticket(
    1,
    "Ordinateur en panne",
    "Mon ordinateur ne démarre plus",
    "Haute",
    "Ouvert",
    $user
);

assert($ticket->getCreator() === $user);
assert($ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);

assert($ticket->getAssignedTechnician() === $technician);

$comment1 = new Comment("Le problème est toujours présent.");
$comment2 = new Comment("Je vais vérifier votre ordinateur.");

$ticket->addComment($comment1);
$ticket->addComment($comment2);

assert(count($ticket->getComments()) === 2);
assert($ticket->getComments()[0] === $comment1);
assert($ticket->getComments()[1] === $comment2);

echo $user->getRole() . PHP_EOL;
echo $technician->getRole() . PHP_EOL;
echo "Tous les tests sont réussis !" . PHP_EOL;
