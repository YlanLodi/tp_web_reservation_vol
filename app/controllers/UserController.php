<?php
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ ."/GlobalController.php";

class UserController {

    public function loginForm() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        require_once '../app/views/user/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->getUserByEmail($email);

            if ($user && hash('sha256', $password) == $user['password']) {
                
                $_SESSION['user_id'] = $user['id_user']; 
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_pnom'] = $user['pnom'];
                $_SESSION['user_email'] = $user['email'];
                
                header('Location: /');
                exit;
            } else {
                $error = "Email ou mot de passe incorrect";
                require_once '../app/views/user/login.php';
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /');
        exit;
    }

    public function accountDetails() {
        if (isset($_SESSION['user_id'])) {
            new GlobalController()->home();
        }
        header('Location: /login');
        exit;
    }


    public function profil() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = $_SESSION['user_id']; 

        $userModel = new User();
        $user = $userModel->getUserByEmail($_SESSION['user_email']);

        $volsAvenir = $userModel->getProchainsVols($userId);
        $volsHistorique = $userModel->getHistoriqueVols($userId);

        require_once '../app/views/user/profil.php';
    }

    public function user_register() {
        if($_SESSION['user_id']){
            header('Location: /');
            exit;
        }
        require_once '../app/views/user/register.php';
    }

    public function register() {

        if (
            empty($_POST['nom']) ||
            empty($_POST['pnom']) ||
            empty($_POST['ad']) ||
            empty($_POST['cp']) ||
            empty($_POST['ville']) ||
            empty($_POST['tel']) ||
            empty($_POST['email']) ||
            empty($_POST['password'])
        ) {
            $error = "Tous les champs sont obligatoires.";
            require_once '../app/views/user/register.php';
            return;
        }

        if(strlen($_POST['cp']) != 5){
            $error = "Le code postal doit etre composé de 5 chiffres";
            require_once '../app/views/user/register.php';
            return;
        }

        if(strlen($_POST['tel']) != 10){
            $error = "Le code postal doit etre composé de 10 chiffres";
            require_once '../app/views/user/register.php';
            return;
        }

        $userModel = new User();
        $success = $userModel->register($_POST['nom'], $_POST['pnom'],$_POST['ad'],
            $_POST['cp'], $_POST['ville'], $_POST['tel'] , $_POST['email'], $_POST['password']);

        if ($success) {
            header("Location: /login");
            exit;
        }

        $error = "Erreur lors de l'inscription.";
        require_once __DIR__ . '../app/views/user/register.php';
    }
}
