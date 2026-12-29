<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <nav class="sidebar">
        <h2>Dashboard Admin</h2>

        <ul>
            <li>
                <a href="index.php?page=dashboard">Tableau de bord</a>
            </li>

            <li>
                <a href="index.php?page=commandes">Commandes</a>
            </li>

            <li>
                <a href="index.php?page=produits">Produits</a>
            </li>

            <li>
                <a href="index.php?page=clients">Clients</a>
            </li>

            <li>
                <a href="index.php?page=categories">Catégories</a>
            </li>
        </ul>
    </nav>

    <form method="post" action="index.php">
        <input type="hidden" name="action" value="ajouterCommande">
        <button>Ajouter Commande</button>
    </form>

    


    <h1>Gestion des Lignes de Commande</h1>
    <?php if (!empty($lignescommandes)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID COMMANDE</th>
                    <th>NOM PRODUIT</th>
                    <th>PRIX ACHAT</th>
                    <th>PRIX VENTE</th>
                    <th>QUANTITE</th>
                    <th>MONTANT TOTAL DU COMMANDE</th>
                    <th>BENEFICE</th>
                    <th>COMMENTAIRE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignescommandes as $lc): ?>

                    <?php
                    $montant = 0;
                    $benefice = 0;

                    foreach ($values as $v) {
                        if ($v['id_commande'] == $lc['id_commande']) {
                            $montant = $v['montant_total'];
                            $benefice = $v['benefice'];
                            break;
                        }
                    }
                    ?>

                    <tr>
                        <td><?= $lc['id_commande'] ?></td>
                        <td><?= $lc['nom_produit'] ?></td>
                        <td><?= $lc['prix_achat'] ?></td>
                        <td><?= $lc['prix_vente'] ?></td>
                        <td><?= $lc['quantite'] ?></td>
                        <td><?= $montant ?></td>
                        <td><?= $benefice ?></td>
                        <td><?= $lc['commentaire'] ?></td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>Aucune Commande disponible</p>
    <?php endif ?>

    


</body>

</html>