<?php
declare(strict_types=1);

namespace EduHack\entities;

abstract class RetoSolucionable
{
    private string $id;
    private string $tipo;
    private string $titulo;
    private string $descripcion;
    private string $complejidad;
    private array $areasConocimiento;

    public function __construct(
        string $id,
        string $tipo,
        string $titulo,
        string $descripcion,
        string $complejidad,
        array $areasConocimiento
    ) {
        $this->id = $id;
        $this->tipo = $tipo;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->complejidad = $complejidad;
        $this->areasConocimiento = $areasConocimiento;
    }

    // Getters
    public function getId(): string { return $this->id; }
    public function getTipo(): string { return $this->tipo; }
    public function getTitulo(): string { return $this->titulo; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getComplejidad(): string { return $this->complejidad; }
    public function getAreasConocimiento(): array { return $this->areasConocimiento; }

    // Setters
    public function setId(string $id): void { $this->id = $id; }
    public function setTipo(string $tipo): void { $this->tipo = $tipo; }
    public function setTitulo(string $titulo): void { $this->titulo = $titulo; }
    public function setDescripcion(string $descripcion): void { $this->descripcion = $descripcion; }
    public function setComplejidad(string $complejidad): void { $this->complejidad = $complejidad; }
    public function setAreasConocimiento(array $areas): void { $this->areasConocimiento = $areas; }
}
