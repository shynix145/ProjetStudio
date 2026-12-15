<?php
// Barre de navigation du bas : uniquement sur téléphone (sur PC, c'est le menu du header).
// Incluse par layout.php sur les mêmes pages que le header.
$pageActuelle = rubriqueActuelle();
?>
<nav class="pied" aria-label="Navigation">
    <a class="pied__lien" href="?url=wizard" aria-label="Wizard"
       <?= $pageActuelle === 'wizard' ? 'aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2.5c.6 6.2 3.3 8.9 9.5 9.5-6.2.6-8.9 3.3-9.5 9.5-.6-6.2-3.3-8.9-9.5-9.5 6.2-.6 8.9-3.3 9.5-9.5z"/>
        </svg>
    </a>
    <a class="pied__lien" href="?url=badges" aria-label="Swipe"
       <?= $pageActuelle === 'badges' ? 'aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="6" y="8" width="12" height="14" rx="4"/>
            <path d="M10.5 11V2.5h3V11"/>
        </svg>
    </a>
    <a class="pied__lien" href="?url=favoris" aria-label="Favoris"
       <?= $pageActuelle === 'favoris' ? 'aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 3h12v18l-6-5-6 5z"/>
        </svg>
    </a>
</nav>
