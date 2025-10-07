<?php
    session_start();
?>
<!-- Template du haut de page fixe sur tout le site -->

<!DOCTYPE html>
<html lang="fr">
    <head> 
        <title>Drive Super U</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="<?php echo url('/'); ?>/css/style.css" rel="stylesheet">
        <link rel="icon" href="<?php echo url('/'); ?>/images/logo.ico">
    </head>
    
    <navh>
        <!-- Logo -->
        <a href="<?php echo url('/'); ?>/">
            <img src='<?php echo url('/'); ?>/images/superu.png' width="100px">
        </a>
        
        <!-- Barre de recherche -->
        <form method="get" action="<?php echo url('/'); ?>/recherche">
            <input type="text" name="recherche" placeholder="Recherchez un produit" required>
            <button><img src='<?php echo url('/'); ?>/images/loupe.png' width="10px"></button>
        </form>

        <!-- Affichage du nom et des commandes si l'utilisateur est identifié -->
        <!-- Affichage du bonton pour se connecter sinon -->
        <?php
            if (!isset($_SESSION["panier"]))
            {
                $_SESSION["panier"] = [];
            }

            $url = url('/');
            if (isset($_SESSION["nom"]))
            {
                $nom = $_SESSION["nom"]." ".$_SESSION["prenom"][0].".";
                echo ("<div><a href=$url/compte>$nom</a>");
                echo ("<a href=$url/commande>Commandes</a></div>");
            }
            else
            {
                echo ("<a href=$url/connexion>Se connecter</a>");
            }
        ?>
    </navh>
    
    <navh>
        <!-- Affichage des liens dans la seconde barre -->
        <a href="<?php echo url('/'); ?>/catalogue">
            Catalogue
        </a>
        <a href="<?php echo url('/'); ?>/magasins">
            Magasins
        </a>
        <a href="<?php echo url('/'); ?>/panier ">
            <!-- Affichage du nombre de produits dans le panier -->
            Panier (<?php echo count($_SESSION["panier"]); ?>)
        </a>
    </navh>

    <body>
        <contenu>