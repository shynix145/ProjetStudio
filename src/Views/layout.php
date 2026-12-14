<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adopte un étudiant | <?= e($titre ?? '') ?></title>
    <!-- Police de la charte La Manu -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;700;800&display=swap">
    <!-- ?v=... change à chaque recompilation : le navigateur recharge la CSS au lieu de garder l'ancienne -->
    <!-- Mode sombre : appliqué tout de suite, avant l'affichage de la page (sinon flash blanc) -->
    <script>
        if (localStorage.getItem('theme') === 'sombre') {
            document.documentElement.dataset.theme = 'sombre';
        }
    </script>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../../public/css/style.css') ?>">
</head>
<body>
    <?php if (empty($sansEntete)) {
        require __DIR__ . '/header.php';
    } ?>
    <main><?= $content ?></main>
    <script src="js/theme.js?v=<?= filemtime(__DIR__ . '/../../public/js/theme.js') ?>" defer></script>
    <script src="js/badge.js?v=<?= filemtime(__DIR__ . '/../../public/js/badge.js') ?>" defer></script>
    <script src="js/swipe.js?v=<?= filemtime(__DIR__ . '/../../public/js/swipe.js') ?>" defer></script>
    <script src="js/decoupe.js?v=<?= filemtime(__DIR__ . '/../../public/js/decoupe.js') ?>" defer></script>
</body>
</html>
