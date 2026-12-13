<?php foreach ($etudiants as $etudiant): ?>
    <!-- la classe badge-X donne la couleur selon la spécialité -->
    <article class="badge badge-<?= $etudiant->getSpecialiteId() ?>">
        <div class="badge-sangle"></div>
        <div class="badge-fente"></div>
        <div class="badge-carte">
            <div class="badge-entete">
                <span><?= $etudiant->getNom() ?> <?= $etudiant->getPrenom() ?></span>
                <span><?= $etudiant->getAge() ?> ans</span>
            </div>
            <h2 class="badge-titre"><?= $noms[$etudiant->getSpecialiteId()] ?></h2>
            <div class="badge-milieu">
                <div class="badge-photo">
                    <img src="<?= $etudiant->getPhoto() ?>" alt="Photo de <?= $etudiant->getPrenom() ?>">
                    <p class="badge-recherche">Recherche : <?= $etudiant->getContrat() ?></p>
                </div>
                <div class="badge-niveau"><?= $etudiant->getNiveau() ?></div>
            </div>
            <p class="badge-description"><?= $etudiant->getDescription() ?></p>
        </div>
    </article>
<?php endforeach; ?>
