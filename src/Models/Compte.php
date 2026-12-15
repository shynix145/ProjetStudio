<?php

declare(strict_types=1);

namespace App\Models;

class Compte
{
    private int $id;
    private string $email;
    private string $mot_de_passe;
    private ?int $etudiant_id = null; // NULL tant que le profil n'est pas rempli

    public function getId(): int
    {
        return $this->id;
    }
    public function setId(int $id): self
    {
        $this->id = $id;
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

    public function getMotDePasse(): string
    {
        return $this->mot_de_passe;
    }
    public function setMotDePasse(string $mot_de_passe): self
    {
        $this->mot_de_passe = $mot_de_passe;
        return $this;
    }

    public function getEtudiantId(): ?int
    {
        return $this->etudiant_id;
    }
    public function setEtudiantId(?int $etudiant_id): self
    {
        $this->etudiant_id = $etudiant_id;
        return $this;
    }
}
