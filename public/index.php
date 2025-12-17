<?php

session_start(); 

require_once '../app/controllers/GlobalController.php';
require_once '../app/controllers/VolController.php';
require_once '../app/controllers/UserController.php';


$path = $_SERVER['PATH_INFO'];
switch($path){
    case NULL:
        new GlobalController()->home();
        break;
    
    case "/vols":
        new VolController()->volsDispo();
        break;

    case "/login":
        new UserController()->loginForm();
            break;

    case "/login-submit": 
        new UserController()->login();
        break;

    case "/logout":
        new UserController()->logout();
        break;

    case "/profil":
        new UserController()->profil();
        break;
        
    case "/reserver":
        new VolController()->reserver();
        break;

    case "/register":
        new UserController()->user_register();
        break;
    
    case "/register-bd":
        new UserController()->register();
        break;

    default:
        new GlobalController()->notFound();
}

//Améliorations

//Ajout filtre
//Adapter css mobiles
// ajuster style /profil
//pagination /vols et vols du profil
//revoir le home pour intégrer un paragraphe de présentation, avec redirection vers la liste des vols