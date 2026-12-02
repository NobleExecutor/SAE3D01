<?php
// Contrôleur : une fonction par page, appelée par le routeur (public/index.php)
// Pour l'instant, les vues contiennent des données écrites en dur : pas encore d'appel au modèle.

// Page d'accueil : tableau de bord
function accueil()
{
    require "../app/view/tableauDeBordView.php";
}

// Page de connexion
function connexion()
{
    require "../app/view/connexionView.php";
}

// Détail d'une ruche
function ruche()
{
    require "../app/view/rucheDetailView.php";
}

// Formulaire d'ajout d'une ruche
function ajouterRuche()
{
    require "../app/view/ajouterRucheView.php";
}

// Page d'erreur
function erreur($message)
{
    require "../app/view/erreurView.php";
}
