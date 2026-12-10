<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

$reflection = new ReflectionClass(User::class);
echo "User est une classe abstraite : " . ($reflection->isAbstract() ? "Oui" : "Non") . PHP_EOL;

$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

echo "Client est un User : " . ($client instanceof User ? "Oui" : "Non") . PHP_EOL;
echo "Technician est un User : " . ($technician instanceof User ? "Oui" : "Non") . PHP_EOL;

echo "Client : #" . $client->getId() . " - " . $client->getDisplayName() . " (" . $client->getEmail() . ") - Rôle : " . $client->getRole() . PHP_EOL;
echo "Technicien : #" . $technician->getId() . " - " . $technician->getDisplayName() . " (" . $technician->getEmail() . ") - Rôle : " . $technician->getRole() . " - Spécialité : " . $technician->getSpeciality() . PHP_EOL;

echo "Tests User / Client / Technician terminés !" . PHP_EOL;