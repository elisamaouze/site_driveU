<?php
    include("includes/debut.php");
?>

<h1>Connexion</h1>
Si vous n'avez pas encore de compte, inscrivez-vous vous ici: <br><br>
<a href="inscription">S'inscrire-></a>
<br><br>

<!-- Formulaire de connexion -->
<form action="connecter" method="post">
    <input type = "hidden" name = "_token" value = "<?php echo csrf_token() ?>"/>

    <label for="mail">Mail</label>
    <input id="mail" name="mail" type="email" required>
    <br>
    <label for="motDePasse">Mot de passe</label>
    <input id="motDePasse" name="motDePasse" type="password" required>
    <br><br><br>

    <button>Se connecter</button>
</form>

<?php
    include("includes/fin.php");
?>