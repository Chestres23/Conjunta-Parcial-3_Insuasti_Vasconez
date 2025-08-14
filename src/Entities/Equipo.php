<?php
declare(strict_types=1);

namespace EduHack\entities;

final class Equipo
{
    private string $id;
    private string $nombre;
    private string $hackathonId;
    private array $participanteIds;
    private array $retoIds;

    public function __construct(
        string $id,
        string $nombre,
        string $hackathonId,
        array $participanteIds,
        array $retoIds = []
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->hackathonId = $hackathonId;
        $this->participanteIds = $participanteIds;
        $this->retoIds = $retoIds;
    }

    // Getters
    public function getId(): string { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getHackathonId(): string { return $this->hackathonId; }
    public function getParticipanteIds(): array { return $this->participanteIds; }
    public function getRetoIds(): array { return $this->retoIds; }

    // Setters
    public function setId(string $id): void { $this->id = $id; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setHackathonId(string $hackathonId): void { $this->hackathonId = $hackathonId; }
    public function setParticipanteIds(array $ids): void { $this->participanteIds = $ids; }
    public function setRetoIds(array $ids): void { $this->retoIds = $ids; }
}
