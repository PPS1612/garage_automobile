<?php

abstract class ReparationView
{
    
    abstract public function afficherMessage(
        string $message,
        bool $succes
    ): string;

    abstract public function afficherReparations(
        array $reparations
    ): string;

   
    abstract public function afficherChiffreAffaires(
        int $chiffreAffaires
    ): string;

   
    abstract public function afficherInterventionFrequente(
        array $intervention
    ): string;

  
    abstract public function afficherTableauDeBord(
        array $donnees
    ): string;
}