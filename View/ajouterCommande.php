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

            <button id="btn" type="submit">Ajouter Produit</button>
        </form>
        <div id="listTemp"></div>
        <?php endif; ?>
    </div>





    <script>


        

        produits = []
        nomProd = document.getElementById("nomProd")
        prix_achat = document.getElementById("prix_achat")
        prix_vente = document.getElementById("prix_vente")
        qtte = document.getElementById("qtte")

        prodListTemp=document.getElementById("listTemp")

        const enrgProduit = (e) => {
            event.preventDefault();
            const produit = {
                "nomProd": nomProd.value,
                "prix_achat": prix_achat.value,
                "prix_vente": prix_vente.value,
                "qtte": qtte.value
            }

            produits.push(produit)

            prodListTemp.innerHTML=""
            produits.forEach((p)=>{
            prodListTemp.innerHTML+=`<div>
                    ${p.nomProd} |
                    ${p.prix_achat} |
                    ${p.prix_vente} |
                    ${p.qtte}
                </div>
            `;
           
        })

        nomProd.value=""
        prix_achat.value=""
        prix_vente.value=""
        qtte.value=""
        }

       
    </script>
</body>

</html>