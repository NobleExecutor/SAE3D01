<?php
$titre = "Ruche #000001";
$afficherMenu = true;
$pageActive = "ruches";
ob_start();
?>

<div class="page page--serree">
    <nav class="fil-ariane">
        <ol>
            <li><a href="index.php?action=ruches">Mes ruches</a></li>
            <li class="actif">Ruche #000001</li>
        </ol>
    </nav>

    <header class="page__entete">
        <div class="page__titres">
            <div class="detail__titre">
                <img src="assets/hexagone-miel.svg" alt="" width="48">
                <h1 class="page__titre">Ruche #000001</h1>
                <span class="badge badge--succes">OK</span>
            </div>
            <p class="detail__dernier">
                Dernier relevé : <span class="ton-miel">06/10/2026, à 20h00</span>
            </p>
        </div>

        <div class="page__actions">
            <form method="post" action="index.php?action=synchroniserRuche">
                <input type="hidden" name="serie" value="000001">
                <button type="submit" class="bouton bouton--primaire">
                    <img src="assets/actualiser.svg" alt="" width="20">
                    Mettre à jour
                </button>
            </form>
            <form method="post" action="index.php?action=supprimerRuche">
                <input type="hidden" name="serie" value="000001">
                <button type="submit" class="bouton bouton--secondaire">
                    <img src="assets/supprimer.svg" alt="" width="20">
                    Supprimer
                </button>
            </form>
        </div>
    </header>

    <div class="detail__filtres">
        <nav class="segments">
            <a class="segments__item actif" href="index.php?action=ruche&periode=quotidien">Quotidien</a>
            <a class="segments__item" href="index.php?action=ruche&periode=hebdomadaire">Hebdomadaire</a>
            <a class="segments__item" href="index.php?action=ruche&periode=mensuel">Mensuel</a>
        </nav>
        <p class="detail__periode">Période : 04/10/2026 → 06/10/2026 · 6 relevés</p>
    </div>

    <!-- Dernières valeurs mesurées -->
    <ul class="grille-kpi">
        <li class="carte carte-kpi">
            <div class="carte-kpi__haut">
                <span class="carte-kpi__libelle">Température</span>
                <img src="assets/hexagone-succes.svg" alt="" width="19">
            </div>
            <span class="carte-kpi__valeur ton-succes">21 °C</span>
            <span class="carte-kpi__detail ton-succes">+1 °C</span>
        </li>
        <li class="carte carte-kpi">
            <div class="carte-kpi__haut">
                <span class="carte-kpi__libelle">Poids</span>
                <img src="assets/hexagone-miel.svg" alt="" width="19">
            </div>
            <span class="carte-kpi__valeur ton-miel">15,6 kg</span>
            <span class="carte-kpi__detail ton-danger">−0,2 kg</span>
        </li>
        <li class="carte carte-kpi">
            <div class="carte-kpi__haut">
                <span class="carte-kpi__libelle">Humidité</span>
                <img src="assets/hexagone-succes.svg" alt="" width="19">
            </div>
            <span class="carte-kpi__valeur ton-succes">82 %</span>
            <span class="carte-kpi__detail ton-succes">+2 %</span>
        </li>
        <li class="carte carte-kpi">
            <div class="carte-kpi__haut">
                <span class="carte-kpi__libelle">Fréquence</span>
                <img src="assets/hexagone-danger.svg" alt="" width="19">
            </div>
            <span class="carte-kpi__valeur ton-danger">233 Hz</span>
            <span class="carte-kpi__detail ton-danger">−9 Hz</span>
        </li>
    </ul>

    <div class="detail__rangee">
        <section class="carte carte-graphique">
            <div class="carte-graphique__titres">
                <h2 class="carte__titre">Évolution du poids</h2>
                <p class="carte-graphique__bornes">min 15,4 kg · max 15,8 kg</p>
            </div>
            <!-- Graphique dessiné par Chart.js (voir public/js/script.js) -->
            <div class="grand-graphique">
                <canvas id="graphique-poids"></canvas>
            </div>
        </section>

        <section class="carte carte-localisation">
            <h2 class="carte__titre">Localisation</h2>
            <div class="carte-plan carte-plan--petite">
                <img class="carte-plan__fond" src="assets/carte.svg" alt="">
                <img class="repere" src="assets/repere.svg" alt="" width="52">
            </div>
            <dl class="carte-localisation__coordonnees">
                <div>
                    <dt>Lat.</dt>
                    <dd>47.769622</dd>
                </div>
                <div>
                    <dt>Lon.</dt>
                    <dd>7.270559</dd>
                </div>
            </dl>
            <a class="lien" href="https://www.openstreetmap.org/?mlat=47.769622&mlon=7.270559#map=16/47.769622/7.270559" target="_blank">
                Ouvrir dans la carte →
            </a>
        </section>
    </div>

    <ul class="grille-mini-courbes">
        <li class="carte carte-mini">
            <div class="carte-mini__haut">
                <span class="carte-mini__libelle">Température</span>
                <span class="carte-mini__valeur">21 °C</span>
            </div>
            <div class="mini-courbe">
                <canvas id="courbe-temperature"></canvas>
            </div>
        </li>
        <li class="carte carte-mini">
            <div class="carte-mini__haut">
                <span class="carte-mini__libelle">Humidité</span>
                <span class="carte-mini__valeur">82 %</span>
            </div>
            <div class="mini-courbe">
                <canvas id="courbe-humidite"></canvas>
            </div>
        </li>
        <li class="carte carte-mini">
            <div class="carte-mini__haut">
                <span class="carte-mini__libelle">Fréquence</span>
                <span class="carte-mini__valeur">233 Hz</span>
            </div>
            <div class="mini-courbe">
                <canvas id="courbe-frequence"></canvas>
            </div>
        </li>
    </ul>

    <section class="carte">
        <h2 class="carte__titre tableau__titre">Historique des relevés</h2>
        <div class="tableau__defilement">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Température</th>
                        <th>Poids</th>
                        <th>Humidité</th>
                        <th>Fréquence</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>06/10/2026 20:00</th>
                        <td>21 °C</td>
                        <td>15,6 kg</td>
                        <td>82 %</td>
                        <td>233 Hz</td>
                    </tr>
                    <tr>
                        <th>06/10/2026 08:00</th>
                        <td>20 °C</td>
                        <td>15,8 kg</td>
                        <td>80 %</td>
                        <td>242 Hz</td>
                    </tr>
                    <tr>
                        <th>05/10/2026 20:00</th>
                        <td>22 °C</td>
                        <td>15,6 kg</td>
                        <td>85 %</td>
                        <td>244 Hz</td>
                    </tr>
                    <tr>
                        <th>05/10/2026 08:00</th>
                        <td>21 °C</td>
                        <td>15,4 kg</td>
                        <td>83 %</td>
                        <td>205 Hz</td>
                    </tr>
                    <tr>
                        <th>04/10/2026 20:00</th>
                        <td>23 °C</td>
                        <td>15,7 kg</td>
                        <td>80 %</td>
                        <td>222 Hz</td>
                    </tr>
                    <tr>
                        <th>04/10/2026 08:00</th>
                        <td>22 °C</td>
                        <td>15,5 kg</td>
                        <td>81 %</td>
                        <td>213 Hz</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php
$contenu = ob_get_clean();
require "gabarit.php";
