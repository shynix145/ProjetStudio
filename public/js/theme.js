// Mode sombre
// - le bouton engrenage du header bascule entre clair et sombre
// - le choix est gardé dans le navigateur (localStorage) pour les prochaines visites
// - layout.php applique le thème enregistré avant l'affichage (pas de flash blanc)
const bouton = document.querySelector('.entete__reglages');
const racine = document.documentElement; // la balise <html>

const majBouton = () => {
    const sombre = racine.dataset.theme === 'sombre';
    bouton.setAttribute('aria-pressed', String(sombre));
    bouton.setAttribute('aria-label', sombre ? 'Activer le mode clair' : 'Activer le mode sombre');
};

if (bouton) {
    majBouton();

    bouton.addEventListener('click', () => {
        if (racine.dataset.theme === 'sombre') {
            delete racine.dataset.theme;
            localStorage.removeItem('theme');
        } else {
            racine.dataset.theme = 'sombre';
            localStorage.setItem('theme', 'sombre');
        }
        majBouton();
    });
}
