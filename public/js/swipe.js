// Carrousel des badges
// - le défilement au doigt / trackpad est natif (CSS scroll-snap)
// - ce script repère le badge du centre (classe .est-actif),
//   gère les flèches, les touches ← → et le clic sur un badge de côté (PC)
const liste = document.querySelector('.liste-badges');

if (liste) {
    const badges = [...liste.querySelectorAll('.badge')];
    const precedent = document.querySelector('.swipe-fleche--precedent');
    const suivant = document.querySelector('.swipe-fleche--suivant');
    let indexActif = 0;

    // Fait glisser le badge n° index au centre
    const allerA = (index) => {
        const badge = badges[Math.max(0, Math.min(index, badges.length - 1))];
        if (badge) {
            badge.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    };

    // Le badge le plus proche du centre de la liste devient actif
    const majActif = () => {
        const centre = liste.getBoundingClientRect().left + liste.clientWidth / 2;
        let meilleur = 0;
        let distanceMin = Infinity;

        badges.forEach((badge, index) => {
            const rect = badge.getBoundingClientRect();
            const distance = Math.abs(rect.left + rect.width / 2 - centre);
            if (distance < distanceMin) {
                distanceMin = distance;
                meilleur = index;
            }
        });

        if (meilleur !== indexActif) {
            // le badge qui quitte le centre se remet sur son recto
            badges[indexActif]?.querySelector('.badge-carte')?.classList.remove('est-retourne');
        }
        indexActif = meilleur;
        badges.forEach((badge, index) => badge.classList.toggle('est-actif', index === indexActif));

        if (precedent) precedent.disabled = indexActif === 0;
        if (suivant) suivant.disabled = indexActif === badges.length - 1;
    };

    // ------------------------------------------------------------
    // Balancement : le badge pend à sa lanière comme un pendule.
    // Pendant le défilement, il "traîne" derrière le mouvement
    // (plus on va vite, plus il penche). Quand la liste s'arrête,
    // il repart de l'autre côté, oscille et se stabilise.
    // Les angles sont passés au CSS du badge du centre : --balancement et --bascule.
    // ------------------------------------------------------------
    const RAIDEUR = 70;        // force de rappel (plus grand = oscille plus vite)
    const AMORTI = 4.5;        // freinage (plus grand = s'arrête plus vite)
    const PENTE = 0.007;       // degrés d'inclinaison par px/s de défilement
    const ANGLE_MAX = 10;      // inclinaison maximale de la lanière (degrés)
    const BASCULE = 0.06;      // la carte bascule en plus autour de la fente
    const BASCULE_MAX = 7;     // inclinaison maximale de cette bascule (degrés)

    const bougeMoins = window.matchMedia('(prefers-reduced-motion: reduce)');
    let angle = 0;             // inclinaison de la lanière (degrés)
    let vitesse = 0;           // vitesse de rotation (degrés par seconde)
    let vitesseListe = 0;      // vitesse du défilement (px par seconde)
    let dernierScroll = liste.scrollLeft;
    let dernierEvenement = 0;
    let dernierTemps = null;
    let boucle = null;

    const borner = (valeur, max) => Math.max(-max, Math.min(max, valeur));

    // Un seul badge se balance : celui du centre.
    // Quand il change, l'ancien revient droit en douceur (transition CSS)
    // et le nouveau reprend le mouvement là où il en était.
    let badgeQuiBouge = null;

    const appliquer = () => {
        const badge = badges[indexActif];
        if (badgeQuiBouge && badgeQuiBouge !== badge) {
            badgeQuiBouge.style.removeProperty('--balancement');
            badgeQuiBouge.style.removeProperty('--bascule');
        }
        badgeQuiBouge = badge;
        if (!badge) return;
        badge.style.setProperty('--balancement', `${angle.toFixed(2)}deg`);
        badge.style.setProperty('--bascule', `${borner(-vitesse * BASCULE, BASCULE_MAX).toFixed(2)}deg`);
    };

    const animer = (temps) => {
        // temps écoulé depuis l'image précédente (limité si l'onglet était en pause)
        const dt = dernierTemps === null ? 1 / 60 : Math.min((temps - dernierTemps) / 1000, 1 / 30);
        dernierTemps = temps;

        // plus de défilement depuis un moment : la liste est arrêtée
        if (performance.now() - dernierEvenement > 60) vitesseListe = 0;

        // la liste part vers la gauche → le bas du badge traîne vers la droite
        const cible = borner(-vitesseListe * PENTE, ANGLE_MAX);
        const acceleration = -RAIDEUR * (angle - cible) - AMORTI * vitesse;
        vitesse += acceleration * dt;
        angle = borner(angle + vitesse * dt, ANGLE_MAX);
        appliquer();

        // presque immobile et liste arrêtée : on arrête la boucle
        if (vitesseListe === 0 && Math.abs(angle) < 0.02 && Math.abs(vitesse) < 0.05) {
            angle = 0;
            vitesse = 0;
            appliquer();
            boucle = null;
            dernierTemps = null;
            return;
        }
        boucle = requestAnimationFrame(animer);
    };

    const donnerElan = () => {
        const maintenant = performance.now();
        const decalage = liste.scrollLeft - dernierScroll;
        const ecoule = Math.max(maintenant - dernierEvenement, 8) / 1000;
        dernierScroll = liste.scrollLeft;
        dernierEvenement = maintenant;
        if (bougeMoins.matches || decalage === 0) return;

        // vitesse lissée pour éviter les à-coups
        vitesseListe = vitesseListe * 0.5 + (decalage / Math.min(ecoule, 0.1)) * 0.5;
        if (boucle === null) boucle = requestAnimationFrame(animer);
    };

    let attente;
    liste.addEventListener('scroll', () => {
        donnerElan();
        cancelAnimationFrame(attente);
        attente = requestAnimationFrame(majActif);
    });
    window.addEventListener('resize', majActif);

    precedent?.addEventListener('click', () => allerA(indexActif - 1));
    suivant?.addEventListener('click', () => allerA(indexActif + 1));

    // Flèches du clavier
    document.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'ArrowLeft') allerA(indexActif - 1);
        if (evenement.key === 'ArrowRight') allerA(indexActif + 1);
    });

    // PC : cliquer sur un badge de côté le ramène au centre
    badges.forEach((badge, index) => {
        badge.addEventListener('click', () => {
            if (index !== indexActif) allerA(index);
        });
    });

    majActif();
}
