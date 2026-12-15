// Formulaire de profil : on n'affiche que les compétences / logiciels de la spécialité choisie.
// Sans JS, tous les groupes restent visibles (le PHP vérifie quand même à l'envoi).
const choixSpecialite = document.querySelector('#specialite_id');
const groupes = document.querySelectorAll('.formulaire__groupe');

if (choixSpecialite && groupes.length > 0) {
    const afficher = () => {
        groupes.forEach((groupe) => {
            const visible = groupe.dataset.specialite === choixSpecialite.value;
            groupe.hidden = !visible;
            // un groupe caché n'envoie pas ses cases au serveur
            groupe.disabled = !visible;
        });
    };

    choixSpecialite.addEventListener('change', afficher);
    afficher();
}
