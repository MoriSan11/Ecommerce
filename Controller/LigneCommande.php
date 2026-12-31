<?php

require_once __DIR__ . '/../Model/LigneCommande.php';

require_once __DIR__ . '/../Model/Commande.php';

class LigneCommandeController
{
    private $lignecommande;
    private $commande;

    public function __construct($pdo)
    {
        $this->lignecommande = new LigneCommande($pdo);
        $this->commande = new Commande($pdo);
    }

    public function afficher()
    {
        $lignescommandes = $this->lignecommande->afficherLigneCommandes();

        // recuperer le nombre de produits par commande ;

        $infoCommande = $this->lignecommande->infosCommandes();

        require_once __DIR__ . '/../View/afficherLigneCommande.php';
    }

    public function ajouterLigneCom()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $produits = json_decode($_POST['produits'], true);
            var_dump($produits);

            if (is_array($produits) && count($produits) > 0){
                $idCom =$this->commande->ajouterCommande();

                foreach ($produits as $p) {
                    $idProd=$p['id'];
                    $nomProd = $p['nomProd'];
                    $prixAchat = $p['prix_achat'];
                    $prixVente = $p['prix_vente'];
                    $qtte = $p['qtte'];
                    $comment = $p['commentaire'];


                    $this->lignecommande->ajouterLigneCom($idCom, $nomProd, $prixAchat, $prixVente, $qtte, $comment,$idProd);
                }
            }
        }

        $lignescommandes = $this->lignecommande->afficherLigneCommandes();



        $infoCommande = $this->lignecommande->infosCommandes();


        header("Location: index.php?page=commandes");
        exit();
    }

    public function supprinerProdlc(){
         if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $produits = json_decode($_POST['produits'], true);

            if (is_array($produits) && count($produits) > 0){
                

                }
         }
}
}
