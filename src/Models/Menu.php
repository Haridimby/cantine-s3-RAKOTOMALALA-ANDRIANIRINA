<?php
namespace App\Models;

use App\Database;
use PDO;

class Menu
{
    public static function tous(): array
    {
        return Database::connexion()->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll();
    }

    public static function codes(): array
    {
        return Database::connexion()->query('SELECT code FROM menus')->fetchAll(PDO::FETCH_COLUMN);
    }
}