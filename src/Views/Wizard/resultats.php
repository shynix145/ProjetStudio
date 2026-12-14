<section class="resultats">
    <h1 class="resultats__titre">Vos profils</h1>

    <?php if (empty($etudiants)): ?>
        <p class="resultats__vide">Aucun profil ne correspond à votre recherche pour le moment.</p>
    <?php else: ?>
        <?php
        $boucle = false; // résultats : on s'arrête au premier et au dernier profil
        require __DIR__ . '/../Etudiant/liste.php';
        ?>
    <?php endif; ?>

    <a class="wizard__bouton wizard__bouton--retour resultats__retour" href="?url=wizard">Refaire</a>
</section>
