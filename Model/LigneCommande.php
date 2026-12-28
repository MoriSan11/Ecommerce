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

    public function recupererMontantBenefice()
{
    $req = "SELECT 
                lc.*,
                total.montant_total,
                total.benefice
            FROM ligne_commande lc
            INNER JOIN (
                SELECT
                    id_commande,
                    SUM(prix_vente * quantite) AS montant_total,
                    SUM((prix_vente - prix_achat) * quantite) AS benefice
                FROM ligne_commande
                GROUP BY id_commande
            ) total ON lc.id_commande = total.id_commande";

    $stm = $this->pdo->query($req);

    return $stm->fetchAll(PDO::FETCH_ASSOC);
}

    public function ajouterLigneCommande($idCommande, $nom, $prixAchat, $prixVente, $quantite, $commentaire)
    {
        $req = "INSERT INTO ligne_commande
            (id_commande, nom_produit, prix_achat, prix_vente, quantite, commentaire)
            VALUES (?, ?, ?, ?, ?, ?)";

        $stm = $this->pdo->prepare($req);

        $stm->execute([$idCommande,$nom,$prixAchat,$prixVente,$quantite,$commentaire]);
    }
}
