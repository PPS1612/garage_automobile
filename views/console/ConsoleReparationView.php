<?php

require_once __DIR__ . '/../ReparationView.php';

class ConsoleReparationView extends ReparationView
{
    public function afficherMenu(): string
    {
        return "
==========================================
          GARAGE AUTOMOBILE
==========================================
1. Enregistrer un véhicule
2. Afficher les véhicules en attente
3. Clôturer une réparation
4. Afficher le chiffre d'affaires
5. Afficher l'intervention la plus fréquente
6. Afficher le tableau de bord
0. Quitter
==========================================
";
    }

    public function demanderChoix(): string
    {
        return trim(readline("Votre choix : "));
    }

    public function saisirReparation(): array
    {
        $plaque = trim(
            readline("Plaque d'immatriculation : ")
        );

        $nomClient = trim(
            readline("Nom du client : ")
        );

        $heuresTravail = trim(
            readline("Nombre d'heures de travail : ")
        );

        echo "
Types d'intervention :
1. DIAGNOSTIC
2. MECANIQUE
3. CARROSSERIE
";

        $choixType = trim(
            readline("Votre choix : ")
        );

        $types = [
            '1' => 'DIAGNOSTIC',
            '2' => 'MECANIQUE',
            '3' => 'CARROSSERIE'
        ];

        return [
            'plaque_immatriculation' => $plaque,
            'nom_client' => $nomClient,
            'heures_travail' => $heuresTravail,
            'type_intervention' => $types[$choixType] ?? ''
        ];
    }

    public function demanderIdReparation(): int
    {
        return (int) readline(
            "ID de la réparation à clôturer : "
        );
    }

    public function afficherMessage(
        string $message,
        bool $succes
    ): string {
        if ($succes) {
            return "\n[SUCCÈS] $message\n";
        }

        return "\n[ERREUR] $message\n";
    }

    public function afficherReparations(
        array $reparations
    ): string {
        if (empty($reparations)) {
            return "\nAucun véhicule en attente de réparation\n";
        }

        $texte = "\nVÉHICULES EN ATTENTE\n";
        $texte .= "----------------------------------------\n";

        foreach ($reparations as $reparation) {
            $texte .= "ID : " . $reparation['id'] . "\n";
            $texte .= "Plaque : "
                . $reparation['plaque_immatriculation']
                . "\n";

            $texte .= "Client : "
                . $reparation['nom_client']
                . "\n";

            $texte .= "Heures : "
                . $reparation['heures_travail']
                . "\n";

            $texte .= "Intervention : "
                . $reparation['type_intervention']
                . "\n";

            $texte .= "Statut : "
                . $reparation['statut']
                . "\n";

            $texte .= "----------------------------------------\n";
        }

        return $texte;
    }

    public function afficherChiffreAffaires(
        int $chiffreAffaires
    ): string {
        $montant = number_format(
            $chiffreAffaires,
            0,
            ',',
            ' '
        );

        return "\nChiffre d'affaires : $montant FCFA\n";
    }

    public function afficherInterventionFrequente(
        array $intervention
    ): string {
        if ($intervention['nombre'] === 0) {
            return "\nAucune intervention enregistrée.\n";
        }

        return "\nIntervention la plus fréquente : "
            . $intervention['type']
            . "\nNombre : "
            . $intervention['nombre']
            . "\n";
    }

    public function afficherTableauDeBord(
        array $donnees
    ): string {
        $texte = "\n========== TABLEAU DE BORD ==========\n";

        $texte .= $this->afficherReparations(
            $donnees['reparations']
        );

        $texte .= $this->afficherChiffreAffaires(
            $donnees['chiffre_affaires']
        );

        $texte .= $this->afficherInterventionFrequente(
            $donnees['intervention_frequente']
        );

        return $texte;
    }

    public function pause(): void
    {
        readline("\nAppuyez sur Entrée pour continuer...");
    }
}