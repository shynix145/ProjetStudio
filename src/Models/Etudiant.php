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
    private string $ville = '';
    private ?string $duree_stage = null;        // NULL si alternance seule
    private ?string $date_disponibilite = null; // NULL = disponible maintenant
    private string $email = '';
    private string $telephone = '';
    private int $valide = 0;

    public function getId(): int
    {
        return $this->id;
    }
    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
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

    public function getAge(): int
    {
        return $this->age;
    }
    public function setAge(int $age): self
    {
        $this->age = $age;
        return $this;
    }

    public function getContrat(): string
    {
        return $this->contrat;
    }
    public function setContrat(string $contrat): self
    {
        $this->contrat = $contrat;
        return $this;
    }

    public function getNiveau(): string
    {
        return $this->niveau;
    }
    public function setNiveau(string $niveau): self
    {
        $this->niveau = $niveau;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getPortfolioUrl(): string
    {
        return $this->portfolio_url;
    }
    public function setPortfolioUrl(string $portfolio_url): self
    {
        $this->portfolio_url = $portfolio_url;
        return $this;
    }

    public function getLinkedinUrl(): string
    {
        return $this->linkedin_url;
    }
    public function setLinkedinUrl(string $linkedin_url): self
    {
        $this->linkedin_url = $linkedin_url;
        return $this;
    }

    public function getPhoto(): string
    {
        return $this->photo;
    }
    public function setPhoto(string $photo): self
    {
        $this->photo = $photo;
        return $this;
    }

    public function getSpecialiteId(): int
    {
        return $this->specialite_id;
    }
    public function setSpecialiteId(int $specialite_id): self
    {
        $this->specialite_id = $specialite_id;
        return $this;
    }

    public function getVille(): string
    {
        return $this->ville;
    }
    public function setVille(string $ville): self
    {
        $this->ville = $ville;
        return $this;
    }

    public function getDureeStage(): ?string
    {
        return $this->duree_stage;
    }
    public function setDureeStage(?string $duree_stage): self
    {
        $this->duree_stage = $duree_stage;
        return $this;
    }

    public function getDateDisponibilite(): ?string
    {
        return $this->date_disponibilite;
    }
    public function setDateDisponibilite(?string $date_disponibilite): self
    {
        $this->date_disponibilite = $date_disponibilite;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }
    public function setTelephone(string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    // 0 = en attente d'un admin, 1 = visible sur le site
    public function estValide(): bool
    {
        return $this->valide === 1;
    }
    public function setValide(int $valide): self
    {
        $this->valide = $valide;
        return $this;
    }
}
