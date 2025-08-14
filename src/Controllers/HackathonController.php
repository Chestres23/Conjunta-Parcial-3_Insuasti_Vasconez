<?php
declare(strict_types=1);

namespace EduHack\Controllers;

use EduHack\repositories\HackathonRepository;
use EduHack\entities\Hackathon;

class HackathonController
{
    private HackathonRepository $repository;

    public function __construct()
    {
        $this->repository = new HackathonRepository();
    }

    public function crear(array $data): array
    {
        if (!isset($data['nombre'], $data['fecha_inicio'], $data['fecha_fin'], $data['lugar'])) {
            return ['error' => 'Datos incompletos'];
        }

        $hackathon = new Hackathon(
            uniqid('hack_'),
            $data['nombre'],
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['lugar']
        );

        $ok = $this->repository->create($hackathon);
        return ['success' => $ok, 'id' => $hackathon->getId()];
    }

    public function listar(): array
    {
        return $this->repository->findAll();
    }
    public function retosPopulares(string $hackathonId, int $limit = 5): array
    {
        $equipoRepo = new \EduHack\repositories\EquipoRepository();
        return $equipoRepo->retosPopularesPorHackathon($hackathonId, $limit);
    }

}
