# Helpdesk PHP - Jour 3

## projet?
C'est un petit système de tickets d'assistance informatique en PHP, découpé en plusieurs dossiers pour que chaque partie ait un rôle clair[cite: 3, 5, 6].

## installation
- PHP 8 ou plus
- Composer

## Comment sont rangés les dossiers
- `src/Entities/` : les objets du projet (ex. `Ticket`, `User`)
- `src/Repositories/` : où les tickets sont enregistrés 
- `src/Services/` : les règles (ex. on ne peut pas fermer deux fois le même ticket)
- `src/Controllers/` : reçoit les demandes et appelle le service
- `src/Exceptions/` : les erreurs personnalisées (ex. ticket introuvable)
- `public/index.php` : le fichier principal pour tester un scénario complet
- `tests/` : les petits fichiers pour vérifier que tout marche[cite: 6, 7, 23]

## bash
composer install
composer dump-autoload
php public/index.php