<?php

require_once __DIR__ . '/../config/db.php';

class Produit
{

    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo=$pdo;
    }
}