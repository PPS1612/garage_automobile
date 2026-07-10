<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Gestion des réparations</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Notre fichier CSS -->
    <link
        rel="stylesheet"
        href="public/style.css"
    >
</head>

<body class="bg-light">

    <!-- En-tête -->
    <header class="bg-dark text-white py-4 mb-4">

        <div class="container">

            <h1 class="mb-1">
                Garage automobile
            </h1>

            <p class="mb-0">
                Gestion du flux des réparations
            </p>

        </div>

    </header>

    <main class="container mb-5">

        <!-- Message de succès ou d'erreur -->
        <?php if ($message !== null): ?>

            <?= $this->afficherMessage(
                $message,
                $messageSucces
            ); ?>

        <?php endif; ?>

        <!-- Statistiques -->
        <section class="row g-4 mb-4">

            <div class="col-md-6">

                <?= $this->afficherChiffreAffaires(
                    $chiffreAffaires
                ); ?>

            </div>

            <div class="col-md-6">

                <?= $this->afficherInterventionFrequente(
                    $interventionFrequente
                ); ?>

            </div>

        </section>

        <!-- Formulaire d'ajout -->
        <section class="card shadow-sm mb-4">

            <div class="card-header bg-primary text-white">

                <h2 class="h5 mb-0">
                    Enregistrer un nouveau véhicule
                </h2>

            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="index.php"
                >

                    <input
                        type="hidden"
                        name="action"
                        value="ajouter"
                    >

                    <div class="row g-3">

                        <!-- Plaque -->
                        <div class="col-md-6">

                            <label
                                for="plaque_immatriculation"
                                class="form-label"
                            >
                                Plaque d'immatriculation
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="plaque_immatriculation"
                                name="plaque_immatriculation"
                                placeholder="Exemple : DK-1234-AA"
                                required
                            >

                        </div>

                        <!-- Nom du client -->
                        <div class="col-md-6">

                            <label
                                for="nom_client"
                                class="form-label"
                            >
                                Nom du client
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nom_client"
                                name="nom_client"
                                placeholder="Nom complet du client"
                                required
                            >

                        </div>

                        <!-- Nombre d'heures -->
                        <div class="col-md-6">

                            <label
                                for="heures_travail"
                                class="form-label"
                            >
                                Heures de travail
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="heures_travail"
                                name="heures_travail"
                                min="1"
                                placeholder="Exemple : 3"
                                required
                            >

                        </div>

                        <!-- Type d'intervention -->
                        <div class="col-md-6">

                            <label
                                for="type_intervention"
                                class="form-label"
                            >
                                Type d'intervention
                            </label>

                            <select
                                class="form-select"
                                id="type_intervention"
                                name="type_intervention"
                                required
                            >

                                <option value="">
                                    Choisir une intervention
                                </option>

                                <option value="DIAGNOSTIC">
                                    Diagnostic
                                </option>

                                <option value="MECANIQUE">
                                    Mécanique
                                </option>

                                <option value="CARROSSERIE">
                                    Carrosserie
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="mt-4">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Enregistrer le véhicule
                        </button>

                    </div>

                </form>

            </div>

        </section>

        <!-- Liste des véhicules en attente -->
        <section class="card shadow-sm">

            <div class="card-header bg-dark text-white">

                <h2 class="h5 mb-0">
                    Véhicules en attente de réparation
                </h2>

            </div>

            <div class="card-body">

                <?= $this->afficherReparations(
                    $reparations
                ); ?>

            </div>

        </section>

    </main>

    <footer class="bg-dark text-white text-center py-3">

        <p class="mb-0">
            Application PHP MVC — Garage automobile
        </p>

    </footer>

    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>

</html>