<?php
// Un badge complet (lanière + carte recto/verso).
// Utilisé par la liste des badges (Etudiant/liste.php) et la page favoris (Favoris/liste.php).
// Variables attendues : $etudiant, $specialites, $competences, $reseaux
$id = $etudiant->getId();
$specialite = $specialites[$etudiant->getSpecialiteId()] ?? null;
$titreBadge = $specialite ? ($specialite->getTitre() ?: $specialite->getNom()) : '';
// Compétences (Webdesign, Branding...) : en étiquettes. Recto : une sélection, verso : toutes.
$mesCompetences = $competences[$id]['competences'] ?? [];
[$competencesRecto] = repartirCompetences(
    $mesCompetences,
    $specialite?->getTitre() === 'DEVELOPER'
);
// Logiciels (Figma, Photoshop...) : en icônes. 3 au recto, tous au verso ("Mes outils").
$mesIcones = $competences[$id]['logiciels'] ?? [];
// Un carré : l'icône de la base, ou 2 lettres si pas d'icône
$carreIcone = function ($c): string {
    $contenu = $c->getIcone()
        ? '<img src="' . image($c->getIcone()) . '" alt="">'
        : '<span class="badge-icone-texte">' . e($c->getAbreviation()) . '</span>';
    return '<li class="badge-icone" title="' . e($c->getNom()) . '">' . $contenu . '</li>';
};
$mesReseaux = $reseaux[$id] ?? [];
?>
    <article class="badge badge-<?= e($etudiant->getSpecialiteId()) ?>" data-id="<?= e($id) ?>" data-prenom="<?= e($etudiant->getPrenom()) ?>">
        <!-- bout de lanière qui reste accroché quand on coupe (js/decoupe.js) -->
        <div class="badge-bout" aria-hidden="true"></div>
        <!-- Partie qui se balance au swipe (lanière + fente + carte), voir js/swipe.js -->
        <div class="badge-pendule">
        <div class="badge-sangle">
            <!-- pointillés "coupez ici" : la souris ou le doigt qui passe dessus coupe la lanière -->
            <span class="badge-decoupe" aria-hidden="true"></span>
        </div>
        <div class="badge-fente"></div>

        <!-- La carte se retourne : au clic (mobile) ou au survol (PC), voir js/badge.js -->
        <div class="badge-carte" tabindex="0" role="button"
             aria-label="Retourner le badge de <?= e($etudiant->getPrenom()) ?>">

            <!-- ===== RECTO ===== -->
            <div class="badge-face badge-recto">
                <!-- forme de la spécialité (Figma) : cœur = dev, étoile = créa -->
                <span class="badge-forme <?= $specialite?->getTitre() === 'DEVELOPER' ? 'badge-forme--coeur' : '' ?>" aria-hidden="true"></span>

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
                        <img src="<?= image($etudiant->getPhoto()) ?>" alt="Photo de <?= e($etudiant->getPrenom()) ?>">
                        <p class="badge-recherche">
                            Recherche : <?= e(ucfirst($etudiant->getContrat())) ?>
                            <?php if ($etudiant->getDureeStage()): ?>
                                (<?= e($etudiant->getDureeStage()) ?>)
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="badge-cote">
                        <div class="badge-niveau"><?= e($etudiant->getNiveau()) ?></div>
                        <?php if ($mesIcones): ?>
                            <ul class="badge-icones">
                                <?php foreach (array_slice($mesIcones, 0, 3) as $c) { echo $carreIcone($c); } ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($competencesRecto): ?>
                    <ul class="badge-competences">
                        <?php foreach ($competencesRecto as $competence): ?>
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

                <?php if ($mesIcones): ?>
                    <div class="badge-bloc">
                        <h3 class="badge-bloc-titre">Mes outils</h3>
                        <ul class="badge-icones badge-icones--ligne">
                            <?php foreach ($mesIcones as $c) { echo $carreIcone($c); } ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($mesCompetences): ?>
                    <div class="badge-bloc">
                        <h3 class="badge-bloc-titre">Mes compétences</h3>
                        <ul class="badge-competences">
                            <?php foreach ($mesCompetences as $competence): ?>
                                <li><?= e($competence->getNom()) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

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
                                <li>Mail : <a href="mailto:<?= e($etudiant->getEmail()) ?>"><?= e($etudiant->getEmail()) ?></a></li>
                            <?php endif; ?>
                            <?php if ($etudiant->getTelephone() !== ''): ?>
                                <li>Téléphone : <a href="tel:<?= e($etudiant->getTelephone()) ?>"><?= e($etudiant->getTelephone()) ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        </div>

        <p class="badge-astuce">
            <span class="badge-astuce-mobile">Appuyez</span><span class="badge-astuce-pc">Survolez</span>
            pour <strong>retourner le badge.</strong>
        </p>
    </article>
