<?php

require_once __DIR__ . '/Database.php';

class ReparationModel
{
    private PDO $connexion;

    public function __construct()
    {
        $this->connexion = Database::getInstance()->getConnexion();
    }

    
    public function ajouter(
        string $plaqueImmatriculation,
        string $nomClient,
        int $heuresTravail,
        string $typeIntervention
    ): bool {
        $sql = "
            INSERT INTO reparations (
                plaque_immatriculation,
                nom_client,
                heures_travail,
                type_intervention
            )
            VALUES (
                :plaque_immatriculation,
                :nom_client,
                :heures_travail,
                :type_intervention
            )
        ";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            'plaque_immatriculation' => $plaqueImmatriculation,
            'nom_client' => $nomClient,
            'heures_travail' => $heuresTravail,
            'type_intervention' => $typeIntervention
        ]);
    }

    /*
     * Récupérer uniquement les réparations en attente.
     */
    public function recupererEnAttente(): array
    {
        $sql = "
            SELECT *
            FROM reparations
            WHERE statut = 'EN_ATTENTE'
            ORDER BY id ASC
        ";

        $requete = $this->connexion->query($sql);

        return $requete->fetchAll();
    }

    /*
     * Récupérer uniquement les réparations terminées.
     */
    public function recupererTerminees(): array
    {
        $sql = "
            SELECT *
            FROM reparations
            WHERE statut = 'TERMINEE'
            ORDER BY id ASC
        ";

        $requete = $this->connexion->query($sql);

        return $requete->fetchAll();
    }

    
    public function rechercherParId(int $id): array|false
    {
        $sql = "
            SELECT *
            FROM reparations
            WHERE id = :id
        ";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            'id' => $id
        ]);

        return $requete->fetch();
    }

    /*
     * Passer le statut d'une réparation à TERMINEE.
     */
    public function terminer(int $id): bool
    {
        $sql = "
            UPDATE reparations
            SET statut = 'TERMINEE'
            WHERE id = :id
        ";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            'id' => $id
        ]);
    }

    /*
     * Récupérer le type d'intervention le plus fréquent.
     */
    public function recupererInterventionPlusFrequente(): array|false
    {
        $sql = "
            SELECT
                type_intervention,
                COUNT(*) AS nombre
            FROM reparations
            GROUP BY type_intervention
            ORDER BY nombre DESC
            LIMIT 1
        ";

        $requete = $this->connexion->query($sql);

        return $requete->fetch();
    }
}