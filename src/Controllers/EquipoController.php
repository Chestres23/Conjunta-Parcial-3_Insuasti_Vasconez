<?php
declare(strict_types=1);

namespace EduHack\Controllers;

use EduHack\repositories\EquipoRepository;
use EduHack\entities\Equipo;

class EquipoController
{
    private EquipoRepository $repository;

    public function __construct()
    {
        $this->repository = new EquipoRepository();
    }

    public function crear(array $data): array
    {
        if (!isset($data['nombre'], $data['hackathonId'], $data['participanteIds'])) {
            return ['error' => 'Datos incompletos'];
        }

        $equipo = new Equipo(
            uniqid('equipo_'),
            $data['nombre'],
            $data['hackathonId'],
            $data['participanteIds'],
            [] // los retos se asignan aparte
        );

        $ok = $this->repository->create($equipo);
        return ['success' => $ok, 'id' => $equipo->getId()];
    }

    public function listar(): array
    {
        return $this->repository->findAll();
    }

    public function asignarReto(string $equipoId, string $retoId): array
    {
        $ok = $this->repository->asignarReto($equipoId, $retoId);
        return ['success' => $ok];
    }

    /** Respuesta formateada como la consigna */
    public function listarRetos(string $equipoId): array
    {
        $equipo = $this->repository->findById($equipoId);
        if (!$equipo)
            return ['error' => 'Equipo no encontrado'];

        $retos = $this->repository->obtenerRetosDetallePorEquipo($equipoId);

        return [
            'equipoId' => $equipo->getId(),
            'nombre' => $equipo->getNombre(),
            'retosAsignados' => $retos
        ];
    }

    /** Respuesta formateada como la consigna */


    public function equiposPorReto(string $retoId): array
    {
        // Necesitamos título del reto
        $retoRepo = new \EduHack\repositories\RetoRepository();
        $reto = $retoRepo->findById($retoId);
        if (!$reto)
            return ['error' => 'Reto no encontrado'];

        $equipos = $this->repository->obtenerEquiposResumenPorReto($retoId);

        return [
            'retoId' => $reto->getId(),
            'titulo' => $reto->getTitulo(),
            'equiposAsignados' => $equipos
        ];
    }
}

