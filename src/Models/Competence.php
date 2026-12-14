<?php

declare(strict_types=1);

namespace App\Models;

class Competence
{
    private int $id;
    private string $nom;
    private string $type;              // 'competence' ou 'logiciel'
    private ?string $icone = null;     // image du logiciel, NULL pour une compétence
    private int $etudiant_id = 0;      // rempli quand on charge les compétences d'un étudiant

    public function getId(): int
    {
        return $this->id;
    }
    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getIcone(): ?string
    {
        return $this->icone;
    }
    public function setIcone(?string $icone): self
    {
        $this->icone = $icone;
        return $this;
    }

    public function getEtudiantId(): int
    {
        return $this->etudiant_id;
    }
    public function setEtudiantId(int $etudiant_id): self
    {
        $this->etudiant_id = $etudiant_id;
        return $this;
    }

    public function estLogiciel(): bool
    {
        return $this->type === 'logiciel';
    }

    // 2 lettres affichées quand le logiciel n'a pas d'icône : "Visual Studio Code" -> "VS", "Figma" -> "Fi"
    public function getAbreviation(): string
    {
        $mots = explode(' ', $this->nom);
        if (count($mots) > 1) {
            return mb_strtoupper(mb_substr($mots[0], 0, 1) . mb_substr($mots[1], 0, 1));
        }
        return mb_substr($this->nom, 0, 2);
    }
}
