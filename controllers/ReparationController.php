<?php

require_once __DIR__ . '/../models/ReparationModel.php';

class ReparationController
{
    private ReparationModel $reparationModel;

  
    private array $tarifs = [
        'DIAGNOSTIC' => 10000,
        'MECANIQUE' => 25000,
        'CARROSSERIE' => 35000
    ];

    public function __construct()
    {
        $this->reparationModel = new ReparationModel();
    }

   
    public function ajouterReparation(array $donnees): array
    {
        $plaqueImmatriculation = strtoupper(
            trim($donnees['plaque_immatriculation'] ?? '')
        );

        $nomClient = trim(
            $donnees['nom_client'] ?? ''
        );

        $heuresTravail = (int) (
            $donnees['heures_travail'] ?? 0
        );

        $typeIntervention = strtoupper(
            trim($donnees['type_intervention'] ?? '')
        );

       
        if ($plaqueImmatriculation === '') {
            return [
                'succes' => false,
                'message' => "La plaque d'immatriculation est obligatoire."
            ];
        }

        
        if ($nomClient === '') {
            return [
                'succes' => false,
                'message' => 'Le nom du client est obligatoire.'
            ];
        }

       
        if ($heuresTravail <= 0) {
            return [
                'succes' => false,
                'message' => 'Le nombre d’heures doit être supérieur à 0.'
            ];
        }

       
        if (!array_key_exists($typeIntervention, $this->tarifs)) {
            return [
                'succes' => false,
                'message' => "Le type d'intervention est invalide."
            ];
        }

        $ajoutEffectue = $this->reparationModel->ajouter(
            $plaqueImmatriculation,
            $nomClient,
            $heuresTravail,
            $typeIntervention
        );

        if ($ajoutEffectue) {
            return [
                'succes' => true,
                'message' => 'Le véhicule a été enregistré avec succès.'
            ];
        }

        return [
            'succes' => false,
            'message' => "Une erreur est survenue pendant l'enregistrement."
        ];
    }

    public function listerReparationsEnAttente(): array
    {
        return $this->reparationModel->recupererEnAttente();
    }

    
    public function terminerReparation(int $id): array
    {
        if ($id <= 0) {
            return [
                'succes' => false,
                'message' => 'Identifiant invalide.'
            ];
        }

        
        $reparation = $this->reparationModel->rechercherParId($id);

        if ($reparation === false) {
            return [
                'succes' => false,
                'message' => "La réparation n'existe pas."
            ];
        }

        
        if ($reparation['statut'] === 'TERMINEE') {
            return [
                'succes' => false,
                'message' => 'Cette réparation est déjà terminée.'
            ];
        }

        $modificationEffectuee =
            $this->reparationModel->terminer($id);

        if ($modificationEffectuee) {
            return [
                'succes' => true,
                'message' => 'La réparation a été clôturée avec succès.'
            ];
        }

        return [
            'succes' => false,
            'message' => 'Impossible de clôturer la réparation.'
        ];
    }

    
    public function calculerChiffreAffaires(): int
    {
        $reparationsTerminees =
            $this->reparationModel->recupererTerminees();

        $chiffreAffaires = 0;

        foreach ($reparationsTerminees as $reparation) {
            $typeIntervention =
                $reparation['type_intervention'];

            $heuresTravail =
                (int) $reparation['heures_travail'];

           
            if (isset($this->tarifs[$typeIntervention])) {
                $tarifHoraire =
                    $this->tarifs[$typeIntervention];

                $coutReparation =
                    $tarifHoraire * $heuresTravail;

                $chiffreAffaires += $coutReparation;
            }
        }

        return $chiffreAffaires;
    }

    
    public function interventionPlusFrequente(): array
    {
        $resultat =
            $this->reparationModel
                ->recupererInterventionPlusFrequente();

        if ($resultat === false) {
            return [
                'type' => 'AUCUNE',
                'nombre' => 0
            ];
        }

        return [
            'type' => $resultat['type_intervention'],
            'nombre' => (int) $resultat['nombre']
        ];
    }

    
    public function tableauDeBord(): array
    {
        return [
            'reparations' =>
                $this->listerReparationsEnAttente(),

            'chiffre_affaires' =>
                $this->calculerChiffreAffaires(),

            'intervention_frequente' =>
                $this->interventionPlusFrequente()
        ];
    }
}