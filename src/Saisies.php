<?php

function controlerR1(string $client, string $couverts, string $menu, array $menusValides): ?string
{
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

