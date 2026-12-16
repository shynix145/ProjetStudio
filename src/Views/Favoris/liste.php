<section class="favoris">
    <p class="favoris-intro">Retrouvez ici vos talents enregistrés.</p>

    <?php if ($message): ?>
        <p class="favoris-message" role="status"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if ($etudiants === []): ?>
        <p class="favoris-vide">
            Aucun talent enregistré pour l'instant.<br>
            <a href="?url=badges">Coupez un badge</a> pour le retrouver ici !
        </p>
    <?php endif; ?>

    <ul class="favoris-liste">
        <?php foreach ($etudiants as $etudiant):
            $id = $etudiant->getId();
            [$mesCompetences] = repartirCompetences(
                $competences[$id]['competences'] ?? [],
                ($specialites[$etudiant->getSpecialiteId()] ?? null)?->getTitre() === 'DEVELOPER'
            );
            $mesLogiciels = $competences[$id]['logiciels'] ?? [];
        ?>
            <li class="favori badge-<?= e($etudiant->getSpecialiteId()) ?>">
                <a class="favori-carte" href="?url=favori&amp;id=<?= e($id) ?>"
                   aria-label="Voir le badge de <?= e($etudiant->getPrenom()) ?>">
                    <span class="favori-fente"></span>
                    <span class="badge-forme <?= ($specialites[$etudiant->getSpecialiteId()] ?? null)?->getTitre() === 'DEVELOPER' ? 'badge-forme--coeur' : '' ?>" aria-hidden="true"></span>

                    <span class="favori-entete">
                        <span class="favori-nom"><?= e($etudiant->getPrenom()) ?> <?= e($etudiant->getNom()) ?></span>
                        <span class="favori-age"><?= e($etudiant->getAge()) ?></span>
                    </span>

                    <span class="favori-corps">
                        <span class="favori-photo">
                            <img src="<?= image($etudiant->getPhoto()) ?>" alt="">
                            <span class="favori-contrat">
                                <?= e(ucfirst($etudiant->getContrat())) ?>
                                <?php if ($etudiant->getDureeStage()): ?>
                                    (<?= e($etudiant->getDureeStage()) ?>)
                                <?php endif; ?>
                            </span>
                        </span>

                        <span class="favori-infos">
                            <span class="favori-ligne">
                                <span class="favori-ville">
                                    <?php if ($etudiant->getVille() !== ''): ?>
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                                        <?= e($etudiant->getVille()) ?>
                                    <?php endif; ?>
                                </span>
                                <span class="favori-niveau"><?= e($etudiant->getNiveau()) ?></span>
                            </span>

                            <?php foreach ($mesCompetences as $competence): ?>
                                <span class="favori-tag"><?= e($competence->getNom()) ?></span>
                            <?php endforeach; ?>

                            <span class="favori-logiciels">
                                <?php foreach ($mesLogiciels as $logiciel): ?>
                                    <span class="favori-logiciel" title="<?= e($logiciel->getNom()) ?>">
                                        <?php if ($logiciel->getIcone()): ?>
                                            <img src="<?= image($logiciel->getIcone()) ?>" alt="<?= e($logiciel->getNom()) ?>">
                                        <?php else: ?>
                                            <?= e($logiciel->getAbreviation()) ?>
                                        <?php endif; ?>
                                    </span>
                                <?php endforeach; ?>
                            </span>
                        </span>
                    </span>

                    <span class="favori-dispo">
                        <?php if ($etudiant->getDateDisponibilite()): ?>
                            À partir du : <?= e(date_fr($etudiant->getDateDisponibilite())) ?>
                        <?php else: ?>
                            Disponible maintenant !
                        <?php endif; ?>
                    </span>
                </a>

                <form class="favori-supprimer-form" method="post" action="?url=favori-retirer">
                    <input type="hidden" name="id" value="<?= e($id) ?>">
                    <button type="submit" class="favori-supprimer"
                            aria-label="Retirer <?= e($etudiant->getPrenom()) ?> des favoris">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

</section>
