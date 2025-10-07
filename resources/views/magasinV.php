<?php
    include("includes/debut.php");
?>

<h1>Mon magasin</h1>

<?php
    // Affiche les informations à propos du magasin par défaut de l'utilisateur
    if (isset($magasin))
    {
        echo "<h2>".$magasin->ville."</h2>";
        echo "<prix>".$magasin->codepostal." </prix>";
        echo $magasin->adresse1."<br>";
        echo "<em>Magasin par défaut</em><br><br>";
    }
    else
    {
        echo "<h2>Vous n'avez pas de magasin par défaut</h2>";
    }

    echo ("Changer ou définir votre magasin par défaut:  <a href=".url('/')."/magasins>Tous les magasins</a>");


    include("includes/fin.php");
?>