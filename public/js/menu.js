// Menu de l'engrenage (PC) : <details> s'ouvre et se ferme seul au clic sur l'engrenage.
// Ici, on le ferme aussi quand on clique ailleurs ou qu'on appuie sur Échap.
const menu = document.querySelector('.entete__menu');

if (menu) {
    document.addEventListener('click', (evenement) => {
        if (menu.open && !menu.contains(evenement.target)) {
            menu.open = false;
        }
    });

    document.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'Escape' && menu.open) {
            menu.open = false;
            menu.querySelector('summary').focus();
        }
    });
}
