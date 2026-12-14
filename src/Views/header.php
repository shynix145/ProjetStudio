<?php
// En-tête commun : inclus par layout.php sur toutes les pages
// (sauf si le contrôleur passe 'sansEntete' => true, comme l'accueil)
$pageActuelle = $_GET['url'] ?? 'accueil';
$liens = [
    'badges' => 'SWIPE',
    'wizard' => 'WIZARD',
    'favoris' => 'FAVORIS',
];
?>
<header class="entete">
    <a class="entete__logo" href="?url=accueil">UPLY</a>

    <!-- Menu : uniquement sur PC -->
    <nav class="entete__nav" aria-label="Menu principal">
        <?php foreach ($liens as $url => $texte): ?>
            <a class="entete__lien" href="?url=<?= $url ?>"
            <?= $pageActuelle === $url ? 'aria-current="page"' : '' ?>><?= $texte ?></a>
        <?php endforeach; ?>
    </nav>

    <img class="entete__reglages" src="images/wizard/gear.svg" alt="Réglages">
</header>
