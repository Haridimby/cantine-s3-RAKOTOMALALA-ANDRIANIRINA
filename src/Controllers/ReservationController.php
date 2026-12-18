<?php
namespace App\Controllers;

use App\Models\Menu;
use App\Models\Reservation;
use App\Regles;
use Flight;
use function App\controlerR1;
use function App\controlerR2;

class ReservationController
{
    public static function afficher(?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
    {
        Flight::render('accueil', [
            'reservations' => Reservation::toutes(),
            'menus' => Menu::tous(),
            'message' => $message,
            'type' => $type,
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
    }

    public static function accueil(): void
    {
        self::afficher();
    }

    public static function reserver(): void
    {
        $req = Flight::request()->data;
        $client   = (string)($req->client ?? '');
        $menu     = (string)($req->menu ?? '');
        $couverts = (string)($req->couverts ?? '');
        $debut    = (string)($req->date_debut ?? '');
        $fin      = (string)($req->date_fin ?? '');
        $dateJour = (string)($req->date_jour ?? '2026-12-18');

        $saisie = ['client' => $client, 'menu' => $menu, 'couverts' => $couverts,
                   'date_debut' => $debut, 'date_fin' => $fin];
        //  == controler  client  R1  === 
        $erreur = controlerR1($client, $couverts, $menu, Menu::codes());


        //  === controle de la  date R2 ===
        if ($erreur === null) {
            $erreur = controlerR2($debut, $fin);
        }
        if ($erreur === null) {
            $erreur = Regles::verifierR3($debut, $dateJour);
        }
        if ($erreur === null) {
            $erreur = Regles::verifierR4(
                new Reservation(),
                $debut,
                $fin,
                (int)$couverts
            );
        }
        
        if ($erreur !== null) {
            self::afficher($erreur, 'erreur', $saisie, $dateJour);
            return;
        }

        Reservation::creer(trim($client), $menu, (int)$couverts, $debut, $fin, 0, $dateJour);
        self::afficher('Réservation enregistrée.', 'succes', [], $dateJour);
    }
}   