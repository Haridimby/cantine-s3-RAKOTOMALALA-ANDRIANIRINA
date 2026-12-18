<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Saisies.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Affiche la page unique. Utilisée par GET / et par les routes POST.
function afficherAccueil(?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    afficherAccueil();
});

// T1 + T2 : réservation avec contrôles R1 et R2 (R3 et R4 seront ajoutés par B).
Flight::route('POST /reserver', function () {
    $req = Flight::request()->data;
    $client   = (string)($req->client ?? '');
    $menu     = (string)($req->menu ?? '');
    $couverts = (string)($req->couverts ?? '');
    $debut    = (string)($req->date_debut ?? '');
    $fin      = (string)($req->date_fin ?? '');
    $dateJour = (string)($req->date_jour ?? '2026-03-02');

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $debut,
        'date_fin' => $fin,
    ];

    $pdo = Database::connexion();
    $menus = $pdo->query('SELECT code FROM menus')->fetchAll(PDO::FETCH_COLUMN);

    // Ordre imposé : R1, R2, puis R3, R4 (à ajouter quand B aura fini).
    $erreur = controlerR1($client, $couverts, $menu, $menus);

    if ($erreur === null) {
        $erreur = controlerR2($debut, $fin);
    }
    // if ($erreur === null) { $erreur = controlerR3(...); }
    // if ($erreur === null) { $erreur = controlerR4(...); }
    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)"
    );
    $stmt->execute([trim($client), $menu, (int)$couverts, $debut, $fin, $dateJour]);

    afficherAccueil('Réservation enregistrée.', 'succes', [], $dateJour);
});

Flight::start();
