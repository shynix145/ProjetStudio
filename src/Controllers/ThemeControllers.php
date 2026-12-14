<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Helper/function.php';

// Mode sombre : le choix est gardé dans un cookie "theme" (valable 1 an).
// Le layout lit ce cookie et écrit <html data-theme="sombre"> (voir themeSombre()).
class ThemeControllers
{
    // POST ?url=theme : bouton engrenage du header
    public function basculer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nouveau = themeSombre() ? 'clair' : 'sombre';

            setcookie('theme', $nouveau, [
                'expires' => time() + 365 * 24 * 3600,  // 1 an
                'path' => '/',
                'httponly' => true,                     // le JavaScript n'en a pas besoin
                'samesite' => 'Lax',
            ]);
        }

        // on revient sur la page où l'on était
        header('Location: ' . $this->pageDeRetour());
        exit;
    }

    // La page d'origine, envoyée par le formulaire. On n'accepte qu'une adresse
    // du site ("?url=...") : sinon n'importe qui pourrait rediriger vers un autre site.
    private function pageDeRetour(): string
    {
        $retour = (string) ($_POST['retour'] ?? '');
        if (preg_match('/^\?url=[\w&=%.-]*$/', $retour) === 1) {
            return $retour;
        }
        return '?url=accueil';
    }
}
