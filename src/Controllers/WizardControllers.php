<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CompetenceRepository;
use App\Models\EtudiantRepository;
use App\Models\ReseauRepository;
use App\Models\SpecialiteRepository;

require_once __DIR__ . '/../Helper/function.php';

class WizardControllers
{
    // Les choix de chaque étape : valeur envoyée dans l'URL => texte affiché
    private array $domaines = [
        'dev' => 'Développement et Data',
        'creation' => 'Création numérique et web design',
        'marketing' => 'Marketing digital, communication et stratégie commerciales'
    ];

    // Les projets dépendent du domaine choisi à l'étape 1
    private array $projets = [
        'dev' => [
            'refonte' => 'Refonte de site web',
            'front' => 'Front end',
            'back' => 'Back end',
            'data' => 'Base de données / Data',
            'cyber' => 'Cybersécurité',
            'polyvalent' => 'Besoin polyvalent'
        ],
        'creation' => [
            'webdesign' => 'Webdesign',
            'graphique' => 'Design graphique',
            'uxui' => 'UX/UI',
            'branding' => 'Branding',
            'print' => 'Print',
            'polyvalent' => 'Besoin polyvalent'
        ],
        'marketing' => [
            'seo' => 'SEO / SEA',
            'community' => 'Community management',
            'social' => 'Social Media',
            'content' => 'Content marketing',
            'polyvalent' => 'Besoin polyvalent'
        ]
    ];

    private array $contrats = [
        'stage' => 'Stage',
        'alternance' => 'Alternance',
        'stage_alternance' => 'Stage et alternance',
        'inconnu' => 'Je ne sais pas'
    ];

    // 'tous' = Sans importance : on ne filtre pas sur le niveau
    private array $niveaux = ['B1' => 'B1', 'B2' => 'B2', 'B3' => 'B3', 'tous' => 'Sans importance'];

    // Lit une réponse dans l'URL ; si elle est absente ou invalide, on prend le 1er choix
    // (on n'accepte que les valeurs de la liste : l'URL peut être modifiée par n'importe qui)
    private function lire(string $cle, array $autorises): string
    {
        $valeur = $_GET[$cle] ?? '';
        if (isset($autorises[$valeur])) {
            return $valeur;
        }
        return (string) array_keys($autorises)[0];
    }

