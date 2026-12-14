// Carrousel des badges
// - le défilement au doigt / trackpad est natif (CSS scroll-snap)
// - ce script repère le badge du centre (classe .est-actif),
//   gère les flèches, les touches ← → et le clic sur un badge de côté (PC)
// - défilement en boucle : après le dernier badge, on retrouve le premier
const liste = document.querySelector('.liste-badges');

if (liste) {
    // ------------------------------------------------------------
    // Boucle infinie : on copie tous les badges avant et après les vrais.
    //   [copies] [vrais badges] [copies]
    // Quand on s'arrête sur une copie, on saute (sans que ça se voie)
    // sur le vrai badge identique : on peut défiler sans fin.
    // Avec peu de badges, on répète les copies pour en avoir assez sur les côtés.
    // Pas de boucle si la liste a data-boucle="non" (résultats du wizard).
    // ------------------------------------------------------------
    const MIN_COTE = 4;   // au moins 4 badges de chaque côté du vrai groupe
    const originaux = [...liste.querySelectorAll('.badge')];
    const nb = originaux.length;
    const enBoucle = nb > 1 && liste.dataset.boucle !== 'non';
    const series = Math.ceil(MIN_COTE / Math.max(nb, 1));   // séries de copies par côté

    if (enBoucle) {
        const copier = (badge) => {
            const copie = badge.cloneNode(true);
            copie.classList.add('est-copie');
            copie.setAttribute('aria-hidden', 'true');   // lu une seule fois par les lecteurs d'écran
            copie.querySelectorAll('a, [tabindex]').forEach((element) => element.setAttribute('tabindex', '-1'));
            return copie;
        };
        for (let i = 0; i < series; i++) {
            liste.prepend(...originaux.map(copier));
            liste.append(...originaux.map(copier));
        }
    }

    const badges = [...liste.querySelectorAll('.badge')];
    const debut = enBoucle ? nb * series : 0;   // position du premier vrai badge
    const precedent = document.querySelector('.swipe-fleche--precedent');
    const suivant = document.querySelector('.swipe-fleche--suivant');
    let indexActif = debut;

    // ------------------------------------------------------------
    // Défilement doux (flèches, clavier, clic sur un badge de côté) :
    // au lieu du défilement brusque du navigateur, on anime nous-mêmes
    // la liste. Elle démarre doucement, accélère puis ralentit avant
    // de s'arrêter, comme un swipe fait à la main.
    // ------------------------------------------------------------
    const DUREE_GLISSEMENT = 750;   // durée d'un passage au badge suivant (ms)
    let glissement = null;          // animation en cours

    // accélère puis ralentit (courbe "ease-in-out")
    const adoucir = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

    const glisserVers = (cible) => {
        cancelAnimationFrame(glissement);
        const depart = liste.scrollLeft;
        const distance = cible - depart;
        const duree = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : DUREE_GLISSEMENT;
        let debutTemps = null;

        // pendant l'animation, l'aimantation (scroll-snap) et le défilement
        // "smooth" du CSS sont coupés : sinon ils se battent avec nous
        liste.style.scrollSnapType = 'none';
        liste.style.scrollBehavior = 'auto';

        const etape = (temps) => {
            if (debutTemps === null) debutTemps = temps;
            const avancement = duree === 0 ? 1 : Math.min((temps - debutTemps) / duree, 1);
            liste.scrollLeft = depart + distance * adoucir(avancement);

            if (avancement < 1) {
                glissement = requestAnimationFrame(etape);
            } else {
                glissement = null;
                liste.style.scrollSnapType = '';
                liste.style.scrollBehavior = '';
            }
        };
        glissement = requestAnimationFrame(etape);
    };

    // Fait glisser le badge n° index au centre
    const allerA = (index) => {
        const badge = badges[Math.max(0, Math.min(index, badges.length - 1))];
        if (!badge) return;
        const rect = badge.getBoundingClientRect();
        const rectListe = liste.getBoundingClientRect();
        const ecart = rect.left + rect.width / 2 - (rectListe.left + liste.clientWidth / 2);
        glisserVers(liste.scrollLeft + ecart);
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
        badges.forEach((badge, index) => {
            badge.classList.toggle('est-actif', index === indexActif);
            badge.classList.toggle('est-gauche', index < indexActif);   // PC : penché à gauche
            badge.classList.toggle('est-droite', index > indexActif);   // PC : penché à droite
        });

        // en boucle, les flèches ne sont jamais grisées
        if (precedent) precedent.disabled = !enBoucle && indexActif === 0;
        if (suivant) suivant.disabled = !enBoucle && indexActif === badges.length - 1;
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
            // le nouveau badge du centre part de l'inclinaison qu'il avait déjà
            // (sur PC, les badges de côté penchent) : pas de saut
            const pendule = badge?.querySelector('.badge-pendule');
            if (pendule) angle = parseFloat(getComputedStyle(pendule).rotate) || 0;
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

    // ------------------------------------------------------------
    // Saut invisible : arrêté sur une copie → on se place sur le vrai badge.
    // Les animations sont coupées le temps du saut pour qu'il ne se voie pas.
    // ------------------------------------------------------------
    const sansAnimation = (action) => {
        liste.classList.add('sans-transition');
        liste.style.scrollBehavior = 'auto';
        action();
        void liste.offsetWidth; // applique tout de suite, sans animation
        requestAnimationFrame(() => {
            liste.classList.remove('sans-transition');
            liste.style.scrollBehavior = '';
        });
    };

    const recaler = () => {
        // le vrai badge identique : même position dans sa série
        const position = (((indexActif - debut) % nb) + nb) % nb;
        const saut = debut + position - indexActif;
        if (!enBoucle || saut === 0 || glissement !== null) return;

        const copie = badges[indexActif];
        const vrai = badges[indexActif + saut];

        sansAnimation(() => {
            // le vrai badge reprend l'état de la copie (retourné, balancement)
            const carteCopie = copie.querySelector('.badge-carte');
            vrai.querySelector('.badge-carte').classList.toggle('est-retourne', carteCopie.classList.contains('est-retourne'));
            carteCopie.classList.remove('est-retourne');
            ['--balancement', '--bascule'].forEach((nom) => {
                const valeur = copie.style.getPropertyValue(nom);
                if (valeur) vrai.style.setProperty(nom, valeur);
                copie.style.removeProperty(nom);
            });
            badgeQuiBouge = vrai;

            liste.scrollLeft += vrai.offsetLeft - copie.offsetLeft;
            dernierScroll = liste.scrollLeft;   // le saut ne compte pas comme un swipe
            indexActif += saut;
            majActif();
        });
    };

    let attente;
    let finDefilement;
    liste.addEventListener('scroll', () => {
        donnerElan();
        cancelAnimationFrame(attente);
        attente = requestAnimationFrame(majActif);
        clearTimeout(finDefilement);
        finDefilement = setTimeout(recaler, 150);   // défilement terminé
    });
    window.addEventListener('resize', majActif);

    precedent?.addEventListener('click', () => allerA(indexActif - 1));
    suivant?.addEventListener('click', () => allerA(indexActif + 1));

    // Flèches du clavier
    document.addEventListener('keydown', (evenement) => {
        if (enTableau()) return;   // pas de défilement en vue tableau
        if (evenement.key === 'ArrowLeft') allerA(indexActif - 1);
        if (evenement.key === 'ArrowRight') allerA(indexActif + 1);
    });

    // ------------------------------------------------------------
    // Vue tableau : tous les profils en grille, chacun UNE seule fois
    // (les copies de la boucle sont cachées en CSS).
    // Un clic sur une carte du tableau la rouvre dans le swipe.
    // ------------------------------------------------------------
    const swipe = liste.closest('.swipe');
    const boutonVue = swipe?.querySelector('.swipe-vue');
    const enTableau = () => swipe?.classList.contains('swipe--tableau');

    // place le badge n° index au centre, sans animation
    const centrer = (index) => {
        sansAnimation(() => {
            const rect = badges[index].getBoundingClientRect();
            const rectListe = liste.getBoundingClientRect();
            liste.scrollLeft += rect.left + rect.width / 2 - (rectListe.left + liste.clientWidth / 2);
            dernierScroll = liste.scrollLeft;
            indexActif = index;
            majActif();
        });
    };

    const changerVue = (tableau, index = indexActif) => {
        swipe.classList.toggle('swipe--tableau', tableau);
        boutonVue.setAttribute('aria-pressed', String(tableau));
        boutonVue.setAttribute('aria-label', tableau ? 'Revenir au swipe' : 'Afficher tous les profils en tableau');
        if (tableau) {
            badges.forEach((badge) => badge.querySelector('.badge-carte')?.classList.remove('est-retourne'));
            window.scrollTo({ top: 0 });
        } else {
            centrer(index);
        }
    };

    boutonVue?.addEventListener('click', () => changerVue(!enTableau()));

    // Clic sur un badge :
    // - en tableau : on revient au swipe sur ce badge
    // - PC : un badge de côté revient au centre
    badges.forEach((badge, index) => {
        badge.addEventListener('click', (evenement) => {
            if (enTableau()) {
                if (!evenement.target.closest('a')) changerVue(false, index);
                return;
            }
            if (index !== indexActif) allerA(index);
        });
    });

    // Au chargement : le premier vrai badge au centre
    sansAnimation(() => {
        const badge = badges[debut];
        const rect = badge.getBoundingClientRect();
        const rectListe = liste.getBoundingClientRect();
        liste.scrollLeft += rect.left + rect.width / 2 - (rectListe.left + liste.clientWidth / 2);
        dernierScroll = liste.scrollLeft;
        majActif();
    });
}
