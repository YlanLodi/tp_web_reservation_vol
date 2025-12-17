<?php

try {
    $sql = "CREATE TABLE IF NOT EXISTS VOL (
        code_vol CHAR(10) NOT NULL,
        date_vol DATETIME NOT NULL,
        date_arrivee DATETIME NOT NULL,
        aeroport_dpt CHAR(3) NOT NULL,
        aeroport_arv CHAR(3) NOT NULL,
        prix FLOAT NOT NULL,
        FOREIGN KEY (aeroport_dpt) REFERENCES AEROPORT(code_aeroport),
        FOREIGN KEY (aeroport_arv) REFERENCES AEROPORT(code_aeroport),
        PRIMARY KEY (code_vol)
    )";
 
    $coDB->exec($sql);

    echo "La table 'VOL' a été créée avec succès\n";

} catch (PDOException $e) {
    die("Erreur lors de la création de la table VOL: " . $e->getMessage());
}