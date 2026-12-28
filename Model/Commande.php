<?php

require_once __DIR__ . '/../config/db.php';

class Commande
{

    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function recupererCommande(){
        $req = "SELECT * FROM commande";

        $stm = $this->pdo->query($req);
        return $stm->fetchAll(PDO::FETCH_ASSOC);

    }

    public function ajouterCommande()
    {
        $req = "INSERT INTO commande () VALUES ()";

        $stm = $this->pdo->prepare($req);
        $stm->execute();

        
        return $this->pdo->lastInsertId();
    }
}
