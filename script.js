
const cases = document.querySelectorAll(".case");
const touches = document.querySelectorAll(".clavier button:not(.special)");

const tryInput = document.querySelector("#tryInput");
const nbTentatives = document.querySelector("#nb_tentatives");
const formJeu = document.querySelector("#formJeu");
const toucheEntree = document.querySelector("#toucheEntree");
const effacer = document.querySelector("#effacer");
const valider = document.querySelector("#valider");

// Nombre de tentatives déjà effectuées
let ligneActuelle = Number(nbTentatives.value);
// Position de la lettre dans la ligne actuelle
let position = 0;

// Vérifie si la partie est terminée
let termine = formJeu.dataset.termine === "1";

// Vérifie si la partie est terminée
if (termine || ligneActuelle >= 6) {
    touches.forEach(touche => touche.disabled = true);
    toucheEntree.disabled = true;
    effacer.disabled = true;
}

// Fonction pour ajouter une lettre
function ajouterLettre(lettre) {

    // Vérifie qu'il reste de la place
    if (position < 6 && !termine) {

        // Calcule la position dans les 36 cases
        let index = ligneActuelle * 6 + position;

        // Affiche la lettre
        cases[index].textContent = lettre;

        // Passe à la case suivante
        position++;

        // Récupère les lettres de la ligne actuelle
        mettreAJourMot();
    }
}

// Met à jour le champ caché envoyé à PHP
function mettreAJourMot() {

    let debut = ligneActuelle * 6;

    tryInput.value = Array.from(cases)
        .slice(debut, debut + 6)
        .map(c => c.textContent)
        .join("");
}

// Fonction pour effacer une lettre
function effacerLettre() {

    if (position > 0 && !termine) {

        position--;

        let index = ligneActuelle * 6 + position;

        cases[index].textContent = "";

        mettreAJourMot();
    }
}

// Clavier virtuel
touches.forEach(touche => {

    touche.addEventListener("click", () => {
        ajouterLettre(touche.textContent);
    });

});

// Clavier physique
document.addEventListener("keydown", event => {

    if (termine) return;

    // Saisie d'une lettre
    if (/^[a-zA-Z]$/.test(event.key)) {
        ajouterLettre(event.key.toUpperCase());
    }

    // Effacer une lettre
    if (event.key === "Backspace") {
        effacerLettre();
    }

    // Valider avec la touche Entrée
    if (event.key === "Enter") {
        event.preventDefault();
        validerMot();
    }

});

// Bouton effacer du clavier virtuel
effacer.addEventListener("click", effacerLettre);

// Fonction de validation
function validerMot() {

    if (termine) return;

    if (tryInput.value.length === 6) {
        nbTentatives.value = ligneActuelle + 1;
        formJeu.requestSubmit(valider);

    } else {

        alert("Tu dois saisir exactement 6 lettres.");

    }
}

// Bouton Entrée du clavier virtuel
toucheEntree.addEventListener("click", validerMot);
