<?php
// Routeur : toutes les pages passent par index.php
// La page à afficher est choisie avec le paramètre "action" de l'URL (ex. index.php?action=connexion)

require_once "../app/controller/controller.php";

try {
    if (isset($_GET["action"])) {
        if ($_GET["action"] == "accueil") {
            accueil();
        } else if ($_GET["action"] == "connexion") {
            connexion();
        } else if ($_GET["action"] == "ruche") {
            ruche();
        } else if ($_GET["action"] == "ajouterRuche") {
            ajouterRuche();
        } else {
            throw new Exception("Action non valide");
        }
    } else {
        // Pas d'action dans l'URL : page d'accueil (tableau de bord)
        accueil();
    }
} catch (Exception $e) {
    erreur($e->getMessage());
}
