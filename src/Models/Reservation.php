<?php
namespace App\Models;

use App\Database;

class Reservation
{
    public static function toutes(): array
    {
        return Database::connexion()->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll();
    }

    public static function creer(string $client, string $menu, int $couverts, string $debut, string $fin, int $montant, string $dateJour): void
    {
        $stmt = Database::connexion()->prepare(
            "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, ?, 'confirmee', ?)"
        );
        $stmt->execute([$client, $menu, $couverts, $debut, $fin, $montant, $dateJour]);
    }
}
