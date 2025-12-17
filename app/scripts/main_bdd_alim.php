<?php

require_once __DIR__ . '/../../config/database.php';

try {
    $db = new Database();
    $coDB = $db->connect();

    //voir https://github.com/andrewelkins/Laravel-4-Bootstrap-Starter-Site/issues/227
    $coDB->exec("SET FOREIGN_KEY_CHECKS = 0"); 
    
    // TRUNCATE remet l'id auto à 1, pas DELETE
    $coDB->exec('TRUNCATE TABLE PLACE');
    $coDB->exec('TRUNCATE TABLE UTILISATEUR');
    $coDB->exec('TRUNCATE TABLE VOL');
    $coDB->exec('TRUNCATE TABLE AEROPORT');

    echo "données effacées \n";

    $aeroports = [
        ['CDG', 'Charles de Gaulle', 'France', 'Paris'],
        ['ORY', 'Orly', 'France', 'Paris'],
        ['JFK', 'John F. Kennedy', 'USA', 'New York'],
        ['HND', 'Haneda', 'Japon', 'Tokyo'],
        ['LHR', 'Heathrow', 'Royaume-Uni', 'Londres']
    ];

    $sql = "INSERT INTO AEROPORT (code_aeroport, libelle, pays, ville) VALUES (?, ?, ?, ?)";
    $stmt = $coDB->prepare($sql);
    foreach ($aeroports as $a) $stmt->execute($a);

    echo "données aéroport insérés avec succès\n";


    $vols = [
        ['AF001', 'CDG', 'JFK', '2025-10-01 08:00:00', '2025-10-01 16:00:00', 850.00],
        ['AF002', 'JFK', 'CDG', '2026-12-30 14:00:00', '2026-12-30 22:00:00', 820.00],
        ['JL405', 'CDG', 'HND', '2026-01-10 23:30:00', '2026-01-11 18:30:00', 1200.50],
        ['BA123', 'LHR', 'ORY', '2026-11-20 09:15:00', '2026-11-20 11:15:00', 150.00]
    ];

    $sql = "INSERT INTO VOL (code_vol,aeroport_dpt, aeroport_arv, date_vol, date_arrivee, prix) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $coDB->prepare($sql);
    foreach ($vols as $v) $stmt->execute($v);

    echo "données vol insérés avec succès\n";

    $mdp = hash('sha256','test123');

    $users = [
        // ID 1 admin
        ['Admin', 'System', '1 Rue Admin', '75000', 'Paris', '0101010101', 'admin@rianayr.com', 'ROLE_ADMIN'],
        ['Dupont', 'Jean', '10 Rue Jean Monet', '69000', 'Lyon', '0606060606', 'jean@test.com', 'ROLE_USER'],
        ['Martin', 'Paul', '20 Rue Victor Hugo', '13000', 'Marseille', '0707070707', 'paul@test.com', 'ROLE_USER'],
        ['Durand', 'Pierre', '30 Rue Georges Pompidou', '33000', 'Bordeaux', '0808080808', 'pierre@test.com', 'ROLE_USER'],
        ['Lefevre', 'Jacques', '40 Rue Jean Jaures', '59000', 'Lille', '0909090909', 'jacques@test.com', 'ROLE_USER']
    ];

    $sql = "INSERT INTO UTILISATEUR (nom, pnom, ad, cp, ville, tel, email, password, role) 
            VALUES (?, ?, ?, ?, ?, ?, ?, '$mdp', ?)";
    $stmt = $coDB->prepare($sql);
    foreach ($users as $u) $stmt->execute($u);

    echo "données utilisateur insérés avec succès\n";

    $places = [
        [1, 'AF001', '1A'],
        [2, 'AF001', '12B'],
        [2, 'JL405', '45C'],
        [3, 'BA123', '4F'],
        [4, 'AF002', '14D']
    ];

    $sql = "INSERT INTO PLACE (id_user, code_vol, num_place) VALUES (?, ?, ?)";
    $stmt = $coDB->prepare($sql);
    foreach ($places as $p) $stmt->execute($p);

    echo "données place insérés avec succès\n";


} catch (Exception $e) {
    echo 'Une erreur est survenue : '. $e->getMessage() .'';
}