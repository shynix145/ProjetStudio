<?php

declare (strict_types = 1);

namespace App\Models;

use PDO;

class Database{
    private static ?Database $instance = null;
    private PDO $connexion;

    private function __construct()
    {
        // Récupère les paramètres depuis config/database.php
        $config = require __DIR__ . '/../../config/database.php';

        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset={$config['charset']}";

        $this->connexion = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    public static function getInstance(): Database
    {
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnexion(): PDO
    {
        return $this->connexion;
    }
}
