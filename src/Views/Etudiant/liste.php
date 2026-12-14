<!-- Carrousel : on fait défiler les badges de droite à gauche (voir js/swipe.js) -->
<div class="swipe">
    <!-- PC : les badges pendent à un fil (le dessin cache le haut des lanières) -->
    <p class="swipe-consigne">Le talent vous intéresse ? <strong>Coupez le badge</strong> pour l'enregistrer !</p>
    <svg class="swipe-fil" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path class="swipe-fil-cache" d="M0 0 H1440 V4 Q720 148 0 4 Z" />
        <path class="swipe-fil-trait" d="M0 4 Q720 148 1440 4" />
    </svg>

    <!-- Bouton swipe <-> tableau (voir js/swipe.js) -->
    <button type="button" class="swipe-vue" aria-pressed="false" aria-label="Afficher tous les profils en tableau">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="3" width="7.5" height="7.5" rx="2" />
            <rect x="13.5" y="3" width="7.5" height="7.5" rx="2" />
            <rect x="3" y="13.5" width="7.5" height="7.5" rx="2" />
            <rect x="13.5" y="13.5" width="7.5" height="7.5" rx="2" />
        </svg>
    </button>

    <button type="button" class="swipe-fleche swipe-fleche--precedent" aria-label="Badge précédent">&#8249;</button>

<!-- $boucle = false (résultats du wizard) : pas de défilement à l'infini -->
<div class="liste-badges"<?= ($boucle ?? true) ? '' : ' data-boucle="non"' ?>>
<?php foreach ($etudiants as $etudiant):
    $id = $etudiant->getId();
    $specialite = $specialites[$etudiant->getSpecialiteId()] ?? null;
    $titreBadge = $specialite ? ($specialite->getTitre() ?: $specialite->getNom()) : '';
    $mesCompetences = $competences[$id]['competences'] ?? [];
    $mesLogiciels = $competences[$id]['logiciels'] ?? [];
    $mesReseaux = $reseaux[$id] ?? [];
?>
    <!-- la classe badge-X donne la couleur selon la spécialité -->
    <article class="badge badge-<?= e($etudiant->getSpecialiteId()) ?>">
        <!-- Partie qui se balance au swipe (lanière + fente + carte), voir js/swipe.js -->
        <div class="badge-pendule">
        <div class="badge-sangle"></div>
        <div class="badge-fente"></div>

        <!-- La carte se retourne : au clic (mobile) ou au survol (PC), voir js/badge.js -->
        <div class="badge-carte" tabindex="0" role="button"
             aria-label="Retourner le badge de <?= e($etudiant->getPrenom()) ?>">

            <!-- ===== RECTO ===== -->
            <div class="badge-face badge-recto">
                <div class="badge-entete">
                    <span class="badge-nom"><?= e($etudiant->getPrenom()) ?> <?= e($etudiant->getNom()) ?></span>
                    <span class="badge-age"><?= e($etudiant->getAge()) ?></span>
                </div>

                <h2 class="badge-titre"><?= e($titreBadge) ?></h2>

                <div class="badge-milieu">
                    <div class="badge-photo">
                        <?php if ($etudiant->getVille() !== ''): ?>
                            <p class="badge-ville">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                                <?= e($etudiant->getVille()) ?>
                            </p>
                        <?php endif; ?>
                        <img src="<?= e($etudiant->getPhoto()) ?>" alt="Photo de <?= e($etudiant->getPrenom()) ?>">
                        <p class="badge-recherche">
                            Recherche : <?= e(ucfirst($etudiant->getContrat())) ?>
                            <?php if ($etudiant->getDureeStage()): ?>
                                (<?= e($etudiant->getDureeStage()) ?>)
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="badge-cote">
                        <div class="badge-niveau"><?= e($etudiant->getNiveau()) ?></div>
                        <?php if ($mesLogiciels): ?>
                            <ul class="badge-logiciels">
                                <?php foreach ($mesLogiciels as $logiciel): ?>
                                    <li title="<?= e($logiciel->getNom()) ?>">
                                        <?php if ($logiciel->getIcone()): ?>
                                            <img src="<?= e($logiciel->getIcone()) ?>" alt="<?= e($logiciel->getNom()) ?>">
                                        <?php else: ?>
                                            <span class="badge-logiciel-texte"><?= e($logiciel->getAbreviation()) ?></span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($mesCompetences): ?>
                    <ul class="badge-competences">
                        <?php foreach ($mesCompetences as $competence): ?>
                            <li><?= e($competence->getNom()) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <p class="badge-dispo">
                    <?php if ($etudiant->getDateDisponibilite()): ?>
                        À partir du : <?= e(date_fr($etudiant->getDateDisponibilite())) ?>
                    <?php else: ?>
                        Disponible maintenant !
                    <?php endif; ?>
                </p>
            </div>

            <!-- ===== VERSO ===== -->
            <div class="badge-face badge-verso">
                <p class="badge-description"><?= e($etudiant->getDescription()) ?></p>

                <?php if ($mesReseaux): ?>
                    <div class="badge-bloc">
                        <h3 class="badge-bloc-titre">Mes réseaux</h3>
                        <ul>
                            <?php foreach ($mesReseaux as $reseau): ?>
                                <li>
                                    <?= e($reseau->getNom()) ?> :
                                    <a href="<?= e($reseau->getUrl()) ?>" target="_blank" rel="noopener"><?= e($reseau->getPseudo()) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($etudiant->getPortfolioUrl() !== ''): ?>
                    <div class="badge-bloc">
                        <h3 class="badge-bloc-titre">Mon portfolio</h3>
                        <a href="<?= e($etudiant->getPortfolioUrl()) ?>" target="_blank" rel="noopener"><?= e($etudiant->getPortfolioUrl()) ?></a>
                    </div>
                <?php endif; ?>

                <?php if ($etudiant->getEmail() !== '' || $etudiant->getTelephone() !== ''): ?>
                    <div class="badge-bloc">
                        <h3 class="badge-bloc-titre">Contactez-moi !</h3>
                        <ul>
                            <?php if ($etudiant->getEmail() !== ''): ?>
                                <li>email : <a href="mailto:<?= e($etudiant->getEmail()) ?>"><?= e($etudiant->getEmail()) ?></a></li>
                            <?php endif; ?>
                            <?php if ($etudiant->getTelephone() !== ''): ?>
                                <li>numéro : <a href="tel:<?= e($etudiant->getTelephone()) ?>"><?= e($etudiant->getTelephone()) ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        </div><!-- /.badge-pendule -->

        <p class="badge-astuce">
            <span class="badge-astuce-mobile">Appuyez</span><span class="badge-astuce-pc">Survolez</span>
            pour <strong>retourner le badge.</strong>
        </p>
    </article>
<?php endforeach; ?>
</div>

    <button type="button" class="swipe-fleche swipe-fleche--suivant" aria-label="Badge suivant">&#8250;</button>
</div>
