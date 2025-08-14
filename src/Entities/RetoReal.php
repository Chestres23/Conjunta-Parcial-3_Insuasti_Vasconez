<?php
declare(strict_types=1);

namespace EduHack\entities;

final class RetoReal extends RetoSolucionable
{
    private string $entidadColaboradora;

    public function __construct(
        string $id,
        string $titulo,
        string $descripcion,
        string $complejidad,
        array $areasConocimiento,
        string $entidadColaboradora
    ) {
        parent::__construct($id, 'retoReal', $titulo, $descripcion, $complejidad, $areasConocimiento);
        $this->entidadColaboradora = $entidadColaboradora;
    }

    public function getEntidadColaboradora(): string { return $this->entidadColaboradora; }
    public function setEntidadColaboradora(string $entidad): void { $this->entidadColaboradora = $entidad; }
}
