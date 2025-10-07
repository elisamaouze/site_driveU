<!-- Template du bas de page fixe sur tout le site -->
        </contenu>
    </body>
    <navb>
        <sous-menu>
            <p>Produits</p>
            <!-- Affichage des liens vers les pages de la catégorie Produits -->
            <a href="<?php echo url('/'); ?>/catalogue">Catalogue <img src="<?php echo url('/') ?>/images/catalogue.png" width=15px></a><br>
            <a href="<?php echo url('/'); ?>/recherche">Rechercher un produit <img src='<?php echo url('/'); ?>/images/loupe.png' width="10px"></a><br>
        </sous-menu>
        <sous-menu>
            <p>Magasins</p>
            <!-- Affichage des liens vers les pages de la catégorie Magasin -->
            <a href="<?php echo url('/'); ?>/magasins">Tous les magasins <img src="<?php echo url('/') ?>/images/magasin.png" width=15px></a> <br>
            <?php
                $url = url('/');
                if (isset($_SESSION["magasin"]))
                {
                    echo ("<a href=$url/magasin/$_SESSION[magasin]>Mon magasin <img src=$url/images/localisation.png width=15px></a>");
                }
                else
                {
                    echo ("<a href=$url/connexion>Mon magasin <img src=$url/images/localisation.png width=15px></a>");
                }
                ?>
        </sous-menu>
        <sous-menu>
            <p>Utilisateur</p>
            <!-- Affichage des liens vers les pages de la catégorie Utilisateur en fonction de s'il est connecté ou non -->
            <?php
                $url = url('/');
                // On compte le nombre de produits dans le panier
                $nombreDeProduits = count($_SESSION['panier']);
                if (isset($_SESSION["nom"]))
                {
                    // L'utilisateur est connecté, donc on lui donne accès à son compte, son panier et ses commandes
                    $initialePrenom = $_SESSION["prenom"][0];
                    echo ("<a href=$url/compte>$_SESSION[nom] $initialePrenom </a><a href=$url/deconnecter> <img src=$url/images/deconnecter.png width=15px></a><br>");
                    echo ("<a href=$url/panier>Panier ($nombreDeProduits) <img src=$url/images/panier.png width=15px></a><br>");
                    echo ("<a href=$url/commande>Commandes <img src=$url/images/voiture.png width=15px></a>");
                }
                else
                {
                    // L'utilisateur n'est pas connecté, donc on lui donne un accès à la connexion, l'inscription et au panier
                    echo ("<a href=$url/connexion>Se connecter <img src=$url/images/deconnecter.png width=15px></a><br>");
                    echo ("<a href=$url/inscription>S'inscrire <img src=$url/images/utilisateur.png width=15px></a><br>");
                    echo ("<a href=$url/panier>Panier ($nombreDeProduits) <img src=$url/images/panier.png width=15px></a><br>");
                }
            ?>
        </sous-menu>
    </navb>

    <navb>
        © Super U - <?php echo date('Y'); ?> - Maouze Elisa & Rochette Dimitri
    </navb>
</html>