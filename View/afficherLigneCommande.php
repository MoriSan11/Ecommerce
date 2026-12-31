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

    <a href="index.php?page=formAjouter">Ajouter Commande</a>

    <!-- transformer les resultats de $nombreProduits en tableau associatif -->
    <?php

    $infos = [];

    foreach ($infoCommande as $inf) {
        $infos[$inf['id_commande']] = $inf;
    }
    ?>





    <h1>Gestion des Lignes de Commande</h1>
    <?php if (!empty($lignescommandes)): ?>
        <table border="2">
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
                <?php
                $idPrecedent = null; {
                    foreach ($lignescommandes as $lc):
                ?>
                        <tr>

                            <?php if ($idPrecedent != $lc['id_commande']): ?>
                                <td rowspan="<?= $infos[$lc['id_commande']]['nombre'] ?>">
                                    <?= $lc['id_commande'] ?>
                                </td>
                            <?php endif; ?>

                            <td><?= $lc['nom_produit'] ?></td>
                            <td><?= $lc['prix_achat'] ?></td>
                            <td><?= $lc['prix_vente'] ?></td>
                            <td><?= $lc['quantite'] ?></td>

                            <?php if ($idPrecedent != $lc['id_commande']): ?>
                                <td rowspan="<?= $infos[$lc['id_commande']]['nombre'] ?>">
                                    <?= $infos[$lc['id_commande']]['montant_total'] ?>
                                </td>
                                <td rowspan="<?= $infos[$lc['id_commande']]['nombre'] ?>">
                                    <?= $infos[$lc['id_commande']]['benefice_total'] ?>
                                </td>

                                <?php $idPrecedent = $lc['id_commande']; ?>
                            <?php endif; ?>

                            <td><?= $lc['commentaire'] ?></td>
                            <td>
                                <!-- Modifier Produit -->
                                <form method="post" action="index.php">
                                    <input type="hidden" name="action" value="modifierProdlc">
                                    <button type="submit">Modifier</button>
                                </form>

                                <form method="post" action="index.php">
                                    <input type="hidden" name="action" value="supprimerProdlc">
                                    <input type="hidden" name="idProd" value="<?= $lc['id_produit'] ?>">
                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                <?php endforeach;
                } ?>

            </tbody>
        </table>
    <?php else : ?>
        <p>Aucune Commande disponible</p>
    <?php endif ?>




</body>

</html>