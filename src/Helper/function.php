<?php

declare(strict_types=1);

function render(string $view, array $donnees = []): void
{
    extract($donnees);
    ob_start();

    require_once __DIR__ . '/../Views/' . $view . '.php';

    $content = ob_get_clean();

    require_once __DIR__ . '/../Views/layout.php';
}

// pour chaque colonne, on appelle le setter du même nom (titre -> setTitre)
function hydrate(string $classe, array $ligne): object
{
    $objet = new $classe();
    foreach ($ligne as $colonne => $valeur) {
        // portfolio_url -> setPortfoliourl (on enlève le _)
        $setter = 'set' . str_replace('_', '', ucfirst($colonne));
        if (method_exists($objet, $setter)) {
            $objet->$setter($valeur);
        }
    }
    return $objet;
}

// Échappe un texte avant de l'afficher dans une vue (protection XSS)
function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Date de la base (2026-04-27) -> texte français (27 avril 2026)
function date_fr(string $date): string
{
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin',
            'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $d = new DateTime($date);

    return $d->format('j') . ' ' . $mois[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
}

function themeSombre(): bool
{
    return ($_COOKIE['theme'] ?? '') === 'sombre';
}

// Sépare les compétences entre le recto (3 au maximum) et le verso.
// Développeurs : seulement Back-end et Front-end au recto.
function repartirCompetences(array $competences, bool $estDev): array
{
    if ($estDev) {
        $recto = [];
        foreach (['Back-end', 'Front-end'] as $nom) {
            foreach ($competences as $competence) {
                if ($competence->getNom() === $nom) {
                    $recto[] = $competence;
                }
            }
        }
        // dev : le reste des compétences au dos
        $verso = array_values(array_filter($competences, fn($c) => !in_array($c, $recto, true)));
    } else {
        // design / marketing : 3 compétences devant, et toutes au dos
        // (sinon un profil avec 3 compétences ou moins n'aurait rien dans "Mes compétences")
        $recto = array_slice($competences, 0, 3);
        $verso = $competences;
    }

    return [$recto, $verso];
}

// Rubrique du menu à mettre en avant (header PC et barre du bas sur mobile).
// Les pages qui dépendent d'une rubrique gardent cette rubrique active.
function rubriqueActuelle(): string
{
    $page = $_GET['url'] ?? 'accueil';
    $rubriques = ['favori' => 'favoris', 'resultats' => 'wizard'];
    return $rubriques[$page] ?? $page;
}

// Jeton anti-CSRF : un code secret par session, mis en champ caché dans les formulaires sensibles (admin).
// Un autre site ne connaît pas ce code : il ne peut pas envoyer le formulaire à la place de l'admin.
function jetonCsrf(): string
{
    if (empty($_SESSION['jeton'])) {
        $_SESSION['jeton'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton'];
}

function jetonValide(): bool
{
    return isset($_SESSION['jeton'], $_POST['jeton']) && hash_equals($_SESSION['jeton'], (string) $_POST['jeton']);
}

// Chemin d'une image (vu depuis public/), déjà échappé, avec ?v=date du fichier.
// Quand le fichier change (icône recolorée, nouvelle photo de profil), l'adresse change
// et le navigateur recharge l'image au lieu de garder l'ancienne en cache.
function image(string $chemin): string
{
    $fichier = __DIR__ . '/../../public/' . $chemin;
    $version = is_file($fichier) ? '?v=' . filemtime($fichier) : '';
    return e($chemin . $version);
}

// Logo de la créa : lettres noires en mode clair, blanches en mode sombre.
function logoUply(): string
{
    return 'images/logo-' . (themeSombre() ? 'blanc' : 'noir') . '.svg';
}

// Supprime la photo d'un élève sur le serveur.
// Seulement les photos envoyées par les élèves (images/profils/), jamais les autres images du site.
function supprimerPhoto(string $chemin): void
{
    $fichier = __DIR__ . '/../../public/' . $chemin;
    if (str_starts_with($chemin, 'images/profils/') && is_file($fichier)) {
        unlink($fichier);
    }
}
