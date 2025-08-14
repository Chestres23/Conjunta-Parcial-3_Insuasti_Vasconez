<?php
declare(strict_types=1);

namespace EduHack\entities;

abstract class Participante
{
    private string $id;
    private string $tipo;
    private string $nombre;
    private string $email;
    private string $nivelHabilidad;

    public function __construct(
        string $id,
        string $tipo,
        string $nombre,
        string $email,
        string $nivelHabilidad
    ) {
        $this->id = $id;
        $this->tipo = $tipo;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->nivelHabilidad = $nivelHabilidad;
    }

    // Getters
    public function getId(): string { return $this->id; }
    public function getTipo(): string { return $this->tipo; }
    public function getNombre(): string { return $this->nombre; }
    public function getEmail(): string { return $this->email; }
    public function getNivelHabilidad(): string { return $this->nivelHabilidad; }

    // Setters
    public function setId(string $id): void { $this->id = $id; }
    public function setTipo(string $tipo): void { $this->tipo = $tipo; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setNivelHabilidad(string $nivelHabilidad): void { $this->nivelHabilidad = $nivelHabilidad; }
}
