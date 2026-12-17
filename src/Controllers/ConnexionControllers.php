<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CompetenceRepository;
use App\Models\CompteRepository;
use App\Models\EtudiantRepository;
use App\Models\ReseauRepository;
use App\Models\SpecialiteRepository;

require_once __DIR__ . '/../Helper/function.php';

// Connexion réservée aux élèves : mail scolaire obligatoire, puis formulaire de profil.
// Le compte connecté est gardé dans la session ($_SESSION['compte_id'], démarrée dans public/index.php).
class ConnexionControllers
{
    // Fin du mail scolaire accepté (à changer ici si le domaine de l'école est différent)
    private const DOMAINE_ECOLE = '@lamanu-student.fr';
    private const CONTRATS = ['stage', 'alternance', 'stage et alternance'];
    private const NIVEAUX = ['B1', 'B2'];
    private const DESCRIPTION_MIN = 30;
    private const DESCRIPTION_MAX = 150; // = VARCHAR(150) de etudiant.description
    private const FACULTATIFS = ['portfolio_url', 'linkedin_url']; // champs qu'on peut laisser vides

    public function connexion(): void
    {
        $erreur = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = strtolower(trim($_POST['email'] ?? ''));
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $compte = (new CompteRepository())->findByEmail($email);
            // même message dans tous les cas : on ne dit pas si le mail existe
            if ($compte === null || !password_verify($motDePasse, $compte->getMotDePasse())) {
                $erreur = 'Mail ou mot de passe incorrect.';
            } else {
                $this->ouvrirSession($compte->getId(), $compte->estAdmin());
                $this->rediriger('profil');
            }
        }

        // message posé par supprimer() (affiché une seule fois)
        $message = $_SESSION['message_connexion'] ?? '';
        unset($_SESSION['message_connexion']);

