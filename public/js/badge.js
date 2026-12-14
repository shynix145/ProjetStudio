// Retournement des badges
// - mobile : un appui retourne la carte
// - PC (souris) : le survol suffit (géré en CSS), le clic ne fait rien
// - clavier : Entrée ou Espace retourne la carte partout
const estPcSouris = window.matchMedia('(hover: hover) and (min-width: 768px)');

document.querySelectorAll('.badge-carte').forEach((carte) => {
    carte.addEventListener('click', (evenement) => {
        // un clic sur un lien (portfolio, réseau, email) ne retourne pas la carte
        if (evenement.target.closest('a') || estPcSouris.matches) {
            return;
        }
        carte.classList.toggle('est-retourne');
    });

    carte.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'Enter' || evenement.key === ' ') {
            evenement.preventDefault();
            carte.classList.toggle('est-retourne');
        }
    });
});
