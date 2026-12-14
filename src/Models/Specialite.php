<?php

declare(strict_types=1);

namespace App\Models;

class Specialite
{
     private int $id;
     private string $nom;
     private string $titre = ''; // grand titre du badge : DESIGNER, DEVELOPER, MARKETING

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

     public function getTitre(): string
     {
          return $this->titre;
     }
     public function setTitre(string $titre): self
     {
          $this->titre = $titre;
          return $this;
     }
}
