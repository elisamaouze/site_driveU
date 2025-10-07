<?php
    // Redirige à la page de connexion si l'utilisateur n'est pas connecté
    if (!isset($_SESSION['nom']))
    {
        header('Location:'. url('/') .'/connexion');
        exit();
    }

    include("includes/debut.php");

?>

<h1>Compte</h1>

<a href="<?php echo url('/'); ?>/deconnecter"><img src=<?php echo url('/'); ?>/images/deconnecter.png width=10px>Se déconnecter -></a>

<h2>Vos informations personnelles</h2>
<h3>Identité</h3>
<?php
    // Affiche les informations à propos de l'utilisateur
    echo"
    Nom: ".$client->nom."
    <br>Prénom: ".$client->prenom."

    <sep></sep>
    <h3>Coordonnées</h3>
    Téléphone: ".$client->telephone."
    <br>Mail: ".$client->mail."

    <sep></sep>
    <h3>Adresse et magasin</h3>
    Adresse: ".$client->adresse1."
    <br>Complément d'adresse: ".$client->adresse2."
    <br>Code postal: ".$client->codepostal."
    <br>Ville: ".$client->ville."
    <br><br>"
?>
Vous pouvez changer votre magasin par défaut ici: <br><br><a href="<?php echo url('/'); ?>/magasins">Tous les magasins</a>


<?php
    include("includes/fin.php");
?>