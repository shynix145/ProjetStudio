<section class="connexion">
    <h1 class="connexion__titre">Connexion <strong class="connexion__rose">élèves</strong></h1>
    <p class="connexion__intro">Connecte-toi avec ton mail scolaire (<?= e($domaine) ?>) pour présenter ton profil.</p>

    <?php if ($message !== ''): ?>
        <p class="connexion__succes" role="status"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if ($erreur !== ''): ?>
        <p class="connexion__alerte" role="alert"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form class="formulaire" method="post" action="?url=connexion">
        <div class="formulaire__champ">
            <label class="formulaire__label" for="email">Mail scolaire</label>
            <input class="formulaire__saisie" type="email" id="email" name="email" required
                   placeholder="prenom.nom<?= e($domaine) ?>" value="<?= e($email) ?>" autocomplete="username">
        </div>
        <div class="formulaire__champ">
            <label class="formulaire__label" for="mot_de_passe">Mot de passe</label>
            <input class="formulaire__saisie" type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password">
        </div>
        <button class="formulaire__bouton" type="submit">Me connecter</button>
    </form>

    <p class="connexion__lien">Pas encore de compte ? <a href="?url=inscription">Créer mon compte</a></p>
</section>
