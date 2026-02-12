<?php

declare(strict_types=1);

namespace App\Entity;

final class Filiere
{
    private  $id;
    private  $libelle;

    public function __construct( $id,  $libelle)
    {
        $this->setId($id);
        $this->setLibelle($libelle);
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId( $id)
    {
        if ($id !== null && $id <= 0) {
            throw new \InvalidArgumentException("Id filière invalide : doit être positif.");
        }
        $this->id = $id;
    }

    public function getLibelle()
    {
        return $this->libelle;
    }

    public function setLibelle( $libelle)
    {
        $libelle = trim($libelle);
        if ($libelle === '') {
            throw new \InvalidArgumentException("Libellé obligatoire.");
        }
        $this->libelle = $libelle;
    }
}
?>