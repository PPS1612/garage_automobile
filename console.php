<?php

require_once __DIR__
    . '/controllers/ReparationController.php';

require_once __DIR__
    . '/views/console/ConsoleReparationView.php';

$controller = new ReparationController();
$view = new ConsoleReparationView();

$continuer = true;

while ($continuer) {
    echo $view->afficherMenu();

    $choix = $view->demanderChoix();

    switch ($choix) {
        case '1':
            $donnees = $view->saisirReparation();

            $resultat =
                $controller->ajouterReparation($donnees);

            echo $view->afficherMessage(
                $resultat['message'],
                $resultat['succes']
            );

            $view->pause();
            break;

        case '2':
            $reparations =
                $controller->listerReparationsEnAttente();

            echo $view->afficherReparations(
                $reparations
            );

            $view->pause();
            break;

        case '3':
            $id = $view->demanderIdReparation();

            $resultat =
                $controller->terminerReparation($id);

            echo $view->afficherMessage(
                $resultat['message'],
                $resultat['succes']
            );

            $view->pause();
            break;

        case '4':
            $chiffreAffaires =
                $controller->calculerChiffreAffaires();

            echo $view->afficherChiffreAffaires(
                $chiffreAffaires
            );

            $view->pause();
            break;

        case '5':
            $intervention =
                $controller->interventionPlusFrequente();

            echo $view->afficherInterventionFrequente(
                $intervention
            );

            $view->pause();
            break;

        case '6':
            $donnees =
                $controller->tableauDeBord();

            echo $view->afficherTableauDeBord(
                $donnees
            );

            $view->pause();
            break;

        case '0':
            $continuer = false;

            echo PHP_EOL;
            echo "Fermeture de l'application." . PHP_EOL;
            break;

        default:
            echo $view->afficherMessage(
                'Choix invalide.',
                false
            );

            $view->pause();
            break;
    }
}