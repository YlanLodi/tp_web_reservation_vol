<?php

try {
    $sql = "CREATE TABLE IF NOT EXISTS UTILISATEUR (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(20) NOT NULL,
        pnom VARCHAR(20) NOT NULL,
        ad VARCHAR(40),
        cp CHAR(5),
        ville VARCHAR(20),
        tel CHAR(10),
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $coDB->exec($sql);
    echo "La table 'UTILISATEUR' a été créée avec succès\n";

} catch (PDOException $e) {
    die("Erreur table Utilisateur: " . $e->getMessage());
}