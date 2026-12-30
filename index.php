<?php

require_once __DIR__.'/Controller/Commande.php';
require_once __DIR__.'/Controller/LigneCommande.php';
require_once __DIR__.'/Controller/Dashboard.php';

$commandeController=new CommandeController($pdo);
$lignecommandeController=new LigneCommandeController($pdo);
$dashboardController=new DashboardController();

$action=$_POST["action"]?? '';
$page=$_GET["page"]?? '';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    switch($action){
        case "ajouterCommande":
            $commandeController->ajouter();
            break;

        case "formAjouter":
            $commandeController->afficherFormAjouter();
            break;

        case "ajouterLigneCom":
            $lignecommandeController->ajouterLigneCom();
            break;

        default:
        echo "action Invalid";

    }


}
else{
    switch($page){
        case "commandes":
            $lignecommandeController->afficher();
            break;
        
            default:
            $dashboardController->afficherDashboard();
        
    }
}