<?php
    include("includes/debut.php");
?>

<h1>Recherche</h1>

<?php
    // On vérifie si la recherche est vide ou non et qu'il y a des produits à afficher
    if (!isset($recherche) || $produits->count() == 0)
    {
        echo("
        <form method=get action=".url('/')."/recherche>
            <input type=text name=recherche placeholder='Recherchez un produit' required>
        </form>
        ");
    }
    else
    {
        echo("
        <form method=get action=".url('/')."/recherche>
            <input type=text name=recherche placeholder='Effectuez une nouvelle recherche' required>
        </form>
        ");
        
    }


    // On vérifie si le résultat de la recherche est vide ou non
    if (isset($produits))
    {

        echo "Résultats: ".$nbProduits."</h2><grille>";
        foreach ($produits as $produit)
        {
            echo ("<a href=produit/".$produit->id." id=p".$produit->id."><article><img src='".url('/')."/images/images/".$produit->id.".jpg'><p>".$produit->libelle."</p><prix>".$produit->prix."€</prix></article></a>");
        }
        echo "</grille><br><pagination>";

        // S'il y a plus de 50 produits, affiche la pagination
        if ($nbProduits > 50)
        {
            // Si la page est supérieure à 0, affiche le lien vers la page précédente
            if (isset($_GET["page"]) && $_GET["page"] > 0)
            {
                $pageP = ($page -1);
                echo "<a href=".url('/')."/recherche?recherche=".$recherche."&page=".$pageP."><- Précédente (".$pageP.")</a>";
            }
            echo "<a>".$page."</a>";
            // Si le nombre de produits restant est supérieur à 50, affiche le lien vers la page suivante
            if ($nbProduits - (50*$page) > 50)
            {
                $pageS = ($page +1);
                echo "<a href=".url('/')."/recherche?recherche=".$recherche."&page=".$pageS.">Suivante (".$pageS.")-></a>";
            }
        }
        echo "</pagination>";
    }
    else
    {
        echo "0 )";
    }
?>

<?php
    include("includes/fin.php");
?>