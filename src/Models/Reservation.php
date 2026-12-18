<?php

namespace App\Models;

use App\Database;
use PDO;

class Reservation
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connexion();
    }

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

    // Calcule le nombre de couverts deja reserve et confirme pour un jour
    public function couvertsConfirmesPourJour(string $jour): int
    {
        $requete = $this->pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :dateFin
               AND date_fin >= :dateDebut"
        );
        $requete->execute([
            'dateFin' => $jour,
            'dateDebut' => $jour,
        ]);
        return (int)$requete->fetchColumn();
    }
}