        render('Connexion/connexion', [
            'erreur' => $erreur,
            'message' => $message,
            'email' => $email,
            'domaine' => self::DOMAINE_ECOLE,
            'titre' => 'Connexion'
        ]);
    }

    public function inscription(): void
    {
        $erreurs = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = strtolower(trim($_POST['email'] ?? ''));
            $motDePasse = $_POST['mot_de_passe'] ?? '';
            $confirmation = $_POST['confirmation'] ?? '';
            $comptes = new CompteRepository();

            if (!$this->mailScolaire($email)) {
                $erreurs['email'] = 'Utilise ton mail scolaire (' . self::DOMAINE_ECOLE . ').';
            } elseif ($comptes->findByEmail($email) !== null) {
                $erreurs['email'] = 'Ce mail a déjà un compte, connecte-toi.';
            }
            if (strlen($motDePasse) < 8) {
                $erreurs['mot_de_passe'] = 'Le mot de passe doit faire 8 caractères minimum.';
            } elseif ($motDePasse !== $confirmation) {
                $erreurs['confirmation'] = 'Les deux mots de passe sont différents.';
            }

            if ($erreurs === []) {
                // si un profil existe déjà avec ce mail, on le rattache au compte
                $profil = (new EtudiantRepository())->findByEmail($email);
                $comptes->creer($email, password_hash($motDePasse, PASSWORD_DEFAULT), $profil?->getId());

                $this->ouvrirSession($comptes->findByEmail($email)->getId());
                $this->rediriger('profil');
            }
        }

        render('Connexion/inscription', [
            'erreurs' => $erreurs,
            'email' => $email,
            'domaine' => self::DOMAINE_ECOLE,
            'titre' => 'Créer mon compte'
        ]);
    }

    public function deconnexion(): void
    {
        unset($_SESSION['compte_id'], $_SESSION['est_admin']);
        session_regenerate_id(true);
        $this->rediriger('connexion');
    }

    // POST ?url=compte-supprimer : l'élève supprime son compte, son badge et sa photo.
    // Le bouton est dans un formulaire POST avec le jeton : un simple lien ne peut pas supprimer un compte.
    public function supprimer(): void
    {
        $comptes = new CompteRepository();
        $compte = $comptes->findById((int) ($_SESSION['compte_id'] ?? 0));
        if ($compte === null) {
            $this->rediriger('connexion'); // pas connecté
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !jetonValide()) {
            $this->rediriger('profil');
        }

        $etudiants = new EtudiantRepository();
        $etudiant = $compte->getEtudiantId() === null ? null : $etudiants->findById($compte->getEtudiantId());
        if ($etudiant !== null) {
            supprimerPhoto($etudiant->getPhoto());
            $etudiants->supprimer($etudiant->getId());
        }
        $comptes->supprimer($compte->getId());

        // déconnexion, puis message sur la page de connexion
        unset($_SESSION['compte_id'], $_SESSION['est_admin']);
        session_regenerate_id(true);
        $_SESSION['message_connexion'] = 'Ton compte a bien été supprimé, ainsi que ton badge et ta photo.';
        $this->rediriger('connexion');
    }

    // Formulaire du profil : tous les champs sont obligatoires, sauf le portfolio et le LinkedIn
    public function profil(): void
    {
        $comptes = new CompteRepository();
        $compte = $comptes->findById((int) ($_SESSION['compte_id'] ?? 0));
        if ($compte === null) {
            $this->rediriger('connexion'); // pas connecté
        }

        $etudiants = new EtudiantRepository();
        $existant = $compte->getEtudiantId() === null ? null : $etudiants->findById($compte->getEtudiantId());

        $competencesRepo = new CompetenceRepository();
        $choix = $competencesRepo->findParSpecialite(); // ce qu'on peut cocher, par spécialité
        $coches = $existant === null ? [] : $competencesRepo->findIdsParEtudiant($existant->getId());

        $valeurs = $this->valeursDepart($existant, $compte->getEmail());
        $erreurs = [];
        $enregistre = false;
        $photo = $existant?->getPhoto() ?? '';
        // null = pas encore de profil ; sinon le badge est-il visible sur le site ?
        $valide = $existant?->estValide();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs = $this->lireFormulaire();
            $erreurs = $this->verifier($valeurs);

            // cases cochées : on garde seulement des nombres, puis on contrôle qu'elles
            // appartiennent bien à la spécialité choisie (le HTML peut être modifié)
            $coches = array_values(array_unique(array_map('intval', (array) ($_POST['competences'] ?? []))));
            $autorises = array_map(fn($c) => $c->getId(), $choix[(int) $valeurs['specialite_id']] ?? []);
            if ($coches === []) {
                $erreurs['competences'] = 'Coche au moins une compétence ou un logiciel.';
            } elseif (array_diff($coches, $autorises) !== []) {
                $erreurs['competences'] = 'Une compétence cochée ne correspond pas à ta spécialité.';
            }

            // photo : obligatoire la 1re fois, ensuite on garde l'ancienne si rien n'est envoyé
            $envoyee = isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE;
            if ($envoyee) {
                $erreurPhoto = $this->verifierPhoto($_FILES['photo']);
                if ($erreurPhoto !== '') {
                    $erreurs['photo'] = $erreurPhoto;
                }
            } elseif ($photo === '') {
                $erreurs['photo'] = 'La photo est obligatoire.';
            }

            // la photo n'est rangée qu'une fois le formulaire valide
            if ($erreurs === [] && $envoyee) {
                $nouvellePhoto = $this->enregistrerPhoto($_FILES['photo'], $compte->getId(), $photo);
                if ($nouvellePhoto === '') {
                    $erreurs['photo'] = 'La photo n\'a pas pu être enregistrée, réessaie.';
                } else {
                    $photo = $nouvellePhoto;
                }
            }

            if ($erreurs === []) {
                $donnees = $valeurs + ['photo' => $photo];

                if ($existant === null) {
                    $idEtudiant = $etudiants->creer($donnees);
                    $comptes->lierEtudiant($compte->getId(), $idEtudiant);
                } else {
                    $idEtudiant = $existant->getId();
                    $etudiants->modifier($idEtudiant, $donnees);
                }
                $competencesRepo->remplacerPourEtudiant($idEtudiant, $coches);
                $valide = false; // nouveau ou modifié : en attente d'un admin
                // le verso du badge ("Mes réseaux") lit la table reseau : on y range aussi le LinkedIn
                $pseudo = mb_substr($valeurs['prenom'] . ' ' . $valeurs['nom'], 0, 100);
                (new ReseauRepository())->remplacerLinkedin($idEtudiant, $valeurs['linkedin_url'], $pseudo);
                $enregistre = true;
            }
        }

        render('Connexion/profil', [
            'jeton' => jetonCsrf(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'enregistre' => $enregistre,
            'valide' => $valide,
            'estAdmin' => $compte->estAdmin(),
            'photoActuelle' => $photo,
            'specialites' => (new SpecialiteRepository())->findAll(),
            'choix' => $choix,
            'coches' => $coches,
            'contrats' => self::CONTRATS,
            'niveaux' => self::NIVEAUX,
            'descriptionMin' => self::DESCRIPTION_MIN,
            'descriptionMax' => self::DESCRIPTION_MAX,
            'titre' => 'Mon profil'
        ]);
    }

    // ---------- outils ----------

    private function mailScolaire(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false
            && str_ends_with($email, self::DOMAINE_ECOLE);
    }

    // est_admin en session sert seulement à afficher le lien admin ;
    // la page admin, elle, revérifie le droit en base (AdminControllers)
    private function ouvrirSession(int $compteId, bool $estAdmin = false): void
    {
        session_regenerate_id(true); // nouvel identifiant de session à la connexion
        $_SESSION['compte_id'] = $compteId;
        $_SESSION['est_admin'] = $estAdmin;
    }

    private function rediriger(string $page): never
    {
        header('Location: ?url=' . $page);
        exit;
    }

    private function champsVides(): array
    {
        return ['prenom' => '', 'nom' => '', 'age' => '', 'ville' => '', 'contrat' => '', 'duree_stage' => '',
            'date_disponibilite' => '', 'niveau' => '', 'description' => '', 'portfolio_url' => '',
            'email' => '', 'telephone' => '', 'linkedin_url' => '', 'specialite_id' => ''];
    }

    // Valeurs affichées au départ : le profil existant, sinon vide (avec le mail scolaire)
    private function valeursDepart(?object $e, string $emailCompte): array
    {
        $valeurs = $this->champsVides();
        $valeurs['email'] = $emailCompte;
        if ($e === null) {
            return $valeurs;
        }
        return [
            'prenom' => $e->getPrenom(), 'nom' => $e->getNom(), 'age' => (string) $e->getAge(),
            'ville' => $e->getVille(), 'contrat' => $e->getContrat(), 'duree_stage' => $e->getDureeStage() ?? '',
            'date_disponibilite' => $e->getDateDisponibilite() ?? '', 'niveau' => $e->getNiveau(),
            'description' => $e->getDescription(), 'portfolio_url' => $e->getPortfolioUrl(),
            'email' => $e->getEmail() !== '' ? $e->getEmail() : $emailCompte,
            'telephone' => $e->getTelephone(), 'linkedin_url' => $e->getLinkedinUrl(),
            'specialite_id' => (string) $e->getSpecialiteId(),
        ];
    }

    // On ne garde que les champs attendus (liste blanche), nettoyés avec trim
    private function lireFormulaire(): array
    {
        $valeurs = [];
        foreach ($this->champsVides() as $nom => $vide) {
            $valeurs[$nom] = trim((string) ($_POST[$nom] ?? ''));
        }
        return $valeurs;
    }

    private function verifier(array $v): array
    {
        $erreurs = [];

        // 1. tous les champs doivent être remplis (sauf les facultatifs)
        foreach ($v as $nom => $valeur) {
            if ($valeur === '' && !in_array($nom, self::FACULTATIFS, true)) {
                $erreurs[$nom] = 'Ce champ est obligatoire.';
            }
        }

        // 2. règles propres à chaque champ (seulement si le champ est rempli)
        $regles = [
            'age' => [!isset($erreurs['age']) && (!ctype_digit($v['age']) || $v['age'] < 15 || $v['age'] > 99), 'Âge entre 15 et 99.'],
            'contrat' => [!isset($erreurs['contrat']) && !in_array($v['contrat'], self::CONTRATS, true), 'Choisis un contrat de la liste.'],
            'niveau' => [!isset($erreurs['niveau']) && !in_array($v['niveau'], self::NIVEAUX, true), 'Choisis B1 ou B2.'],
            'description' => [!isset($erreurs['description']) && mb_strlen($v['description']) < self::DESCRIPTION_MIN,
                'La description doit faire ' . self::DESCRIPTION_MIN . ' caractères minimum.'],
            'portfolio_url' => [$v['portfolio_url'] !== '' && filter_var($v['portfolio_url'], FILTER_VALIDATE_URL) === false, 'Lien invalide (https://...).'],
            'linkedin_url' => [$v['linkedin_url'] !== '' && filter_var($v['linkedin_url'], FILTER_VALIDATE_URL) === false, 'Lien invalide (https://...).'],
            'email' => [!isset($erreurs['email']) && filter_var($v['email'], FILTER_VALIDATE_EMAIL) === false, 'Mail invalide.'],
            'telephone' => [!isset($erreurs['telephone']) && !preg_match('/^[0-9 .+-]{10,20}$/', $v['telephone']), 'Téléphone invalide (10 à 20 chiffres).'],
            'date_disponibilite' => [!isset($erreurs['date_disponibilite']) && !$this->dateValide($v['date_disponibilite']), 'Date invalide.'],
        ];
        foreach ($regles as $nom => [$invalide, $message]) {
            if ($invalide) {
                $erreurs[$nom] = $message;
            }
        }

        // 3. la spécialité doit exister en base
        if (!isset($erreurs['specialite_id'])) {
            $ids = array_map(fn($s) => (string) $s->getId(), (new SpecialiteRepository())->findAll());
            if (!in_array($v['specialite_id'], $ids, true)) {
                $erreurs['specialite_id'] = 'Choisis une spécialité de la liste.';
            }
        }

        // longueurs max des colonnes SQL
        foreach (['prenom' => 100, 'nom' => 100, 'ville' => 100, 'duree_stage' => 50, 'description' => self::DESCRIPTION_MAX,
            'portfolio_url' => 255, 'linkedin_url' => 255, 'email' => 255] as $nom => $max) {
            if (!isset($erreurs[$nom]) && mb_strlen($v[$nom]) > $max) {
                $erreurs[$nom] = "$max caractères maximum.";
            }
        }

        return $erreurs;
    }

    private function dateValide(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }

    private function verifierPhoto(array $fichier): string
    {
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            return 'Problème pendant l\'envoi de la photo.';
        }
        if ($fichier['size'] > 2 * 1024 * 1024) {
            return 'Photo trop lourde (2 Mo maximum).';
        }
        if ($this->extensionPhoto($fichier['tmp_name']) === '') {
            return 'La photo doit être en JPG, PNG ou WEBP.';
        }
        return '';
    }

    // Extension déduite du vrai contenu du fichier (pas du nom donné par l'utilisateur)
    private function extensionPhoto(string $chemin): string
    {
        $infos = getimagesize($chemin);
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        return $infos === false ? '' : ($types[$infos['mime']] ?? '');
    }

    // Range la photo dans public/images/profils/ (dossier ignoré par git : ce sont des données du serveur).
    // Renvoie le chemin vu depuis public/ (comme en base), ou '' si l'enregistrement a échoué
    // (ex. dossier sans droit d'écriture sur l'hébergeur).
    private function enregistrerPhoto(array $fichier, int $compteId, string $anciennePhoto): string
    {
        $chemin = 'images/profils/etudiant-' . $compteId . '.' . $this->extensionPhoto($fichier['tmp_name']);
        $public = __DIR__ . '/../../public/';

        if (!move_uploaded_file($fichier['tmp_name'], $public . $chemin)) {
            return '';
        }

        // JPG remplacé par un PNG (par ex.) : on supprime l'ancien fichier, seulement s'il vient de ce dossier
        if ($anciennePhoto !== $chemin && str_starts_with($anciennePhoto, 'images/profils/') && is_file($public . $anciennePhoto)) {
            unlink($public . $anciennePhoto);
        }
        return $chemin;
    }
}
