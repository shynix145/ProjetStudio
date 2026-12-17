<section class="admin">
    <h1 class="connexion__titre">Espace <strong class="connexion__rose">admin</strong></h1>
    <p class="connexion__intro">Un profil créé ou modifié par un élève n'apparaît sur le site qu'une fois validé ici.</p>

    <?php if ($message): ?>
        <p class="favoris-message" role="status"><?= e($message) ?></p>
    <?php endif; ?>

    <h2 class="admin__titre">En attente de validation (<?= count($enAttente) ?>)</h2>

    <?php if ($enAttente === []): ?>
        <p class="admin__vide">Aucun profil en attente.</p>
    <?php else: ?>
        <div class="admin__attente">
            <?php foreach ($enAttente as $etudiant): ?>
                <div class="admin__profil">
                    <?php require __DIR__ . '/../Etudiant/badge.php'; ?>
                    <form method="post" action="?url=admin-valider">
                        <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                        <input type="hidden" name="id" value="<?= e($etudiant->getId()) ?>">
                        <button type="submit" class="formulaire__bouton">Valider <?= e($etudiant->getPrenom()) ?></button>
                    </form>
                    <details class="suppression suppression--admin">
                        <summary class="suppression__ouvrir">Supprimer</summary>
                        <p class="suppression__texte">Supprimer définitivement le badge et le compte de <?= e($etudiant->getPrenom()) ?> ? Irréversible.</p>
                        <form method="post" action="?url=admin-supprimer">
                            <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                            <input type="hidden" name="id" value="<?= e($etudiant->getId()) ?>">
                            <button type="submit" class="suppression__bouton">Oui, supprimer</button>
                        </form>
                    </details>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 class="admin__titre">Visibles sur le site (<?= count($valides) ?>)</h2>

    <ul class="admin__valides">
        <?php foreach ($valides as $etudiant): ?>
            <li class="admin__ligne">
                <span>
                    <strong><?= e($etudiant->getPrenom() . ' ' . $etudiant->getNom()) ?></strong>
                    · <?= e(($specialites[$etudiant->getSpecialiteId()] ?? null)?->getNom() ?? '') ?>
                    · <?= e($etudiant->getNiveau()) ?>
                </span>
                <form method="post" action="?url=admin-masquer">
                    <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                    <input type="hidden" name="id" value="<?= e($etudiant->getId()) ?>">
                    <button type="submit" class="favori-retirer">Masquer</button>
                </form>
                <details class="suppression suppression--admin">
                    <summary class="suppression__ouvrir">Supprimer</summary>
                    <p class="suppression__texte">Supprimer définitivement le badge et le compte de <?= e($etudiant->getPrenom()) ?> ? Irréversible.</p>
                    <form method="post" action="?url=admin-supprimer">
                        <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                        <input type="hidden" name="id" value="<?= e($etudiant->getId()) ?>">
                        <button type="submit" class="suppression__bouton">Oui, supprimer</button>
                    </form>
                </details>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2 class="admin__titre">Inscrits sans badge (<?= count($sansBadge) ?>)</h2>

    <?php if ($sansBadge === []): ?>
        <p class="admin__vide">Aucun compte sans badge.</p>
    <?php else: ?>
        <ul class="admin__valides">
            <?php foreach ($sansBadge as $compte): ?>
                <li class="admin__ligne">
                    <span><?= e($compte->getEmail()) ?><?= $compte->estAdmin() ? ' · admin' : '' ?></span>
                    <?php if (!$compte->estAdmin()): ?>
                        <details class="suppression suppression--admin">
                            <summary class="suppression__ouvrir">Supprimer</summary>
                            <p class="suppression__texte">Supprimer définitivement le compte <?= e($compte->getEmail()) ?> ? Irréversible.</p>
                            <form method="post" action="?url=admin-supprimer">
                                <input type="hidden" name="jeton" value="<?= e($jeton) ?>">
                                <input type="hidden" name="compte" value="<?= e($compte->getId()) ?>">
                                <button type="submit" class="suppression__bouton">Oui, supprimer</button>
                            </form>
                        </details>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
