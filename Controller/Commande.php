<?php

require_once __DIR__ . '/../Model/Commande.php';

class CommandeController
{

    private $commande;

    public function __construct($pdo)
    {
        $this->commande = new Commande($pdo);
    }

    public function afficherFormAjouter()
    {
        require_once __DIR__ . '/../View/ajouterCommande.php';
    }

    public function ajouter()
    {
        $id=$this->commande->ajouterCommande();

        require_once __DIR__ . '/../View/ajouterCommande.php';

        
        
        
    }
}
