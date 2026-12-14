<div class="liste-badges">
<?php foreach ($etudiants as $etudiant): ?>
    <!-- la classe badge-X donne la couleur selon la spécialité -->
    <article class="badge badge-<?= e($etudiant->getSpecialiteId()) ?>">
        <div class="badge-sangle"></div>
        <div class="badge-fente"></div>
        <div class="badge-carte">
            <div class="badge-entete">
                <span><?= e($etudiant->getNom()) ?> <?= e($etudiant->getPrenom()) ?></span>
                <span><?= e($etudiant->getAge()) ?> ans</span>
            </div>
            <h2 class="badge-titre"><?= e($noms[$etudiant->getSpecialiteId()] ?? '') ?></h2>
            <div class="badge-milieu">
                <div class="badge-photo">
                    <img src="<?= e($etudiant->getPhoto()) ?>" alt="Photo de <?= e($etudiant->getPrenom()) ?>">
                    <p class="badge-recherche">Recherche : <?= e($etudiant->getContrat()) ?></p>
                </div>
                <div class="badge-niveau"><?= e($etudiant->getNiveau()) ?></div>
            </div>
            <p class="badge-description"><?= e($etudiant->getDescription()) ?></p>

            <?php if (!empty($reseaux[$etudiant->getId()])): ?>
                <div class="badge-reseaux">
                    <h3 class="badge-reseaux-titre">Mes réseaux</h3>
                    <ul>
                        <?php foreach ($reseaux[$etudiant->getId()] as $reseau): ?>
                            <li>
                                <?= e($reseau->getNom()) ?> :
                                <a href="<?= e($reseau->getUrl()) ?>" target="_blank" rel="noopener"><?= e($reseau->getPseudo()) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>
</div>
