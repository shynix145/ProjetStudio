<section class="wizard">
    <header class="wizard__entete">
        <a class="wizard__logo" href="?url=accueil">UPLY</a>
        <nav class="wizard__nav">
            <a class="wizard__lien" href="?url=badges">SWIPE</a>
            <a class="wizard__lien" href="?url=wizard">WIZARD</a>
            <a class="wizard__lien" href="?url=favoris">FAVORIS</a>
        </nav>
        <img class="wizard__reglages" src="images/wizard/gear.svg" alt="Réglages">
    </header>

    <!-- Deux versions du titre mobile et PC (une seule est visible selon l'écran) -->
    <h1 class="wizard__titre">
        <span class="wizard__mobile">TROUVEZ VOTRE <strong class="wizard__bleu">FUTUR</strong><br><strong class="wizard__rose">TALENT</strong> !</span>
        <span class="wizard__pc">TROUVEZ VOTRE <strong class="wizard__bleu">ETUDIANT</strong> <strong class="wizard__rose">PARFAIT</strong> !</span>
    </h1>

    <form class="wizard__form wizard__form--<?= $sens ?>" method="get" action="">
        <ol class="wizard__etapes">
            <?php foreach (['domaine', 'projet', 'contrat', 'niveau'] as $i => $nom): ?>
                <?php
                $classe = '';
                if ($i + 1 < $etape) {
                    $classe = ' wizard__etape--faite';
                } elseif ($i + 1 === $etape) {
                    $classe = ' wizard__etape--courante';
                }
                ?>
                <li class="wizard__etape<?= $classe ?>">
                    <span class="wizard__rond"><?= $i + 1 ?></span>
                    <?= $nom ?>
                </li>
            <?php endforeach; ?>
        </ol>

        <h2 class="wizard__question">
            <?php if ($questionPc !== ''): ?>
                <span class="wizard__mobile"><?= e($question) ?></span>
                <span class="wizard__pc"><?= e($questionPc) ?></span>
            <?php else: ?>
                <?= e($question) ?>
            <?php endif; ?>
        </h2>

        <
        <?php foreach ($champsCaches as $nom => $reponse): ?>
            <input type="hidden" name="<?= e($nom) ?>" value="<?= e($reponse) ?>">
        <?php endforeach; ?>

        <div class="wizard__choix wizard__choix--<?= $variante ?>">
            <?php foreach ($choix as $cle => $texte): ?>
                <?php $icone = $icones[$cle] ?? ''; ?>
                <div class="wizard__item">
                    <input class="wizard__radio" type="radio" name="<?= $champ ?>" id="choix-<?= e($cle) ?>" value="<?= e($cle) ?>" <?= $cle === $valeur ? 'checked' : '' ?>>
                    <label class="wizard__option<?= $icone !== '' ? ' wizard__option--icone' : '' ?>" for="choix-<?= e($cle) ?>">
                        <?php if ($icone === 'audio'): ?>
                            <span class="wizard__icone wizard__icone--audio">
                                <span class="wizard__partie wizard__partie--1"></span>
                                <span class="wizard__partie wizard__partie--2"></span>
                                <span class="wizard__partie wizard__partie--3"></span>
                            </span>
                        <?php elseif ($icone !== ''): ?>
                            <span class="wizard__icone wizard__icone--<?= $icone ?>"></span>
                        <?php endif; ?>
                        <?= e($texte) ?>
                        <img class="wizard__coche" src="images/wizard/check.svg" alt="">
                    </label>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="wizard__actions">
            <a class="wizard__bouton wizard__bouton--retour" href="<?= e($retour) ?>">Retour</a>
            <button class="wizard__bouton wizard__bouton--valider" type="submit">valider</button>
        </div>
    </form>
</section>
