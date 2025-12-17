<?php

try {
    $sql = "CREATE TABLE IF NOT EXISTS PLACE (
        id_user INT NOT NULL,
        code_vol CHAR(10) NOT NULL,
        num_place CHAR(3) DEFAULT NULL,
        FOREIGN KEY (code_vol) REFERENCES VOL(code_vol),
        FOREIGN KEY (id_user) REFERENCES UTILISATEUR(id_user),
        PRIMARY KEY (id_user, code_vol),
        CONSTRAINT unique_place UNIQUE(code_vol, num_place)
    )";
 
    $coDB->exec($sql);

    echo "La table 'PLACE' a été créée avec succès\n";

} catch (PDOException $e) {
    die("Erreur lors de la création de la table PLACE: " . $e->getMessage());
}