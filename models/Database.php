<?php

class Database
{
    private static ?Database $instance = null;

    private PDO $connexion;

    /*
     * Constructeur privé :
     * on empêche la création avec new Database().
     */
    private function __construct()
    {
        $host = '127.0.0.1';
        $port = '5432';
        $dbname = 'garage_reparations';
        $user = 'postgres';
        $password = 'Admin123';

        try {
            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

            $this->connexion = new PDO(
                $dsn,
                $user,
                $password
            );

            $this->connexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->connexion->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );
        } catch (PDOException $e) {
            die(
                "Erreur de connexion à la base de données : "
                . $e->getMessage()
            );
        }
    }

    /*
     * Retourne l'unique instance de Database.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    /*
     * Retourne la connexion PDO.
     */
    public function getConnexion(): PDO
    {
        return $this->connexion;
    }

    
}

