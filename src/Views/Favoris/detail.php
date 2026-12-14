<!-- Badge complet d'un étudiant (?url=favori&id=..., FavorisControllers::show) -->
<section class="favori-detail">
    <a class="favori-fermer" href="?url=favoris" aria-label="Revenir aux favoris">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4m0 0 7-7m-7 7 7 7"/></svg>
    </a>

    <?php require __DIR__ . '/../Etudiant/badge.php'; ?>

    <?php if ($estFavori): ?>
        <form method="post" action="?url=favori-retirer">
            <input type="hidden" name="id" value="<?= e($etudiant->getId()) ?>">
            <button type="submit" class="favori-retirer">Retirer des favoris</button>
        </form>
    <?php endif; ?>
</section>
