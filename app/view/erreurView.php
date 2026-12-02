<?php
$titre = "Erreur";
$afficherMenu = true;
$pageActive = "";
ob_start();
?>

<div class="page">
    <div class="page__titres">
        <h1 class="page__titre">Erreur</h1>
        <p class="page__sous-titre"><?= htmlspecialchars($message) ?></p>
    </div>
    <p><a class="lien" href="index.php?action=accueil">← Retour au tableau de bord</a></p>
</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
