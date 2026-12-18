<?php
namespace App\Models;

use PDO;

class Reservation {
    private PDO $pdo;   // connection aubase de donnee

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    // Calcule le nombre de couverts deja reserve et confirme pour un jour
    public function couvertsConfirmesPourJour(string $jour){
        $requete = $this->pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :dateFin
               AND date_fin >= :dateDebut"
        );
Regles
        // Les deux dates sont le meme jour
        $requete->execute([
            'dateFin' => $jour,
            'dateDebut' => $jour,
        ]);

        return $requete->fetchColumn();
    }
}
