<?php
namespace App;

use App\Models\Reservation;
use DateTime;
use DateTimeImmutable;

class Regles
{
    //R3 : Le premier jour doit tomber au moins 2 jours après la date du jour.
    public static function verifierR3(string $dateDebut, string $dateJour){
        $dateJour2 = new DateTime($dateJour);
        $dateDebut2 = new DateTime($dateDebut);

        $dateMinimum = $dateJour2->modify('+2 days');

        if ($dateDebut2 < $dateMinimum) {
            return 'R3 : Le premier jour doit tomber au moins 2 jours après la date du jour.';
        }

        return null;
    }

    // R4: la capacite de 120 reservation est depassee.
    public static function verifierR4(Reservation $modeleReservations, string $dateDebut, string $dateFin, int $couvertsDemandes) {
        $jour = new DateTime($dateDebut);
        $dernierJour = new DateTime($dateFin);

        while ($jour <= $dernierJour) {
            $dateEnCours = $jour->format('Y-m-d');
            $couvertsDejaReserves = $modeleReservations->couvertsConfirmesPourJour($dateEnCours);

            if ($couvertsDejaReserves + $couvertsDemandes > 120) {
                return "R4: la capacite de 120 reservation est depassee.";
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}

function controlerR1(string $client, string $couverts, string $menu, array $menusValides): ?string
{
    //  === Partie R1 ====

    // Nom : 1 à 40 caractères après avoir enlevé les espaces du début et de la fin
    $nom = trim($client);
    $longueur = mb_strlen($nom);
    if ($longueur < 1 || $longueur > 40) {
        return "R1 : le nom du client doit compter de 1 à 40 caractères.";
    }

    // Couverts : uniquement des chiffres, entre 1 et 50
    $couverts = trim($couverts);
    if (!preg_match('/^[0-9]+$/', $couverts) || (int)$couverts < 1 || (int)$couverts > 50) {
        return "R1 : le nombre de couverts par jour doit être un entier de 1 à 50.";
    }

    // Menu : doit exister dans la table menus
    if (!in_array($menu, $menusValides, true)) {
        return "R1 : ce menu n'existe pas.";
    }

    return null; // tout est correct
}

function parserDate(string $texte): ?DateTimeImmutable
{
    $texte = trim($texte);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

    // PHP corrige les dates impossibles (2026-02-30 devient 2026-03-02).
    // On compare donc avec le texte d'origine pour les refuser.
    if ($date === false || $date->format('Y-m-d') !== $texte) {
        return null;
    }
    return $date;
}

function controlerR2(string $debut, string $fin): ?string
{
    $d = parserDate($debut);
    $f = parserDate($fin);

    if ($d === null || $f === null) {
        return "R2 : les dates doivent être au format AAAA-MM-JJ et exister.";
    }
    if ($f < $d) {
        return "R2 : la date de fin ne peut pas être avant la date de début.";
    }
    $nbJours = $d->diff($f)->days + 1; // premier et dernier jour compris
    if ($nbJours > 5) {
        return "R2 : la réservation ne peut pas dépasser 5 jours.";
    }
    return null;
}
