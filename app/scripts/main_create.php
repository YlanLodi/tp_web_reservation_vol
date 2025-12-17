<?php

require_once __DIR__ . '/../../config/database.php';

try {
    $db = new Database();
    $coDB = $db->connect();

    //voir https://github.com/andrewelkins/Laravel-4-Bootstrap-Starter-Site/issues/227
    $coDB->exec("SET FOREIGN_KEY_CHECKS = 0");

    $coDB->exec("DROP TABLE IF EXISTS PLACE");
    $coDB->exec("DROP TABLE IF EXISTS AEROPORT");
    $coDB->exec("DROP TABLE IF EXISTS VOL");
    $coDB->exec("DROP TABLE IF EXISTS UTILISATEUR");

    include_once __DIR__ .'/create_aeroport.php';

    include_once __DIR__ .'/create_vol.php';

    include_once __DIR__ .'/create_utilisateur.php';

    include_once __DIR__ .'/create_place.php';

} catch (Exception $e) {
    echo 'Une erreur est survenue : '. $e->getMessage() .'';
}
