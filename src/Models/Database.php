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
        require __DIR__ . '/../../config/database.php';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

        $this->connexion = new PDO($dsn, $user, $pass, [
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
