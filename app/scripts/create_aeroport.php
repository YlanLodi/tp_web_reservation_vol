<?php

try {
    $sql = "CREATE TABLE IF NOT EXISTS AEROPORT (
        code_aeroport CHAR(3) NOT NULL,
        libelle VARCHAR(255) NOT NULL,
        pays VARCHAR(100) NOT NULL,
        ville VARCHAR(100) NOT NULL,
        PRIMARY KEY (code_aeroport)
    )";

    $coDB->exec($sql);

    echo "La table 'AEROPORT' a été créée avec succès\n";

} catch (PDOException $e) {
    die("Erreur lors de la création de la table AEROPORT: " . $e->getMessage());
}