<!-- afficher sur la page de l'article les dernières fois où il a été acheté par le client courant -->
<?php
    include("includes/debut.php");
?>

<h1>Produit</h1>

<produit>
    <?php
        // Affichage de l'image, du nom et du prix du produit
        echo "<img src='".url('/')."/images/images/".$produit->id.".jpg'><br>";
        echo "<desc><h1>".$produit->libelle."</h1>".$produit->prix."€";
    ?>
    <!-- Formulaire permettant d'ajouter une certaine quantité du produit au panier -->
    <form action="<?php echo url('/'); ?>/ajouterProduit" method="get">
        <input type="hidden" name="produit" value="<?php echo $produit->id; ?>">
        <input type="number" name="quantite" value="1">
        <button> <img src="<?php echo url('/'); ?>/images/panier.png"> Ajouter au panier</button>
    </form></desc></produit>
</produit>

<h1>Produits similaires</h1>
<grille>
    <?php
        // Affiche 50 produits dans le même rayon et dans la même famille
        foreach ($similaires as $similaire)
        {
            // On s'assure qu'on ne propose pas le produit actuellement affiché dans les produits similaire
            if ($similaire->id != $produit->id)
            {

                echo "<a href=". url('/') ."/produit/".$similaire->id."><article><img src='".url('/')."/images/images/".$similaire->id.".jpg'> <p>".$similaire->libelle."</p><prix>".$similaire->prix."€</prix></article></a>";
            }
        }
    ?>
</grille>

<?php
    include("includes/fin.php");
?>