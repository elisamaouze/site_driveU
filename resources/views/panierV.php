<?php
    include("includes/debut.php");
?>

<h1>Panier</h1>

<?php
    // On vérifie si le panier existe ou non
    if (isset($_SESSION["panier"]))
    {
        // On vérifie si le panier est vide ou non pour l'afficher ou non
        if (count($_SESSION["panier"]) > 0)
        {
            echo "<a href=" .url('/')."/viderPanier>Vider le panier -></a><br><br><commande>";
            
            $total = 0;
            $nbArticles = 0;
            // On affiche chaque produit du panier
            for ($i = 0; $i < count($produits); $i++)
            {
                //dd($produits);
                echo "<a href=". url('/') ."/produit/".$produits[$i]->id."><article><img src='".url('/')."/images/images/".$produits[$i]->id.".jpg'><div><p>".$produits[$i]->libelle."</p><prix>".$produits[$i]->prix."€</prix><div>x".$_SESSION["panierQuantite"][$i]."<a href=retirerProduit/".$produits[$i]->id."><img src=".url('/')."/images/supprimer.png width=30px></a></div></article></a>";
                echo "<sep></sep>";
                $total += $produits[$i]->prix * $_SESSION["panierQuantite"][$i];
                $nbArticles += $_SESSION["panierQuantite"][$i];
            }
            // On affiche le prix et le nombre d'article du panier
            echo "Nombre d'articles: ".$nbArticles."<br>";
            echo "Total de la commande: ".$total."€<br><br>";
            echo "<form action=".url('/')."/commander method='get'><button>Valider la commande</button></form></commande>";
        }
        else
        {
            echo "Votre panier est actuellement vide";
        }
    }
    else
    {
        echo "Votre panier est actuellement vide";
        $_SESSION["panier"] = [];
    }
    
    ?>
</commande>

<?php
    include("includes/fin.php");
?>