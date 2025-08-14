<?php
declare(strict_types=1);

namespace EduHack\entities;

final class RetoExperimental extends RetoSolucionable
{
    private string $enfoquePedagogico;

    public function __construct(
        string $id,
        string $titulo,
        string $descripcion,
        string $complejidad,
        array $areasConocimiento,
        string $enfoquePedagogico
    ) {
        parent::__construct($id, 'retoExperimental', $titulo, $descripcion, $complejidad, $areasConocimiento);
        $this->enfoquePedagogico = $enfoquePedagogico;
    }

    public function getEnfoquePedagogico(): string { return $this->enfoquePedagogico; }
    public function setEnfoquePedagogico(string $enfoque): void { $this->enfoquePedagogico = $enfoque; }
}
