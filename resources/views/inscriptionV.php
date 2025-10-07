<?php
    include("includes/debut.php");
?>

<h1>Inscription</h1>
Si vous avez déjà un compte, connectez vous ici: <br><br>
<a href="connexion">Se connecter -></a>
<br><br><br>

<!-- Formulaire d'insrciption -->
<form action="inscrire" method="post">
    <input type = "hidden" name = "_token" value = "<?php echo csrf_token() ?>" />
    <label for="nom">Nom</label>
    <input id="nom" name="nom" required>
    <label for="prenom">Prénom</label>
    <input id="prenom" name="prenom" required>
    <br><br><br>

    <label for="adresse">Adresse</label>
    <input id="adresse" name="adresse"required>
    <label for="complementAdresse">Complément d'adresse</label>
    <input id="complementAdresse" name="complementAdresse"><br>
    <label for="codePostal">Code postal</label>
    <input id="codePostal" name="codePostal"required>
    <label for="ville">Ville</label>
    <input id="ville" name="ville" required>
    <br><br><br>
    
    <label for="telephone">Téléphone</label>
    <input id="telephone" name="telephone" required>
    <label for="mail">Mail</label>
    <input id="mail" name="mail" type="email" required>
    <br><br><br>
    
    <label for="motDePasse">Mot de passe</label>
    <input id="motDePasse" name="motDePasse" type="password" required>
    <br><br><br>

    <button>S'inscrire</button>
</form>

<?php
    include("includes/fin.php");
?>