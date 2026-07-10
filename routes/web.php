<?php

$routes = [

    'accueil' => function () use (
        $controller,
        $view
    ): void {
        $donnees = [
            'reparations' =>
                $controller->listerReparationsEnAttente(),

            'chiffre_affaires' =>
                $controller->calculerChiffreAffaires(),

            'intervention_frequente' =>
                $controller->interventionPlusFrequente()
        ];

        echo $view->afficherTableauDeBord($donnees);
    },

    'ajouter' => function () use (
        $controller
    ): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['message'] =
                'Méthode de requête invalide.';

            $_SESSION['message_succes'] = false;

            header('Location: index.php');
            exit;
        }

        $resultat =
            $controller->ajouterReparation($_POST);

        $_SESSION['message'] =
            $resultat['message'];

        $_SESSION['message_succes'] =
            $resultat['succes'];

        header('Location: index.php');
        exit;
    },

    'terminer' => function () use (
        $controller
    ): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['message'] =
                'Méthode de requête invalide.';

            $_SESSION['message_succes'] = false;

            header('Location: index.php');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        $resultat =
            $controller->terminerReparation($id);

        $_SESSION['message'] =
            $resultat['message'];

        $_SESSION['message_succes'] =
            $resultat['succes'];

        header('Location: index.php');
        exit;
    }
];

$action = $_POST['action']
    ?? $_GET['action']
    ?? 'accueil';

if (isset($routes[$action])) {
    $routes[$action]();
} else {
    $_SESSION['message'] = 'Action inconnue.';
    $_SESSION['message_succes'] = false;

    header('Location: index.php');
    exit;
}