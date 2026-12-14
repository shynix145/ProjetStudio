// Retournement des badges
// - mobile : un appui retourne la carte
// - PC (souris) : le survol suffit (géré en CSS), le clic ne fait rien
// - clavier : Entrée ou Espace retourne la carte partout
// Écouteurs posés sur la page entière : ils marchent aussi pour les copies
// de badges créées par js/swipe.js (défilement en boucle).
const estPcSouris = window.matchMedia('(hover: hover) and (min-width: 768px)');

document.addEventListener('click', (evenement) => {
    const carte = evenement.target.closest('.badge-carte');
    // un clic sur un lien (portfolio, réseau, email) ne retourne pas la carte
    // en vue tableau, un clic ouvre le badge dans le swipe (js/swipe.js)
    if (!carte || evenement.target.closest('a') || estPcSouris.matches || carte.closest('.swipe--tableau')) {
        return;
    }
    carte.classList.toggle('est-retourne');
});

document.addEventListener('keydown', (evenement) => {
    const carte = evenement.target.closest?.('.badge-carte');
    if (carte && (evenement.key === 'Enter' || evenement.key === ' ')) {
        evenement.preventDefault();
        carte.classList.toggle('est-retourne');
    }
});
