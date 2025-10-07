<?php
    include("includes/debut.php");
?>

<h1>Commandes</h1>

<h2>Panier</h2>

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
        echo "<h3>Votre panier est actuellement vide</h3>";
        $_SESSION["panier"] = [];
    }
    echo "<sep></sep>";
    echo "<h2>Commandes antérieurs</h2>";
    // On vérifie si l'utilisateur est connecté pour afficher ses commandes antérieurs
    if (isset($_SESSION["nom"]))
    {
        if (isset($commandes) && count($commandes) > 0 && $commandes != null)
        {
            // On affiche chaque commande passée
            foreach ($commandes as $commande)
            {
                echo "<commande><h3>Commande n°".$commande->id."</h3>";
                $dateC = new DateTime($commande->dateheure);
                $dateC = $dateC->format('l j F Y à H\\hi');
                
                $dateR = new DateTime($commande->dateheureretrait);
                $dateR = $dateR->format('l j F Y à H\\hi');
                echo "Passée le ".$dateC."<br>";
                // On vérifie si la commande est prête ou non
                if ($commande->prepareok == false)
                {
                    echo "Votre commande n'est pas encore prête<br>Vous pourrez la récupérer le ".$dateR;
                }
                else
                {
                    // Sinon on vérifie si la commande a été récupérée ou non
                    if ($commande->dateheureretrait > now() || $commande->livreok == false)
                    {
                        echo "À récupérer le ".$dateR;
                    }
                    else
                    {
                        echo "Récupérée le ".$dateR."";
                    }
                }
                
                echo "<sep></sep>";

                $total = 0;
                $nbArticles = 0;

                // On affiche chaque produit de la commande
                foreach ($commande->produits as $article)
                {
                    echo "<a href=". url('/') ."/produit/".$article->id."><article><img src='".url('/')."/images/images/".$article->id.".jpg'><div><p>".$article->libelle."</p><prix>".$article->prix."€</prix><div>x".$article->pivot->quantite."</article></a>";
                    echo "<sep></sep>";
                    $total +=$article->prix * $article->pivot->quantite;
                    $nbArticles += $article->pivot->quantite;
                }
                // On affiche le prix et le nombre d'article de la commande
                echo "Nombre d'articles: ".$nbArticles."<br>";
                echo "Total de la commande: ".$total."€<br><br>";
                echo "</commande>";
            }
        }
        else
        {
            echo "Vous n'avez pas encore passé de commande";
        }
    }
    else
    {
        echo "<h3>Connectez vous pour afficher vos commandes antérieurs</h3>";
        echo "<a href=connexion>Se connecter -></a>";
    }
?>

<?php
    include("includes/fin.php");
?>