<?php

require_once __DIR__ . '/../Model/LigneCommande.php';

class LigneCommandeController
{

    private $lignecommande;

    public function __construct($pdo)
    {
        $this->lignecommande = new LigneCommande($pdo);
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
            $idCom = $_POST['id_commande'] ?? '';


            $produits = json_decode($_POST['produits'], true);



            foreach ($produits as $p) {
                $nomProd = $p['nomProd'];
                $prixAchat = $p['prix_achat'];
                $prixVente = $p['prix_vente'];
                $qtte = $p['qtte'];
                $comment = $p['commentaire'];




                $this->lignecommande->ajouterLigneCom($idCom, $nomProd, $prixAchat, $prixVente, $qtte, $comment);
            }
        }

        $lignescommandes = $this->lignecommande->afficherLigneCommandes();



        $infoCommande = $this->lignecommande->infosCommandes();


        header("Location: index.php?page=commandes");
        exit();
    }
}
