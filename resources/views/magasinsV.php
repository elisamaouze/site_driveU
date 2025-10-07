<?php

use App\Models\magasin;

    include("includes/debut.php");
?>

<h1>Magasins</h1>
<h2>Trouvez le magasin le plus proche de chez vous</h2>

<!-- Formulaire permettant de retrouver un magasin en fonction de sa ville, de son code postal ou de son adresse -->
<form action="<?php echo url('/'); ?>/magasins" method="get">
    <input name="recherche" placeholder="Ville, code postal, adresse...">
</form>
<sep></sep>
<br>
<grille>
    <?php
        // Affiche tous les magasins existants
        foreach ($magasins as $magasin)
        {
            // Vérifie si l'utilisateur est connecté ou non
            if (isset($_SESSION["id"]))
            {
                // Vérifie si le magasin courant est identique au magasin par défaut de l'utilisateur
                if (isset($_SESSION["magasin"]) && $_SESSION["magasin"] == $magasin->id)
                {
                    echo "<a>
                    <article>
                    ".$magasin->ville."
                    <prix>".$magasin->codepostal."</prix>
                    $magasin->adresse1<br>
                    <em>Magasin par défaut</em>
                    </article>
                    
                    </a>
                    ";
                }
                else
                {
                    $id = $_SESSION["id"];
                    $token = csrf_token();
                    // Affiche les informations du magasin ainsi qu'un formulaire permettant de définir le magasin par défaut pour l'utilisateur
                    echo "<a>
                    <article>
                    ".$magasin->ville."
                    <prix>".$magasin->codepostal."</prix>
                    $magasin->adresse1
                    </article>
                    <form method=post action=changerMagasin>
                    <input type =hidden name =_token value =$token>
                    <input name=magasin_id value=$magasin->id hidden>
                    <input name=id value=$id hidden>
                    <button>
                    Définir par défaut
                    </button>
                    </form>
                    </a>
                    ";
                }
            }
            else
            {
                echo "<a>
                <article>
                ".$magasin->ville."
                <prix>".$magasin->codepostal."</prix>
                $magasin->adresse1
                
                </article>
                </a>
                ";
            }
        }
    ?>
</grille>

<?php
    if (!isset($_SESSION["id"]))
    {
        echo "<br>Pour définir votre magasin par défaut, vous devez d'abord vous <a href=connexion>connecter</a>";
    }

    include("includes/fin.php");
?>