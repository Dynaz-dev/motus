
const cases = document.querySelectorAll(".case");
const touches = document.querySelectorAll(".clavier button:not(.special)");

const tryInput = document.querySelector("#tryInput");
const formJeu = document.querySelector("#formJeu");
const toucheEntree = document.querySelector("#toucheEntree");
const effacer = document.querySelector("#effacer");

let position = 0;

// Fonction pour ajouter une lettre
function ajouterLettre(lettre) {
    if (position < 6) {
        cases[position].textContent = lettre;
        position++;

        // On récupère les lettres affichées
        tryInput.value = Array.from(cases)
            .slice(0, 6)
            .map(c => c.textContent)
            .join("");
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
    if (/^[a-zA-Z]$/.test(event.key)) {
        ajouterLettre(event.key.toUpperCase());
    }

    if (event.key === "Backspace") {
        effacerLettre();
    }

    if (event.key === "Enter") {
        formJeu.requestSubmit();
    }
});

// Effacer une lettre
function effacerLettre() {
    if (position > 0) {
        position--;
        cases[position].textContent = "";

        tryInput.value = Array.from(cases)
            .slice(0, 6)
            .map(c => c.textContent)
            .join("");
    }
}

effacer.addEventListener("click", effacerLettre);

// Touche Entrée du clavier virtuel
toucheEntree.addEventListener("click", () => {
    formJeu.requestSubmit();
});