    public function index(): void
    {
        $etape = (int) ($_GET['etape'] ?? 1);
        if ($etape < 1 || $etape > 4) {
            $etape = 1;
        }

        // Réponses déjà données (elles voyagent d'étape en étape dans l'URL)
        $domaine = $this->lire('domaine', $this->domaines);
        $projet = $this->lire('projet', $this->projets[$domaine]);
        $contrat = $this->lire('contrat', $this->contrats);
        $niveau = $this->lire('niveau', $this->niveaux);

        // Ce qui change selon l'étape : le champ, la liste de choix, la question...
        $cache = []; // réponses des étapes précédentes, renvoyées en champs cachés
        $icones = [];
        $questionPc = '';

        if ($etape === 1) {
            $champ = 'domaine';
            $choix = $this->domaines;
            $valeur = $domaine;
            $question = 'Quel est votre besoin ?';
            $questionPc = 'Quelle filière recherchez-vous ?';
            $variante = 'liste';
            $icones = ['dev' => 'laptop', 'creation' => 'palette', 'marketing' => 'audio'];
        } elseif ($etape === 2) {
            $champ = 'projet';
            $choix = $this->projets[$domaine];
            $valeur = $projet;
            $question = 'Quel type de projet souhaitez-vous réaliser ?';
            $variante = 'grille';
            $cache = ['domaine' => $domaine];
        } elseif ($etape === 3) {
            $champ = 'contrat';
            $choix = $this->contrats;
            $valeur = $contrat;
            $question = 'Quel type de contrat souhaiteriez-vous proposer à un étudiant ?';
            $variante = 'grille';
            $icones = ['stage' => 'laptop', 'alternance' => 'briefcase', 'stage_alternance' => 'clipboard', 'inconnu' => 'personne'];
            $cache = ['domaine' => $domaine, 'projet' => $projet];
        } else {
            $champ = 'niveau';
            $choix = $this->niveaux;
            $valeur = $niveau;
            $question = 'Quel niveau d\'étude privilégiez-vous pour votre recrutement ?';
            $variante = 'niveaux';
            $cache = ['domaine' => $domaine, 'projet' => $projet, 'contrat' => $contrat];
        }

        // Sens de la navigation : sert à choisir le côté d'où l'étape arrive (animation CSS)
        $sens = 'suivant';
        if (($_GET['sens'] ?? '') === 'retour') {
            $sens = 'retour';
        }

        // Bouton Retour : étape précédente avec les réponses déjà données
        $retour = '?url=accueil';
        if ($etape > 1) {
            $retour = '?url=wizard&sens=retour&etape=' . ($etape - 1);
            foreach ($cache as $nom => $reponse) {
                $retour .= '&' . $nom . '=' . $reponse;
            }
        }

        // Bouton Valider : étape suivante, ou la page des résultats après l'étape 4
        $suivant = ['url' => 'resultats'];
        if ($etape < 4) {
            $suivant = ['url' => 'wizard', 'etape' => $etape + 1];
        }

        render('Wizard/etape', [
            'etape' => $etape,
            'champ' => $champ,
            'choix' => $choix,
            'valeur' => $valeur,
            'question' => $question,
            'questionPc' => $questionPc,
            'variante' => $variante,
            'icones' => $icones,
            'retour' => $retour,
            'sens' => $sens,
            'champsCaches' => $suivant + $cache,
            'titre' => 'Trouvez votre étudiant parfait'
        ]);
    }

    public function resultats(): void
    {
        $domaine = $this->lire('domaine', $this->domaines);
        $contrat = $this->lire('contrat', $this->contrats);
        $niveau = $this->lire('niveau', $this->niveaux);

        // Domaine choisi => id des spécialités en base
        $specialites = [1];
        if ($domaine === 'dev') {
            $specialites = [2];
        } elseif ($domaine === 'creation') {
            $specialites = [1, 3];
        }

        // Contrats acceptés ("alternance" doit aussi trouver "stage et alternance")
        $contratsOk = [];
        if ($contrat === 'stage') {
            $contratsOk = ['stage', 'stage et alternance'];
        } elseif ($contrat === 'alternance') {
            $contratsOk = ['alternance', 'stage et alternance'];
        } elseif ($contrat === 'stage_alternance') {
            $contratsOk = ['stage et alternance'];
        }

        // On garde les 3 premiers profils qui correspondent
        $trouves = [];
        foreach ((new EtudiantRepository())->findAll() as $etudiant) {
            if (!in_array($etudiant->getSpecialiteId(), $specialites)) {
                continue;
            }
            // liste vide = "Je ne sais pas" : pas de filtre sur le contrat
            if ($contratsOk && !in_array($etudiant->getContrat(), $contratsOk)) {
                continue;
            }
            // "Sans importance" : tous les niveaux sont acceptés
            if ($niveau !== 'tous' && $etudiant->getNiveau() !== $niveau) {
                continue;
            }
            $trouves[] = $etudiant;
            if (count($trouves) === 3) {
                break;
            }
        }

        // Mêmes données que la page des badges (EtudiantControllers) :
        // id de la spécialité => l'objet Specialite ; id de l'étudiant => réseaux / compétences
        $specialites = [];
        foreach ((new SpecialiteRepository())->findAll() as $specialite) {
            $specialites[$specialite->getId()] = $specialite;
        }

        render('Wizard/resultats', [
            'etudiants' => $trouves,
            'specialites' => $specialites,
            'reseaux' => (new ReseauRepository())->findAllParEtudiant(),
            'competences' => (new CompetenceRepository())->findAllParEtudiant(),
            'titre' => 'Vos profils'
        ]);
    }
}
