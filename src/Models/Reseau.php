<?php

declare(strict_types=1);

namespace App\Models;

class Reseau
{
    private int $id;
    private string $nom;
    private string $pseudo;
    private string $url;
    private int $etudiant_id;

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

    public function getPseudo(): string
    {
        return $this->pseudo;
    }
    public function setPseudo(string $pseudo): self
    {
        $this->pseudo = $pseudo;
        return $this;
    }

    public function getUrl(): string
    {
        return $this->url;
    }
    public function setUrl(string $url): self
    {
        $this->url = $url;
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
}
