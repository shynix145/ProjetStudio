<!-- Carrousel : on fait défiler les badges de droite à gauche (voir js/swipe.js) -->
<div class="swipe">
    <!-- PC : les badges pendent à un fil (le dessin cache le haut des lanières) -->
    <p class="swipe-consigne">Le talent vous intéresse ? <strong>Coupez le badge</strong> pour l'enregistrer !</p>
    <svg class="swipe-fil" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path class="swipe-fil-cache" d="M0 0 H1440 V4 Q720 148 0 4 Z" />
        <path class="swipe-fil-trait" d="M0 4 Q720 148 1440 4" />
    </svg>

    <!-- Bouton swipe <-> tableau (voir js/swipe.js) -->
    <!-- message après une découpe ("Léa est dans vos favoris") -->
    <p class="swipe-message" role="status" aria-live="polite"></p>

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
<?php foreach ($etudiants as $etudiant) {
    require __DIR__ . '/badge.php';
} ?>
</div>

    <button type="button" class="swipe-fleche swipe-fleche--suivant" aria-label="Badge suivant">&#8250;</button>
</div>
