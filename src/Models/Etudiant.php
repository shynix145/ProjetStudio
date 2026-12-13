<?php

declare(strict_types=1);

namespace App\Models;

class Etudiant
{
    private int $id;
    private string $prenom;
    private string $nom;
    private int $age;
    private string $contrat;
    private string $niveau;
    private string $description;
    private string $portfolio_url;
    private string $linkedin_url;
    private string $photo;
    private int $specialite_id;

    public function getId(): int { return $this->id; }
    public function setId(int $id): self { $this->id = $id; return $this; }

    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): self { $this->prenom = $prenom; return $this; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = $nom; return $this; }

    public function getAge(): int { return $this->age; }
    public function setAge(int $age): self { $this->age = $age; return $this; }

    public function getContrat(): string { return $this->contrat; }
    public function setContrat(string $contrat): self { $this->contrat = $contrat; return $this; }

    public function getNiveau(): string { return $this->niveau; }
    public function setNiveau(string $niveau): self { $this->niveau = $niveau; return $this; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): self { $this->description = $description; return $this; }

    public function getPortfolioUrl(): string { return $this->portfolio_url; }
    public function setPortfolioUrl(string $portfolio_url): self { $this->portfolio_url = $portfolio_url; return $this; }

    public function getLinkedinUrl(): string { return $this->linkedin_url; }
    public function setLinkedinUrl(string $linkedin_url): self { $this->linkedin_url = $linkedin_url; return $this; }

    public function getPhoto(): string { return $this->photo; }
    public function setPhoto(string $photo): self { $this->photo = $photo; return $this; }

    public function getSpecialiteId(): int { return $this->specialite_id; }
    public function setSpecialiteId(int $specialite_id): self { $this->specialite_id = $specialite_id; return $this; }
}
