<?php

class Router
{
    public static function render(
        string $route,
        array $donnees = []
    ): void {
        $chemin = __DIR__ . '/' . $route . '.php';

        if (!file_exists($chemin)) {
            die("Route introuvable : " . $route);
        }

        /*
         * Transforme les clés du tableau en variables.
         *
         * Exemple :
         * [
         *   'controller' => $controller,
         *   'view' => $view
         * ]
         *
         * devient :
         * $controller
         * $view
         */
        extract($donnees);

        require $chemin;
    }
}