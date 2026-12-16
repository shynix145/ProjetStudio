<section class="connexion">
    <h1 class="connexion__titre">Créer mon <strong class="connexion__rose">compte</strong></h1>
    <p class="connexion__intro">Réservé aux élèves : il faut un mail scolaire (<?= e($domaine) ?>).</p>

    <form class="formulaire" method="post" action="?url=inscription">
        <div class="formulaire__champ">
            <label class="formulaire__label" for="email">Mail scolaire</label>
            <input class="formulaire__saisie" type="email" id="email" name="email" required
                   placeholder="prenom.nom<?= e($domaine) ?>" value="<?= e($email) ?>" autocomplete="username">
            <?php if (isset($erreurs['email'])): ?><p class="formulaire__erreur" role="alert"><?= e($erreurs['email']) ?></p><?php endif; ?>
        </div>
        <div class="formulaire__champ">
            <label class="formulaire__label" for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input class="formulaire__saisie" type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" autocomplete="new-password">
            <?php if (isset($erreurs['mot_de_passe'])): ?><p class="formulaire__erreur" role="alert"><?= e($erreurs['mot_de_passe']) ?></p><?php endif; ?>
        </div>
        <div class="formulaire__champ">
            <label class="formulaire__label" for="confirmation">Confirmer le mot de passe</label>
            <input class="formulaire__saisie" type="password" id="confirmation" name="confirmation" required minlength="8" autocomplete="new-password">
            <?php if (isset($erreurs['confirmation'])): ?><p class="formulaire__erreur" role="alert"><?= e($erreurs['confirmation']) ?></p><?php endif; ?>
        </div>
        <p class="connexion__mention">
            En créant un compte, tu acceptes que ton profil soit publié une fois validé.
            <a href="?url=mentions-legales#donnees">Données personnelles et cookies</a>
        </p>
        <button class="formulaire__bouton" type="submit">Créer mon compte</button>
    </form>

    <p class="connexion__lien">Déjà un compte ? <a href="?url=connexion">Me connecter</a></p>
</section>
