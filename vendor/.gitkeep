<?php

declare (strict_types = 1);

namespace App\Models;

use PDO;

class Database{
    private static ?Database $instance = null;
    private PDO $connexion;

    private function __construct()
    {
        $host = '127.0.0.1';
        $dbname = 'cours_mvc';
        $user = 'root';
        $pass = 'root';
        $charset = 'utf8mb4';
        $port = 8889;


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
