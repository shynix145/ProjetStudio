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
        <!-- Icône swipe fournie par la créa (remplie, pas tracée : classe pied__icone-pleine) -->
        <svg class="pied__icone-pleine" viewBox="0 0 25 40" aria-hidden="true">
            <path d="M17 40H8L7.58789 39.9893C3.49764 39.7817 0.218304 36.5024 0.0107422 32.4121L0 32V18C0 13.7199 3.36114 10.2252 7.58789 10.0107L8 10L11 10.0107V12H8C4.68629 12 2 14.6863 2 18V32C2 35.3137 4.68629 38 8 38H17C20.3137 38 23 35.3137 23 32V18C23 14.6863 20.3137 12 17 12H15V10.0107L17 10C21.4183 10 25 13.5817 25 18V32C25 36.4183 21.4183 40 17 40Z"/>
            <path d="M14.9362 0.0117188C15.99 0.123638 16.79 1.05142 16.7175 2.13379L15.8434 15.1338C15.7773 16.1181 15.0067 16.8966 14.0436 16.9902L13.8483 17V15L14.7223 2H10.9997L11.8737 15V17C10.8871 16.9999 10.0589 16.283 9.90106 15.3281L9.8786 15.1338L9.00457 2.13379C8.92716 0.979279 9.84258 0.000167207 10.9997 0H14.7223L14.9362 0.0117188ZM13.8483 15V17H11.8737V15H13.8483Z"/>
        </svg>
    </a>
    <a class="pied__lien" href="?url=favoris" aria-label="Favoris"
       <?= $pageActuelle === 'favoris' ? 'aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 3h12v18l-6-5-6 5z"/>
        </svg>
    </a>
</nav>

<!-- Bas de page : uniquement sur PC (sur téléphone, c'est la barre ci-dessus) -->
<footer class="bas-de-page">
    <div class="bas-de-page__marque">
        <a class="bas-de-page__logo" href="?url=accueil"><img src="<?= logoUply() ?>" alt="UPLY"></a>
        <p>Adopte un étudiant : stages et alternances à La Manu.</p>
    </div>

    <nav class="bas-de-page__liens" aria-label="Informations légales">
        <a class="bas-de-page__lien" href="?url=mentions-legales"
           <?= ($_GET['url'] ?? '') === 'mentions-legales' ? 'aria-current="page"' : '' ?>>Mentions légales</a>
        <a class="bas-de-page__lien" href="?url=mentions-legales#donnees">Données personnelles</a>
        <a class="bas-de-page__lien" href="?url=mentions-legales#cookies">Cookies</a>
    </nav>

    <p class="bas-de-page__droits">&copy; <?= date('Y') ?> UPLY. Tous droits réservés.</p>
</footer>
