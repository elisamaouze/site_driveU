<?php
    include("includes/debut.php");
?>

<!-- Scripts permetant de filtrer les produits affichés lors du clique sur un radio box sans avoir à recharger la page ni à valider le formulaire-->
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() 
    {
        var radios = document.getElementsByName('rayon');
        for (var i = 0; i < radios.length; i++) 
        {
            radios[i].onclick = function() 
            {
                document.getElementById("recherche").submit();
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() 
    {
        var radios = document.getElementsByName('famille');
        for (var i = 0; i < radios.length; i++) 
        {
            radios[i].onclick = function() 
            {
                document.getElementById("recherche").submit();
            }
        }
    });
</script>

<h1>Catalogue</h1>

<form action="catalogue" method="get" id="recherche" onclick="catalogue">
    <h2>Rayons</h2>
    <?php
        $select = false;
        // Affiche tous les rayons
        foreach ($rayons as $rayon)
        {
            // Affiche différemment le radio box séléctionné des autres radio box
            if (isset($_GET["rayon"]) && $_GET["rayon"] == $rayon->id)
            {
                echo "<tag>
                <input type=radio name=rayon id=r".$rayon->id." value=".$rayon->id." checked>
                <label for=r".$rayon->id.">
                <img src=". url('/')."/images/images/".$rayon->image.">".$rayon->libelle."
                </label>
                </tag>";
                $select = true;
            }
            else
            {
                echo "<tags>
                <input type=radio name=rayon id=r".$rayon->id." value=".$rayon->id.">
                <label for=r".$rayon->id."><img src=". url('/')."/images/images/".$rayon->image."> ". $rayon->libelle."</label>
                </tags>";;
            }
        }
        
        if (isset($familles))
        {
            
            echo "<h2>Familles</h2>";
            
            // Affiche toutes les familles du rayon séléctionné
            foreach ($familles as $famille)
            {
                // Affiche différemment le radio box séléctionné des autres radio box
                if (isset($_GET["famille"]) && $_GET["famille"] == $famille->id)
                {
                    echo "<tag>
                    <input type=radio name=famille id=f".$famille->id." value=".$famille->id." checked>
                    <label for=f".$famille->id.">
                    <img src=". url('/')."/images/images/".$famille->image.">".$famille->libelle."</label>
                    </label>
                    </tag>";
                }
                else
                {
                    echo "<tags>
                    <input type=radio name=famille id=f".$famille->id." value=".$famille->id.">
                    <label for=f".$famille->id.">
                    <img src=". url('/')."/images/images/".$famille->image.">".$famille->libelle."</label>
                    </label>
                    </tags>";
                }
            }
        }
    ?>
</form>

<sep></sep>

<h2>Produits (

<?php
    if (isset($produits))
    {
        echo $nbProduits." )</h2><grille>";

        // Affiche tous les produits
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
                echo "<a href=".url('/')."/catalogue?rayon=".$rayon_id."&famille=".$famille_id."&page=".$pageP."><- Précédente (".$pageP.")</a>";
            }
            echo "<a>".$page."</a>";
            // Si le nombre de produits restant est supérieur à 50, affiche le lien vers la page suivante
            if ($nbProduits - (50*$page) > 50)
            {
                $pageS = ($page +1);
                echo "<a href=".url('/')."/catalogue?rayon=".$rayon_id."&famille=".$famille_id."&page=".$pageS.">Suivante (".$pageS.")-></a>";
            }
        }
        echo "</pagination>";
    }
    else
    {
        echo "0 )";
    }
?>
</h2>
</grille>


<?php
    include("includes/fin.php");
?>