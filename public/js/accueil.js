// Accueil : fondus entre les écrans (comme les transitions d'un diaporama).
// L'entrée est faite en CSS (_home.scss) ; ici on règle l'ordre d'apparition
// et la sortie en fondu. Sans JS, la page marche quand même (lien #choix).

const DUREE_SORTIE = 300; // même durée que $duree-sortie (_variables.scss)

const accueil = document.querySelector('.home');
const sansAnimation = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (accueil && !sansAnimation) {
    // 1. numéro de chaque élément : le CSS s'en sert pour les faire apparaître l'un après l'autre
    accueil.querySelectorAll('.home__ecran').forEach((ecran) => {
        [...ecran.children].forEach((element, i) => element.style.setProperty('--i', i));
    });

    // 2. mobile : "C'est parti !" -> l'écran de bienvenue s'efface, puis l'écran de choix apparaît
    const ecranBienvenue = accueil.querySelector('.home__ecran--bienvenue');
    const boutonDepart = ecranBienvenue?.querySelector('a[href="#choix"]');

    boutonDepart?.addEventListener('click', (evenement) => {
        evenement.preventDefault();
        ecranBienvenue.classList.add('home__ecran--sortie');
        setTimeout(() => {
            location.hash = 'choix'; // le CSS (:target) affiche l'écran de choix
            ecranBienvenue.classList.remove('home__ecran--sortie');
        }, DUREE_SORTIE);
    });

    // 3. les boutons qui quittent l'accueil : fondu de sortie, puis on change de page
    accueil.querySelectorAll('a[href^="?url="]').forEach((lien) => {
        lien.addEventListener('click', (evenement) => {
            // Ctrl / Cmd / clic molette : on laisse le navigateur ouvrir un nouvel onglet
            if (evenement.ctrlKey || evenement.metaKey || evenement.shiftKey || evenement.button !== 0) {
                return;
            }
            evenement.preventDefault();
            accueil.classList.add('home--sortie');
            setTimeout(() => { location.href = lien.href; }, DUREE_SORTIE);
        });
    });

    // 4. retour arrière du navigateur : l'écran réapparaît (sinon il resterait transparent)
    window.addEventListener('pageshow', () => accueil.classList.remove('home--sortie'));
}
