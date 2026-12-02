<?php
$titre = "Tableau de bord";
$afficherMenu = true;
$pageActive = "accueil";
ob_start();
?>

<div class="page">
    <div class="page__haut">
        <header class="page__entete">
            <div class="page__titres">
                <p class="page__salutation">Bonjour Jean,</p>
                <h1 class="page__titre">Vos ruches en un coup d’œil</h1>
            </div>
            <a class="bouton bouton--primaire" href="index.php?action=ajouterRuche">
                <img src="assets/plus.svg" alt="" width="20">
                Ajouter une ruche
            </a>
        </header>

        <!-- Indicateurs clés -->
        <ul class="grille-kpi">
            <li class="carte carte-kpi">
                <div class="carte-kpi__haut">
                    <span class="carte-kpi__libelle">Ruches suivies</span>
                    <img src="assets/hexagone-miel.svg" alt="" width="19">
                </div>
                <span class="carte-kpi__valeur">3</span>
                <span class="carte-kpi__detail ton-succes">3 ruches actives</span>
            </li>
            <li class="carte carte-kpi">
                <div class="carte-kpi__haut">
                    <span class="carte-kpi__libelle">Poids moyen</span>
                    <img src="assets/hexagone-miel.svg" alt="" width="19">
                </div>
                <span class="carte-kpi__valeur">15,4 kg</span>
                <span class="carte-kpi__detail ton-danger">−0,2 kg</span>
            </li>
            <li class="carte carte-kpi">
                <div class="carte-kpi__haut">
                    <span class="carte-kpi__libelle">Température moy.</span>
                    <img src="assets/hexagone-danger.svg" alt="" width="19">
                </div>
                <span class="carte-kpi__valeur">21 °C</span>
                <span class="carte-kpi__detail ton-succes">+1 °C</span>
            </li>
            <li class="carte carte-kpi">
                <div class="carte-kpi__haut">
                    <span class="carte-kpi__libelle">Alertes</span>
                    <img src="assets/hexagone-succes.svg" alt="" width="19">
                </div>
                <span class="carte-kpi__valeur">0</span>
                <span class="carte-kpi__detail ton-succes">Tout va bien</span>
            </li>
        </ul>
    </div>

    <section class="section">
        <div class="section__entete">
            <div class="section__gauche">
                <h2 class="section__titre">Mes ruches</h2>
                <nav class="segments">
                    <a class="segments__item actif" href="index.php?action=accueil&periode=quotidien">Quotidien</a>
                    <a class="segments__item" href="index.php?action=accueil&periode=hebdomadaire">Hebdomadaire</a>
                    <a class="segments__item" href="index.php?action=accueil&periode=mensuel">Mensuel</a>
                </nav>
            </div>
            <a class="lien" href="index.php?action=ruches">Voir toutes les ruches →</a>
        </div>

        <ul class="grille-ruches">
            <li class="carte carte-ruche">
                <div class="carte-ruche__entete">
                    <img src="assets/hexagone-miel.svg" alt="" width="32">
                    <h3 class="carte-ruche__titre">
                        <a class="carte-ruche__lien" href="index.php?action=ruche">Ruche #000001</a>
                    </h3>
                    <span class="badge badge--succes">OK</span>
                </div>
                <dl class="carte-ruche__mesures">
                    <div>
                        <dt>Température</dt>
                        <dd class="ton-succes">21 °C</dd>
                    </div>
                    <div>
                        <dt>Poids</dt>
                        <dd class="ton-miel">15,6 kg</dd>
                    </div>
                    <div>
                        <dt>Humidité</dt>
                        <dd class="ton-succes">82 %</dd>
                    </div>
                    <div>
                        <dt>Fréquence</dt>
                        <dd class="ton-danger">233 Hz</dd>
                    </div>
                </dl>
                <div class="mini-courbe">
                    <canvas id="courbe-ruche-1"></canvas>
                </div>
                <div class="carte-ruche__pied">
                    <span class="carte-ruche__date">06/10/2026 - 20h00</span>
                    <span class="carte-ruche__fleche">→</span>
                </div>
            </li>

            <li class="carte carte-ruche">
                <div class="carte-ruche__entete">
                    <img src="assets/hexagone-miel.svg" alt="" width="32">
                    <h3 class="carte-ruche__titre">
                        <a class="carte-ruche__lien" href="index.php?action=ruche">Ruche #000002</a>
                    </h3>
                    <span class="badge badge--succes">OK</span>
                </div>
                <dl class="carte-ruche__mesures">
                    <div>
                        <dt>Température</dt>
                        <dd class="ton-succes">22 °C</dd>
                    </div>
                    <div>
                        <dt>Poids</dt>
                        <dd class="ton-miel">15,4 kg</dd>
                    </div>
                    <div>
                        <dt>Humidité</dt>
                        <dd class="ton-succes">80 %</dd>
                    </div>
                    <div>
                        <dt>Fréquence</dt>
                        <dd class="ton-danger">228 Hz</dd>
                    </div>
                </dl>
                <div class="mini-courbe">
                    <canvas id="courbe-ruche-2"></canvas>
                </div>
                <div class="carte-ruche__pied">
                    <span class="carte-ruche__date">06/10/2026 - 20h00</span>
                    <span class="carte-ruche__fleche">→</span>
                </div>
            </li>

            <li class="carte carte-ruche">
                <div class="carte-ruche__entete">
                    <img src="assets/hexagone-miel.svg" alt="" width="32">
                    <h3 class="carte-ruche__titre">
                        <a class="carte-ruche__lien" href="index.php?action=ruche">Ruche #000003</a>
                    </h3>
                    <span class="badge badge--succes">OK</span>
                </div>
                <dl class="carte-ruche__mesures">
                    <div>
                        <dt>Température</dt>
                        <dd class="ton-succes">20 °C</dd>
                    </div>
                    <div>
                        <dt>Poids</dt>
                        <dd class="ton-miel">15,1 kg</dd>
                    </div>
                    <div>
                        <dt>Humidité</dt>
                        <dd class="ton-succes">84 %</dd>
                    </div>
                    <div>
                        <dt>Fréquence</dt>
                        <dd class="ton-danger">215 Hz</dd>
                    </div>
                </dl>
                <div class="mini-courbe">
                    <canvas id="courbe-ruche-3"></canvas>
                </div>
                <div class="carte-ruche__pied">
                    <span class="carte-ruche__date">06/10/2026 - 20h00</span>
                    <span class="carte-ruche__fleche">→</span>
                </div>
            </li>
        </ul>
    </section>

    <section class="section">
        <div class="section__entete">
            <h2 class="section__titre">Activité récente</h2>
            <a class="lien" href="index.php?action=notifications">Voir toutes les notifications →</a>
        </div>

        <div class="carte">
            <ul class="activites">
                <li class="activites__item">
                    <img src="assets/hexagone-gris.svg" alt="" width="12">
                    <span class="activites__message">Nouveau relevé reçu — Ruche #000001</span>
                    <span class="activites__date">06/10/2026 20:00</span>
                </li>
                <li class="activites__item">
                    <img src="assets/hexagone-gris.svg" alt="" width="12">
                    <span class="activites__message">Nouveau relevé reçu — Ruche #000002</span>
                    <span class="activites__date">06/10/2026 20:00</span>
                </li>
                <li class="activites__item">
                    <img src="assets/hexagone-succes.svg" alt="" width="12">
                    <span class="activites__message">Ruche #000003 ajoutée</span>
                    <span class="activites__date">05/10/2026 14:12</span>
                </li>
                <li class="activites__item">
                    <img src="assets/hexagone-danger.svg" alt="" width="12">
                    <span class="activites__message">Fréquence en baisse — Ruche #000001</span>
                    <span class="activites__date">05/10/2026 08:00</span>
                </li>
            </ul>
        </div>
    </section>
</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
