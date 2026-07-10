<?php

require_once __DIR__ . '/../ReparationView.php';

class WebReparationView extends ReparationView
{
    public function afficherMessage(
        string $message,
        bool $succes
    ): string {
        $classe = $succes
            ? 'alert alert-success'
            : 'alert alert-danger';

        return '
            <div class="' . $classe . '" role="alert">
                ' . htmlspecialchars($message) . '
            </div>
        ';
    }

    public function afficherReparations(
        array $reparations
    ): string {
        if (empty($reparations)) {
            return '
                <div class="alert alert-info">
                    Aucun véhicule en attente de réparation
                </div>
            ';
        }

        $html = '
            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Plaque</th>
                            <th>Client</th>
                            <th>Heures</th>
                            <th>Intervention</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
        ';

        foreach ($reparations as $reparation) {
            $html .= '
                <tr>
                    <td>
                        ' . (int) $reparation['id'] . '
                    </td>

                    <td>
                        ' . htmlspecialchars(
                            $reparation['plaque_immatriculation']
                        ) . '
                    </td>

                    <td>
                        ' . htmlspecialchars(
                            $reparation['nom_client']
                        ) . '
                    </td>

                    <td>
                        ' . (int) $reparation['heures_travail'] . '
                    </td>

                    <td>
                        ' . htmlspecialchars(
                            $reparation['type_intervention']
                        ) . '
                    </td>

                    <td>
                        <span class="badge bg-warning text-dark">
                            ' . htmlspecialchars(
                                $reparation['statut']
                            ) . '
                        </span>
                    </td>

                    <td>
                        <form method="POST" action="index.php">

                            <input
                                type="hidden"
                                name="action"
                                value="terminer"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="' . (int) $reparation['id'] . '"
                            >

                            <button
                                type="submit"
                                class="btn btn-success btn-sm"
                            >
                                Terminé
                            </button>

                        </form>
                    </td>
                </tr>
            ';
        }

        $html .= '
                    </tbody>

                </table>

            </div>
        ';

        return $html;
    }

    public function afficherChiffreAffaires(
        int $chiffreAffaires
    ): string {
        return '
            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Chiffre d’affaires
                    </h5>

                    <p class="fs-3 fw-bold text-success mb-0">
                        ' . number_format(
                            $chiffreAffaires,
                            0,
                            ',',
                            ' '
                        ) . ' FCFA
                    </p>

                </div>

            </div>
        ';
    }

    public function afficherInterventionFrequente(
        array $intervention
    ): string {
        if ($intervention['nombre'] === 0) {
            return '
                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            Intervention la plus fréquente
                        </h5>

                        <p class="mb-0">
                            Aucune intervention enregistrée
                        </p>

                    </div>

                </div>
            ';
        }

        return '
            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Intervention la plus fréquente
                    </h5>

                    <p class="fs-4 fw-bold text-primary mb-1">
                        ' . htmlspecialchars(
                            $intervention['type']
                        ) . '
                    </p>

                    <p class="text-muted mb-0">
                        ' . (int) $intervention['nombre'] . '
                        intervention(s)
                    </p>

                </div>

            </div>
        ';
    }

    public function afficherTableauDeBord(
        array $donnees
    ): string {
        $reparations = $donnees['reparations'];
        $chiffreAffaires = $donnees['chiffre_affaires'];
        $interventionFrequente =
            $donnees['intervention_frequente'];

        $message = $_SESSION['message'] ?? null;
        $messageSucces =
            $_SESSION['message_succes'] ?? false;

        unset($_SESSION['message']);
        unset($_SESSION['message_succes']);

        ob_start();

        require __DIR__ . '/dashboard.php';

        return ob_get_clean();
    }
}