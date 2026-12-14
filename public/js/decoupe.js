// Découpe du badge : "Coupez le badge pour l'enregistrer !"
// - PC : la souris passe sur les pointillés de la lanière
// - téléphone : le doigt glisse sur les pointillés
// -> la lanière est coupée, la carte tombe, l'étudiant est ajouté aux favoris
//    (envoyé au serveur : FavorisControllers::ajouter, gardé en session PHP),
//    puis la carte revient.

const DUREE_CHUTE = 900;    // même durée que $duree-chute (_variables.scss)
const PAUSE = 300;          // petite pause avant que la carte revienne
const TOLERANCE = 14;       // px au-dessus / en dessous des pointillés qui comptent encore

const message = document.querySelector('.swipe-message');
let minuterieMessage = null;

// Les pointillés du badge du centre (hors vue tableau), s'il y en a
const ligneActive = () => document.querySelector(
    '.swipe:not(.swipe--tableau) .badge.est-actif:not(.est-coupe) .badge-decoupe'
);

// Le point (x, y) est-il sur les pointillés ?
// La zone .badge-decoupe est plus large que les pointillés : on mesure depuis son centre.
const surLaLigne = (zone, x, y) => {
    const rect = zone.getBoundingClientRect();
    const centreX = rect.left + rect.width / 2;
    const centreY = rect.top + rect.height / 2;
    const demiLargeur = parseFloat(getComputedStyle(zone, '::before').width) / 2;
    return Math.abs(x - centreX) <= demiLargeur && Math.abs(y - centreY) <= TOLERANCE;
};

// Envoie l'id au serveur (POST), sans recharger la page : la chute continue pendant ce temps
const ajouterAuxFavoris = (id) => {
    const donnees = new FormData();
    donnees.append('id', id);
    return fetch('?url=favori-ajouter', { method: 'POST', body: donnees })
        .then((reponse) => reponse.ok);
};

const afficherMessage = (texte) => {
    if (!message) return;
    message.textContent = texte;
    message.classList.add('est-visible');
    clearTimeout(minuterieMessage);
    minuterieMessage = setTimeout(() => message.classList.remove('est-visible'), 2500);
};

const couper = (badge) => {
    badge.classList.add('est-coupe');
    badge.querySelector('.badge-carte')?.classList.remove('est-retourne');

    ajouterAuxFavoris(badge.dataset.id)
        .then((reussi) => afficherMessage(reussi
            ? `${badge.dataset.prenom} est dans vos favoris !`
            : 'Oups, le favori n\'a pas pu être enregistré.'))
        .catch(() => afficherMessage('Oups, le favori n\'a pas pu être enregistré.'));

    // après la chute : une nouvelle lanière, la carte revient
    setTimeout(() => {
        badge.classList.remove('est-coupe');
        badge.classList.add('est-revenu');
        badge.querySelector('.badge-pendule').addEventListener('animationend', () => {
            badge.classList.remove('est-revenu');
        }, { once: true });
    }, DUREE_CHUTE + PAUSE);
};

// Souris ET doigt : pointermove suit le pointeur (sur téléphone, il suit le doigt
// tant qu'il glisse ; la zone a touch-action: none pour ne pas faire défiler)
document.addEventListener('pointermove', (evenement) => {
    const zone = ligneActive();
    if (zone && surLaLigne(zone, evenement.clientX, evenement.clientY)) {
        couper(zone.closest('.badge'));
    }
});
