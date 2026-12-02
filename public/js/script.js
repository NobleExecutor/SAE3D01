// Graphiques de l'application, dessinés avec la bibliothèque Chart.js
// (chargée dans app/view/gabarit.php avant ce fichier).
// Pour l'instant, les valeurs sont écrites en dur : plus tard, elles viendront de la base de données.

// Couleurs de la charte (les mêmes que dans css/style.css)
const couleurs = {
    miel: "#F2C35F",
    succes: "#80C262",
    danger: "#F66552",
    creme: "#FFEAC8",
    gris: "#61607C"
};

// Dates des 6 relevés affichés
const dates = ["04/10 8h", "04/10 20h", "05/10 8h", "05/10 20h", "06/10 8h", "06/10 20h"];

// Petite courbe sans axes ni légende (cartes des ruches, mini-courbes du détail)
function petiteCourbe(id, valeurs, couleur) {
    const canvas = document.getElementById(id);

    // Si le canvas n'existe pas sur cette page, on ne fait rien
    if (canvas == null) {
        return;
    }

    new Chart(canvas, {
        type: "line",
        data: {
            labels: dates,
            datasets: [{
                data: valeurs,
                borderColor: couleur,
                backgroundColor: couleur + "33", // même couleur, transparente (33 = 20 % d'opacité)
                fill: true,
                tension: 0.4,
                pointRadius: 0,
                borderWidth: 2
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            },
            scales: {
                x: { display: false },
                y: { display: false }
            }
        }
    });
}

// Tableau de bord : une courbe du poids par ruche
petiteCourbe("courbe-ruche-1", [15.5, 15.7, 15.4, 15.6, 15.8, 15.6], couleurs.miel);
petiteCourbe("courbe-ruche-2", [15.3, 15.5, 15.2, 15.4, 15.6, 15.4], couleurs.miel);
petiteCourbe("courbe-ruche-3", [15.0, 15.2, 14.9, 15.1, 15.3, 15.1], couleurs.miel);

// Détail d'une ruche : mini-courbes
petiteCourbe("courbe-temperature", [22, 23, 21, 22, 20, 21], couleurs.danger);
petiteCourbe("courbe-humidite", [81, 80, 83, 85, 80, 82], couleurs.creme);
petiteCourbe("courbe-frequence", [213, 222, 205, 244, 242, 233], couleurs.succes);

// Détail d'une ruche : grand graphique du poids, avec axes et points
const graphiquePoids = document.getElementById("graphique-poids");

if (graphiquePoids != null) {
    new Chart(graphiquePoids, {
        type: "line",
        data: {
            labels: dates,
            datasets: [{
                label: "Poids (kg)",
                data: [15.5, 15.7, 15.4, 15.6, 15.8, 15.6],
                borderColor: couleurs.miel,
                backgroundColor: couleurs.miel + "26",
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: couleurs.miel,
                borderWidth: 2
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: couleurs.creme, font: { family: "Atkinson Hyperlegible Mono" } }
                },
                y: {
                    grid: { color: couleurs.gris + "66" },
                    ticks: { color: couleurs.creme, font: { family: "Atkinson Hyperlegible Mono" } }
                }
            }
        }
    });
}
