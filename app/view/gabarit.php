<?php
// Gabarit commun à toutes les pages
// Chaque vue définit avant de l'inclure :
// - $titre        : titre de l'onglet du navigateur
// - $afficherMenu : true pour afficher la barre latérale, false sinon (page de connexion)
// - $pageActive   : entrée du menu mise en avant ("accueil", "ruches", "ajouterRuche" ou "compte")
// - $contenu      : le HTML de la page, récupéré avec ob_start() / ob_get_clean()
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> · HiveStats</title>
    <link rel="icon" href="assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/style.css">
    <!-- Chart.js : bibliothèque pour dessiner les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js" defer></script>
    <script src="js/script.js" defer></script>
</head>

<body class="<?= $afficherMenu ? "page-app" : "page-seule" ?>">

    <?php if ($afficherMenu) { ?>
        <aside class="sidebar">
            <a class="sidebar__marque" href="index.php?action=accueil">
                <img src="assets/logo.svg" alt="" width="52" height="52">
                <span class="sidebar__marque-texte">
                    <span class="sidebar__nom">HiveStats</span>
                    <span class="sidebar__slogan">suivi de ruches</span>
                </span>
            </a>

            <nav class="sidebar__nav">
                <ul class="nav">
                    <li>
                        <a class="nav__lien <?= $pageActive == "accueil" ? "actif" : "" ?>" href="index.php?action=accueil">
                            <img src="assets/hexagone-<?= $pageActive == "accueil" ? "fonce" : "miel" ?>.svg" alt="" width="16">
                            Tableau de bord
                        </a>
                    </li>
                    <li>
                        <a class="nav__lien <?= $pageActive == "ruches" ? "actif" : "" ?>" href="index.php?action=ruches">
                            <img src="assets/hexagone-<?= $pageActive == "ruches" ? "fonce" : "miel" ?>.svg" alt="" width="16">
                            Mes ruches
                        </a>
                    </li>
                    <li>
                        <a class="nav__lien <?= $pageActive == "ajouterRuche" ? "actif" : "" ?>" href="index.php?action=ajouterRuche">
                            <img src="assets/hexagone-<?= $pageActive == "ajouterRuche" ? "fonce" : "miel" ?>.svg" alt="" width="16">
                            Ajouter une ruche
                        </a>
                    </li>
                </ul>

                <ul class="nav nav--bas">
                    <li>
                        <a class="nav__lien <?= $pageActive == "compte" ? "actif" : "" ?>" href="index.php?action=compte">
                            <img src="assets/hexagone-<?= $pageActive == "compte" ? "fonce" : "miel" ?>.svg" alt="" width="16">
                            Mon compte
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="carte-utilisateur">
                <span class="carte-utilisateur__avatar">JA</span>
                <div class="carte-utilisateur__texte">
                    <span class="carte-utilisateur__nom">Jean Apiculteur</span>
                    <a class="carte-utilisateur__deconnexion" href="index.php?action=deconnexion">Se déconnecter</a>
                </div>
            </div>
        </aside>
    <?php } ?>

    <main class="contenu">
        <?= $contenu ?>
    </main>

</body>

</html>
