<?php
declare(strict_types=1);

namespace EduHack\Controllers;

use EduHack\repositories\ParticipanteRepository;
use EduHack\entities\Estudiante;
use EduHack\entities\MentorTecnico;

class ParticipanteController
{
    private ParticipanteRepository $repository;

    public function __construct()
    {
        $this->repository = new ParticipanteRepository();
    }

    public function registrar(array $data): array
    {
        if (!isset($data['tipo'], $data['nombre'], $data['email'], $data['nivelHabilidad'])) {
            return ['error' => 'Datos incompletos'];
        }

        if ($data['tipo'] === 'estudiante') {
            $participante = new Estudiante(
                uniqid('est_'),
                $data['nombre'],
                $data['email'],
                $data['nivelHabilidad'],
                $data['grado'] ?? '',
                $data['institucion'] ?? '',
                (int) ($data['tiempoDisponibleSemanal'] ?? 0),
                $data['habilidades'] ?? []
            );
        } elseif ($data['tipo'] === 'mentorTecnico') {
            $participante = new MentorTecnico(
                uniqid('men_'),
                $data['nombre'],
                $data['email'],
                $data['nivelHabilidad'],
                $data['especialidad'] ?? '',
                (int) ($data['experiencia'] ?? 0),
                $data['disponibilidadHoraria'] ?? ''
            );
        } else {
            return ['error' => 'Tipo de participante inválido'];
        }

        $ok = $this->repository->create($participante);
        return ['success' => $ok, 'id' => $participante->getId()];
    }

    public function listar(): array
    {
        return $this->repository->findAll();
    }

    public function detalle(string $id): array
    {
        $p = $this->repository->findById($id);
        if (!$p)
            return ['error' => 'Participante no encontrado'];

        return [
            'id' => $p->getId(),
            'nombre' => $p->getNombre(),
            'email' => $p->getEmail(),
            'nivelHabilidad' => $p->getNivelHabilidad(),
            'tipo' => $p->getTipo(),
            'atributosExtra' => $p->getAtributosExtra()
        ];
    }



}
