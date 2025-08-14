<?php
declare(strict_types=1);

namespace EduHack\entities;

final class Hackathon
{
    private string $id;
    private string $nombre;
    private string $fechaInicio;
    private string $fechaFin;
    private string $lugar;

    public function __construct(
        string $id,
        string $nombre,
        string $fechaInicio,
        string $fechaFin,
        string $lugar
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->lugar = $lugar;
    }

    // Getters
    public function getId(): string { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getFechaInicio(): string { return $this->fechaInicio; }
    public function getFechaFin(): string { return $this->fechaFin; }
    public function getLugar(): string { return $this->lugar; }

    // Setters
    public function setId(string $id): void { $this->id = $id; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setFechaInicio(string $fechaInicio): void { $this->fechaInicio = $fechaInicio; }
    public function setFechaFin(string $fechaFin): void { $this->fechaFin = $fechaFin; }
    public function setLugar(string $lugar): void { $this->lugar = $lugar; }
}
