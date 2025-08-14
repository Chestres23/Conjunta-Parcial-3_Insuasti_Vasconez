<?php
declare(strict_types=1);

namespace EduHack\Controllers;

use EduHack\repositories\RetoRepository;
use EduHack\entities\RetoReal;
use EduHack\entities\RetoExperimental;

class RetoController
{
    private RetoRepository $repository;

    public function __construct()
    {
        $this->repository = new RetoRepository();
    }

    public function crear(array $data): array
    {
        if (!isset($data['tipo'], $data['titulo'], $data['descripcion'], $data['complejidad'], $data['areasConocimiento'])) {
            return ['error' => 'Datos incompletos'];
        }

        if ($data['tipo'] === 'retoReal') {
            $reto = new RetoReal(
                uniqid('reto_'),
                $data['titulo'],
                $data['descripcion'],
                $data['complejidad'],
                $data['areasConocimiento'],
                $data['entidadColaboradora'] ?? ''
            );
        } elseif ($data['tipo'] === 'retoExperimental') {
            $reto = new RetoExperimental(
                uniqid('reto_'),
                $data['titulo'],
                $data['descripcion'],
                $data['complejidad'],
                $data['areasConocimiento'],
                $data['enfoquePedagogico'] ?? ''
            );
        } else {
            return ['error' => 'Tipo de reto inválido'];
        }

        $ok = $this->repository->create($reto);
        return ['success' => $ok, 'id' => $reto->getId()];
    }

    public function listar(): array
    {
        return $this->repository->findAll();
    }
    public function detalle(string $id): array
    {
        $reto = $this->repository->findById($id);
        if (!$reto)
            return ['error' => 'Reto no encontrado'];

        return [
            'id' => $reto->getId(),
            'titulo' => $reto->getTitulo(),
            'descripcion' => $reto->getDescripcion(),
            'tipo' => $reto->getTipo(),
            'complejidad' => $reto->getComplejidad(),
            'areasConocimiento' => $reto->getAreasConocimiento(),
            'atributosExtra' => $reto->getAtributosExtra()
        ];
    }

}
