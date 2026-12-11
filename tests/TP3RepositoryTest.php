<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\InMemoryTicketRepository;

$repo = new InMemoryTicketRepository();
$user = new User(1, 'Alice', 'alice@example.com');

$t1 = new Ticket(1, 'PC ne démarre plus', 'Écran noir', 'haute', 'ouvert', $user);
$t2 = new Ticket(2, 'Problème réseau', 'Pas de Wi-Fi', 'moyenne', 'ouvert', $user);

$repo->save($t1);
$repo->save($t2);

echo "Total tickets : " . count($repo->findAll()) . "\n";
echo "Ticket #2 : " . $repo->findById(2)?->getTitle() . "\n";
echo "Suppression #2 : " . ($repo->delete(2) ? 'OK' : 'Échec') . "\n";
echo "Total restant : " . count($repo->findAll()) . "\n";