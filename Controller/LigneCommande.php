<?php

require_once __DIR__.'/../Model/LigneCommande.php';

class LigneCommandeController{

        private $lignecommande;

        public function __construct($pdo)
        {
            $this->lignecommande=new LigneCommande($pdo);
        }

        public function afficher(){
            $lignescommandes=$this->lignecommande->afficherLigneCommandes();
             $values=$this->lignecommande->recupererMontantBenefice();

            require_once __DIR__.'/../View/afficherLigneCommande.php';
        }

        
}