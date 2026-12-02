<?php
$titre = "Ajouter une ruche";
$afficherMenu = true;
$pageActive = "ajouterRuche";
ob_start();
?>

<div class="page page--formulaire">
    <nav class="fil-ariane fil-ariane--discret">
        <ol>
            <li><a href="index.php?action=ruches">Mes ruches</a></li>
            <li class="actif">Ajouter une ruche</li>
        </ol>
    </nav>

    <header class="page__titres">
        <h1 class="page__titre page__titre--creme">Ajouter une ruche</h1>
        <p class="page__sous-titre">Enregistrez une nouvelle ruche pour commencer à suivre ses données.</p>
    </header>

    <div class="ajout">
        <form class="carte ajout__formulaire" method="post" action="index.php?action=enregistrerRuche">
            <fieldset class="formulaire__bloc">
                <legend class="carte__titre">Informations</legend>

                <div class="champ">
                    <label class="champ__label" for="numero-serie">Numéro de série</label>
                    <input class="champ__saisie champ__saisie--fixe" type="text" id="numero-serie" value="000004" readonly>
                    <p class="champ__aide">Attribué automatiquement par l’application lors de l’enregistrement.</p>
                </div>

                <div class="champ">
                    <label class="champ__label" for="nom">Nom de la ruche (optionnel)</label>
                    <input class="champ__saisie" type="text" id="nom" name="nom" maxlength="50" placeholder="Ruche du verger">
                    <p class="champ__aide">Pour la reconnaître facilement. Sans nom, elle s’affiche avec son numéro.</p>
                </div>
            </fieldset>

            <hr class="separateur">

            <fieldset class="formulaire__bloc">
                <legend class="carte__titre">Emplacement</legend>

                <div class="carte-plan">
                    <img class="carte-plan__fond" src="assets/carte.svg" alt="">
                    <span class="carte-plan__repere">
                        <img class="repere" src="assets/repere.svg" alt="" width="52">
                        <span class="carte-plan__coordonnees">Position à définir</span>
                    </span>
                </div>

                <div class="formulaire__ligne">
                    <div class="champ">
                        <label class="champ__label" for="latitude">Latitude</label>
                        <input class="champ__saisie" type="number" id="latitude" name="latitude"
                            min="-90" max="90" step="0.000001" placeholder="47.769622" required>
                    </div>
                    <div class="champ">
                        <label class="champ__label" for="longitude">Longitude</label>
                        <input class="champ__saisie" type="number" id="longitude" name="longitude"
                            min="-180" max="180" step="0.000001" placeholder="7.270559" required>
                    </div>
                </div>
            </fieldset>

            <div class="ajout__actions">
                <a class="bouton bouton--secondaire" href="index.php?action=accueil">Annuler</a>
                <button type="submit" class="bouton bouton--primaire">Enregistrer la ruche</button>
            </div>
        </form>

        <aside class="ajout__aside">
            <section class="carte carte-aide">
                <h2 class="carte__titre carte-aide__titre">
                    <img src="assets/hexagone-miel.svg" alt="" width="25">
                    Bon à savoir
                </h2>
                <p>Le numéro de série (6 chiffres) est attribué automatiquement par l’application au moment de l’enregistrement.</p>
                <p>Le nom est facultatif : il sert seulement à reconnaître votre ruche dans l’application.</p>
                <p>Saisissez les coordonnées GPS de la ruche : elles sont transmises au service des capteurs.</p>
                <p>Dès l’enregistrement, les 30 derniers jours de relevés sont disponibles, puis 2 nouveaux relevés arrivent chaque jour (8 h et 20 h).</p>
            </section>

            <section class="carte carte-apercu">
                <h2 class="carte__titre">Aperçu</h2>
                <div class="carte-apercu__ruche">
                    <img src="assets/hexagone-miel.svg" alt="" width="32">
                    <div>
                        <p class="carte-apercu__nom">Ruche #000004</p>
                        <p class="carte-apercu__meta">#000004 · Position à définir</p>
                    </div>
                </div>
                <p class="carte-apercu__bonus">+ 30 jours d’historique à la création</p>
            </section>
        </aside>
    </div>
</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
