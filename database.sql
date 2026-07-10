-- Création des types ENUM PostgreSQL

CREATE TYPE type_intervention_enum AS ENUM (
    'DIAGNOSTIC',
    'MECANIQUE',
    'CARROSSERIE'
);

CREATE TYPE statut_enum AS ENUM (
    'EN_ATTENTE',
    'TERMINEE'
);

-- Création de la table reparations

CREATE TABLE reparations (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,

    plaque_immatriculation VARCHAR(30) NOT NULL,

    nom_client VARCHAR(100) NOT NULL,

    heures_travail INTEGER NOT NULL,

    type_intervention type_intervention_enum NOT NULL,

    statut statut_enum NOT NULL DEFAULT 'EN_ATTENTE'
);

SELECT *
FROM reparations;

INSERT INTO reparations
(
    plaque_immatriculation,
    nom_client,
    heures_travail,
    type_intervention
)
VALUES
(
    'DK-123-AA',
    'Viviane',
    3,
    'MECANIQUE'
);

SELECT * FROM reparations;