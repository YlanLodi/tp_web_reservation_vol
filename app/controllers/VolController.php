<?php

require_once __DIR__ ."/../models/Vols.php";
require_once __DIR__ ."/../models/User.php";

class VolController {
    public function volsDispo() {

        $volsModel = new Vols();
        if(isset($_SESSION['user_id'])){
            $userModel = new User();
            $volsReserve = array_values($userModel->getIdProchainsVols(idUser: $_SESSION['user_id']));
        }
        $vols = $volsModel->getAllVolsDisponible();
        $totalVols = $volsModel->countVolsDisponible();

        require __DIR__ . '/../views/vols/volList.php'; 
    }

    public function reserver() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        if (isset($_POST['code_vol'])) {
            $codeVol = $_POST['code_vol'];
            $userId = $_SESSION['user_id'];

            $volsModel = new Vols();
            
            $success = $volsModel->addReservation($userId, $codeVol);

            if ($success) {
                header('Location: /profil');
                exit;
            } else {
                header('Location: /vols'); 
                exit;
            }
        } else {
            header('Location: /vols');
        }
    }
}