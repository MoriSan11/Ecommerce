<?php

require_once __DIR__.'/Controller/Commande.php';
require_once __DIR__.'/Controller/LigneCommande.php';
require_once __DIR__.'/Controller/Dashboard.php';

$commandeController=new CommandeController($pdo);
$lignecommandeController=new LigneCommandeController($pdo);
$dashboardController=new DashboardController();

$action=$_POST["action"]?? '';
$page=$_GET["page"]?? '';
$idProduit=$_POST['idProd'] ?? '';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    switch($action){
        case "supprimerProdlc":
            echo "methode supprimer marche bien avec id produit=".$idProduit;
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

        case "formAjouter":
            $commandeController->afficherFormAjouter();
            break;
        
        default:
            $dashboardController->afficherDashboard();
        
    }
}