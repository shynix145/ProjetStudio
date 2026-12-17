<!DOCTYPE html>
<html lang="fr"<?= themeSombre() ? ' data-theme="sombre"' : '' ?>>
<head>
    <meta charset="UTF-8">
    <!-- initial-scale 0.85 : sur téléphone tout le site est affiché 15 % plus petit (les ordinateurs ignorent cette balise) -->
    <meta name="viewport" content="width=device-width, initial-scale=0.85">
    <?php if (!empty($sansEntete)): ?>
        <!-- accueil : la barre de Safari iPhone prend la couleur du haut du dégradé -->
        <meta name="theme-color" content="#e02a88">
    <?php endif; ?>
    <title>Adopte un étudiant | <?= e($titre ?? '') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;700;800&display=swap">
    <!-- ?v=... change à chaque recompilation : le navigateur recharge la CSS au lieu de garder l'ancienne -->
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../../public/css/style.css') ?>">
</head>
<body<?= empty($sansEntete) ? ' class="avec-pied"' : '' ?>>
    <?php if (empty($sansEntete)) {
        require __DIR__ . '/header.php';
    } ?>
    <main><?= $content ?></main>
    <?php if (empty($sansEntete)) {
        require __DIR__ . '/footer.php';
    } ?>
    <script src="js/badge.js?v=<?= filemtime(__DIR__ . '/../../public/js/badge.js') ?>" defer></script>
    <script src="js/swipe.js?v=<?= filemtime(__DIR__ . '/../../public/js/swipe.js') ?>" defer></script>
    <script src="js/profil.js?v=<?= filemtime(__DIR__ . '/../../public/js/profil.js') ?>" defer></script>
    <script src="js/accueil.js?v=<?= filemtime(__DIR__ . '/../../public/js/accueil.js') ?>" defer></script>
    <script src="js/decoupe.js?v=<?= filemtime(__DIR__ . '/../../public/js/decoupe.js') ?>" defer></script>
    <script src="js/menu.js?v=<?= filemtime(__DIR__ . '/../../public/js/menu.js') ?>" defer></script>
</body>
</html>
