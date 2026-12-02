<?php
$titre = "Connexion";
$afficherMenu = false;
$pageActive = "";
ob_start();
?>

<section class="connexion">
    <h1 class="connexion__titre">Connexion</h1>

    <form class="formulaire connexion__formulaire" method="post" action="index.php?action=login">
        <div class="formulaire__groupe">
            <div class="champ">
                <label class="champ__label" for="email">Adresse e-mail</label>
                <input class="champ__saisie" type="email" id="email" name="email"
                    placeholder="jean.apiculteur@exemple.fr" required>
            </div>

            <div class="champ">
                <label class="champ__label" for="mdp">Mot de passe</label>
                <input class="champ__saisie" type="password" id="mdp" name="mdp"
                    placeholder="••••••••••" required>
                <a class="lien connexion__oubli" href="index.php?action=motDePasseOublie">Mot de passe oublié ?</a>
            </div>
        </div>

        <div class="connexion__actions">
            <button type="submit" class="bouton bouton--primaire bouton--large">Se connecter</button>
            <p class="connexion__inscription">
                Pas encore de compte ?
                <a class="lien lien--fort" href="index.php?action=inscription">Créer un compte</a>
            </p>
        </div>
    </form>
</section>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
