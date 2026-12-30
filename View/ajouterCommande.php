<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <div>
        <?php if (isset($id)): ?>
            <form id="FormProduit" onsubmit="enrgProduit()">
                <h1>Commande N <?= $id ?></h1>

                <input type="hidden" name="action" value="">
                Nom Produit: <input type="text" name="nom_produit" id="nomProd"> <br>
                Prix d'Achat: <input type="number" name="prix_achat" id="prix_achat"> <br>
                Prix de Vente: <input type="number" name="prix_vente" id="prix_vente"> <br>
                Quantite: <input type="number" name="quantite" id="qtte"> <br>
                Commentaire: <textarea name="comment" id="comment"></textarea>

                <button id="btn" type="submit">Ajouter Produit</button>
            </form>
            <form method="post" action="index.php" onsubmit="envoyerCommande()">

                <input type="hidden" name="action" value="ajouterLigneCom">

                <input type="hidden" name="id_commande" value="<?= $id ?>">

                <input type="hidden" name="produits" id="produitsJson">

                <div id="listTemp"></div>

                <button type="submit">Clôturer commande</button>

            </form>
        <?php endif; ?>
    </div>





    <script>
        produits = []
        nomProd = document.getElementById("nomProd")
        prix_achat = document.getElementById("prix_achat")
        prix_vente = document.getElementById("prix_vente")
        qtte = document.getElementById("qtte")
        comment = document.getElementById("comment")

        prodListTemp = document.getElementById("listTemp")

        const enrgProduit = (e) => {
            event.preventDefault();
            const produit = {
                "nomProd": nomProd.value,
                "prix_achat": prix_achat.value,
                "prix_vente": prix_vente.value,
                "qtte": qtte.value,
                "commentaire": comment.value
            }

            produits.push(produit)

            prodListTemp.innerHTML = ""
            produits.forEach((p) => {
                prodListTemp.innerHTML += `<div>
                    ${p.nomProd} |
                    ${p.prix_achat} |
                    ${p.prix_vente} |
                    ${p.qtte} |
                    ${p.commentaire}
                </div>
            `;

            })

            nomProd.value = ""
            prix_achat.value = ""
            prix_vente.value = ""
            qtte.value = ""
            comment.value = ""
        }

        const envoyerCommande = (e) => {
            document.getElementById("produitsJson").value = JSON.stringify(produits)
        }
    </script>
</body>

</html>