<?php

require_once __DIR__ . '/../../config/database.php';

class User {
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = $db->connect();
    }

    public function getUserByEmail($email) {
        $query = $this->db->prepare("SELECT * FROM utilisateur WHERE email = :email");
        $query->bindParam(':email', $email);
        $query->execute();
        return $query->fetch();
    }


    public function register($nom, $pnom, $ad, $cp, $ville, $tel ,$email, $password) {
        $hashedPassword = hash('sha256', $password);   
        $query = $this->db->prepare("INSERT INTO utilisateur (nom, pnom, ad, cp, ville, tel, email, password) VALUES 
            (:nom, :pnom, :ad, :cp, :ville, :tel ,:email, :password)");
        $query->bindParam(':nom', $nom);
        $query->bindParam(':pnom', $pnom);
        $query->bindParam(':ad', $ad);
        $query->bindParam(':cp', $cp);
        $query->bindParam(':ville', $ville);
        $query->bindParam(':tel', $tel);
        $query->bindParam(':email', $email);
        $query->bindParam(':password', $hashedPassword);
        return $query->execute();
    }

     public function getProchainsVols($idUser) {
        $sql = "SELECT P.num_place, V.code_vol, V.date_vol, V.date_arrivee, V.prix, 
                        A_DPT.ville as ville_dpt, A_ARR.ville as ville_arv,
                        A_DPT.pays as pays_dpt, A_ARR.pays as pays_arv,
                        A_DPT.code_aeroport as aeroport_dpt,
                        A_ARR.code_aeroport as aeroport_arv
                FROM PLACE P
                JOIN VOL V ON P.code_vol = V.code_vol
                JOIN AEROPORT A_DPT ON V.aeroport_dpt = A_DPT.code_aeroport
                JOIN AEROPORT A_ARR ON V.aeroport_arv = A_ARR.code_aeroport
                WHERE P.id_user = :id_user 
                AND V.date_vol >= NOW()
                ORDER BY V.date_vol ASC";

        $query = $this->db->prepare($sql);
        $query->bindParam(':id_user', $idUser);
        $query->execute();
        return $query->fetchAll();
    }
    public function getIdProchainsVols($idUser) {
        $sql = "SELECT DISTINCT V.code_vol
                FROM PLACE P
                JOIN VOL V ON P.code_vol = V.code_vol
                JOIN AEROPORT A_DPT ON V.aeroport_dpt = A_DPT.code_aeroport
                JOIN AEROPORT A_ARR ON V.aeroport_arv = A_ARR.code_aeroport
                WHERE P.id_user = :id_user 
                AND V.date_vol >= NOW()";

        $query = $this->db->prepare($sql);
        $query->bindParam(':id_user', $idUser);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

     public function getHistoriqueVols($idUser) {
        $sql = "SELECT P.num_place, V.code_vol, V.date_vol, V.date_arrivee, V.prix, 
                        A_DPT.ville as ville_dpt, A_ARR.ville as ville_arv,
                        A_DPT.pays as pays_dpt, A_ARR.pays as pays_arv,
                        A_DPT.code_aeroport as aeroport_dpt,
                        A_ARR.code_aeroport as aeroport_arv

                FROM PLACE P
                JOIN VOL V ON P.code_vol = V.code_vol
                JOIN AEROPORT A_DPT ON V.aeroport_dpt = A_DPT.code_aeroport
                JOIN AEROPORT A_ARR ON V.aeroport_arv = A_ARR.code_aeroport
                WHERE P.id_user = :id_user 
                AND V.date_vol < NOW()
                ORDER BY V.date_vol DESC";

        $query = $this->db->prepare($sql);
        $query->bindParam(':id_user', $idUser);
        $query->execute();
        return $query->fetchAll();
    }
}