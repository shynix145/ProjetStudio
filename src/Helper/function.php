<?php

declare(strict_types=1);

function render(string $view, array $donnees = []): void
{
    extract($donnees);
    // démarre la mise en mémoire tampon de sortie
    ob_start();

    // Inclut la vue
    require_once __DIR__ . '/../Views/' . $view . '.php';

    // Récupère le contenu mis en mémoire tampon et le nettoie
    $content = ob_get_clean();

    // Inclut le layout principal 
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

// Mode sombre choisi ? (cookie posé par ThemeControllers)
function themeSombre(): bool
{
    return ($_COOKIE['theme'] ?? '') === 'sombre';
}
