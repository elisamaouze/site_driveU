<?php
    include("includes/debut.php");
?>
    <!-- Affichage des liens (User story) disponibles sur le site -->
    <h1>Découvréz tous nos produits commandables sur le drive du magasin</h1>
    <a href="<?php echo url('/'); ?>/catalogue">Page des produits ></a>

    <sep></sep>

    <h1>Trouvez le magasin le plus proche de chez vous</h1>
    <a href="<?php echo url('/'); ?>/magasins">Page des magasins ></a>
    
    <sep></sep>

    <h1>Commandez des produits depuis chez vous</h1>
    <a href="<?php echo url('/'); ?>/commande">Page des commandes></a>

    <sep></sep>

    <h1>Validez votre panier</h1>
    <a href="<?php echo url('l')?>/panier">Page du panier</a>

<?php
    include("includes/fin.php");
?>