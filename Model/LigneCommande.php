<?php

require_once __DIR__ . '/../config/db.php';

class LigneCommande
{

    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // afficher
    public function afficherLigneCommandes()
    {
        $req = "SELECT * FROM ligne_commande";

        $stm = $this->pdo->query($req);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }



    public function ajouterLigneCom($idCommande, $nom, $prixAchat, $prixVente, $quantite, $commentaire)
    {
        $prix_total = $prixAchat * $quantite;

        $benefice = ($prixVente - $prixAchat) * $quantite;

        $req = "INSERT INTO ligne_commande
            (id_commande, nom_produit, prix_achat, prix_vente, quantite,prix_total,benefice,commentaire)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stm = $this->pdo->prepare($req);

        $stm->execute([$idCommande, $nom, $prixAchat, $prixVente, $quantite, $prix_total, $benefice, $commentaire]);
    }


    public function infosCommandes()
    {
        $req = "SELECT id_commande,COUNT(*) AS nombre,SUM(prix_total) AS montant_total,SUM(benefice) AS benefice_total FROM ligne_commande
        GROUP BY id_commande";

        $stm = $this->pdo->query($req);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}
