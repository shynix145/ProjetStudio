<?php
// Petit helper local : affiche l'erreur d'un champ s'il y en a une
$erreur = fn(string $nom) => isset($erreurs[$nom])
    ? '<p class="formulaire__erreur" role="alert">' . e($erreurs[$nom]) . '</p>' : '';
?>
<section class="connexion connexion--large">
    <h1 class="connexion__titre">Mon <strong class="connexion__rose">profil</strong></h1>
    <p class="connexion__intro">Tous les champs sont obligatoires, sauf le portfolio et le LinkedIn. Ce profil apparaîtra sur ton badge.</p>

    <?php if ($enregistre): ?>
        <p class="connexion__succes" role="status">Profil enregistré ! Ton badge sera visible sur le site dès qu'un admin l'aura validé.</p>
    <?php elseif ($erreurs !== []): ?>
        <p class="connexion__alerte" role="alert">Il y a des erreurs dans le formulaire, vérifie les messages en rouge.</p>
    <?php elseif ($valide === true): ?>
        <p class="connexion__succes" role="status">Ton badge est validé et visible sur le site. Une modification le remettra en attente de validation.</p>
    <?php elseif ($valide === false): ?>
        <p class="connexion__attente" role="status">Ton badge est en attente de validation par un admin.</p>
    <?php endif; ?>

    <?php if ($estAdmin): ?>
        <p class="connexion__lien"><a href="?url=admin">Ouvrir l'espace admin</a></p>
    <?php endif; ?>

    <form class="formulaire" method="post" action="?url=profil" enctype="multipart/form-data" novalidate>
        <div class="formulaire__ligne">
            <div class="formulaire__champ">
                <label class="formulaire__label" for="prenom">Prénom</label>
                <input class="formulaire__saisie" type="text" id="prenom" name="prenom" maxlength="100" value="<?= e($valeurs['prenom']) ?>">
                <?= $erreur('prenom') ?>
            </div>
            <div class="formulaire__champ">
                <label class="formulaire__label" for="nom">Nom</label>
                <input class="formulaire__saisie" type="text" id="nom" name="nom" maxlength="100" value="<?= e($valeurs['nom']) ?>">
                <?= $erreur('nom') ?>
            </div>
        </div>

        <div class="formulaire__ligne">
            <div class="formulaire__champ">
                <label class="formulaire__label" for="age">Âge</label>
                <input class="formulaire__saisie" type="number" id="age" name="age" min="15" max="99" value="<?= e($valeurs['age']) ?>">
                <?= $erreur('age') ?>
            </div>
            <div class="formulaire__champ">
                <label class="formulaire__label" for="ville">Ville</label>
                <input class="formulaire__saisie" type="text" id="ville" name="ville" maxlength="100" value="<?= e($valeurs['ville']) ?>">
                <?= $erreur('ville') ?>
            </div>
        </div>

        <div class="formulaire__champ">
            <label class="formulaire__label" for="specialite_id">Spécialité</label>
            <select class="formulaire__saisie" id="specialite_id" name="specialite_id">
                <option value="">Choisir…</option>
                <?php foreach ($specialites as $specialite): ?>
                    <option value="<?= $specialite->getId() ?>" <?= $valeurs['specialite_id'] === (string) $specialite->getId() ? 'selected' : '' ?>><?= e($specialite->getNom()) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $erreur('specialite_id') ?>
        </div>

        <div class="formulaire__ligne">
            <div class="formulaire__champ">
                <label class="formulaire__label" for="niveau">Niveau</label>
                <select class="formulaire__saisie" id="niveau" name="niveau">
                    <option value="">Choisir…</option>
                    <?php foreach ($niveaux as $niveau): ?>
                        <option value="<?= e($niveau) ?>" <?= $valeurs['niveau'] === $niveau ? 'selected' : '' ?>><?= e($niveau) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $erreur('niveau') ?>
            </div>
            <div class="formulaire__champ">
                <label class="formulaire__label" for="contrat">Contrat recherché</label>
                <select class="formulaire__saisie" id="contrat" name="contrat">
                    <option value="">Choisir…</option>
                    <?php foreach ($contrats as $contrat): ?>
                        <option value="<?= e($contrat) ?>" <?= $valeurs['contrat'] === $contrat ? 'selected' : '' ?>><?= e($contrat) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $erreur('contrat') ?>
            </div>
        </div>

        <div class="formulaire__ligne">
            <div class="formulaire__champ">
                <label class="formulaire__label" for="duree_stage">Durée du stage</label>
                <input class="formulaire__saisie" type="text" id="duree_stage" name="duree_stage" maxlength="50" placeholder="ex. 4 mois" value="<?= e($valeurs['duree_stage']) ?>">
                <?= $erreur('duree_stage') ?>
            </div>
            <div class="formulaire__champ">
                <label class="formulaire__label" for="date_disponibilite">Disponible à partir du</label>
                <input class="formulaire__saisie" type="date" id="date_disponibilite" name="date_disponibilite" value="<?= e($valeurs['date_disponibilite']) ?>">
                <?= $erreur('date_disponibilite') ?>
            </div>
        </div>

        <div class="formulaire__champ">
            <label class="formulaire__label" for="description">Description (<?= (int) $descriptionMin ?> à <?= (int) $descriptionMax ?> caractères)</label>
            <textarea class="formulaire__saisie formulaire__saisie--texte" id="description" name="description" rows="5" maxlength="<?= (int) $descriptionMax ?>"><?= e($valeurs['description']) ?></textarea>
            <?= $erreur('description') ?>
        </div>

        <div class="formulaire__champ">
            <label class="formulaire__label" for="portfolio_url">Lien du portfolio (facultatif)</label>
            <input class="formulaire__saisie" type="url" id="portfolio_url" name="portfolio_url" maxlength="255" placeholder="https://" value="<?= e($valeurs['portfolio_url']) ?>">
            <?= $erreur('portfolio_url') ?>
        </div>

        <div class="formulaire__champ">
            <label class="formulaire__label" for="linkedin_url">Lien LinkedIn (facultatif)</label>
            <input class="formulaire__saisie" type="url" id="linkedin_url" name="linkedin_url" maxlength="255" placeholder="https://www.linkedin.com/in/..." value="<?= e($valeurs['linkedin_url']) ?>">
            <?= $erreur('linkedin_url') ?>
        </div>

        <div class="formulaire__ligne">
            <div class="formulaire__champ">
                <label class="formulaire__label" for="email">Mail de contact</label>
                <input class="formulaire__saisie" type="email" id="email" name="email" maxlength="255" value="<?= e($valeurs['email']) ?>">
                <?= $erreur('email') ?>
            </div>
            <div class="formulaire__champ">
                <label class="formulaire__label" for="telephone">Téléphone</label>
                <input class="formulaire__saisie" type="tel" id="telephone" name="telephone" maxlength="20" placeholder="01 02 03 04 05" value="<?= e($valeurs['telephone']) ?>">
                <?= $erreur('telephone') ?>
            </div>
        </div>

        <!-- Cases à cocher : un groupe par spécialité, js/profil.js n'affiche que celui de la spécialité choisie -->
        <div class="formulaire__champ">
            <span class="formulaire__label">Compétences et logiciels que tu maîtrises</span>
            <?php foreach ($specialites as $specialite): ?>
                <fieldset class="formulaire__groupe" data-specialite="<?= $specialite->getId() ?>">
                    <legend class="formulaire__legende"><?= e($specialite->getNom()) ?></legend>
                    <?php foreach ($choix[$specialite->getId()] ?? [] as $competence): ?>
                        <label class="formulaire__case">
                            <input type="checkbox" name="competences[]" value="<?= $competence->getId() ?>"
                                <?= in_array($competence->getId(), $coches, true) ? 'checked' : '' ?>>
                            <span><?= e($competence->getNom()) ?><?= $competence->estLogiciel() ? ' (logiciel)' : '' ?></span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
            <?= $erreur('competences') ?>
        </div>

        <div class="formulaire__champ">
            <label class="formulaire__label" for="photo">Photo (JPG, PNG ou WEBP, 2 Mo max)</label>
            <?php if ($photoActuelle !== ''): ?>
                <img class="formulaire__photo" src="<?= image($photoActuelle) ?>" alt="Ta photo actuelle">
            <?php endif; ?>
            <input class="formulaire__saisie" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
            <?= $erreur('photo') ?>
        </div>

        <button class="formulaire__bouton" type="submit">Enregistrer mon profil</button>
    </form>

    <p class="connexion__lien"><a href="?url=deconnexion">Me déconnecter</a></p>
    <!-- Suppression : il faut ouvrir le bloc puis confirmer (pas de suppression en un seul clic) -->
    <details class="suppression">
        <summary class="suppression__ouvrir">Supprimer mon compte</summary>
        <p class="suppression__texte">Ton compte, ton badge et ta photo seront supprimés définitivement. Cette action est irréversible.</p>
        <form method="post" action="?url=compte-supprimer">
            <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
            <button type="submit" class="suppression__bouton">Oui, supprimer définitivement</button>
        </form>
    </details>

    <p class="connexion__mention"><a href="?url=mentions-legales#droits">Mes droits sur mes données</a></p>
</section>
