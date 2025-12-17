<?php

require_once __DIR__ . '/../../config/database.php';

class Vols {
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = $db->connect();
    }

    public function getAllVolsDisponible($page = 1, $limit = 10){
        
        $offset = ($page - 1) * $limit;

        $dateActuelle = date('Y-m-d H:i:s');

        $sql = "SELECT v.*,
                    d.libelle AS lib_dpt, d.ville AS ville_dpt, d.pays AS pays_dpt,
                    a.libelle AS lib_arv, a.ville AS ville_arv, a.pays AS pays_arv
                FROM VOL v, AEROPORT d, AEROPORT a
                WHERE v.aeroport_dpt = d.code_aeroport
                    AND v.aeroport_arv = a.code_aeroport
                    AND v.date_vol >= :dateVol
                ORDER BY v.date_vol ASC 
                LIMIT :limit OFFSET :offset";

        $query = $this->db->prepare($sql);

        $query->bindValue(':dateVol', $dateActuelle);
        
        $query->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $query->execute();
        
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }


    public function countVolsDisponible() {
        $dateActuelle = date('Y-m-d H:i:s');
        $sql = "SELECT COUNT(*) as total FROM VOL WHERE date_vol >= :dateVol";
        
        $query = $this->db->prepare($sql);
        $query->bindValue(':dateVol', $dateActuelle);
        $query->execute();
        
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function addReservation($userId, $codeVol) {
        $sql = "INSERT INTO place (id_user, code_vol, num_place) VALUES (:userId, :codeVol, NULL)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':codevol', $codeVol);
        
        return $stmt->execute();
    }
}