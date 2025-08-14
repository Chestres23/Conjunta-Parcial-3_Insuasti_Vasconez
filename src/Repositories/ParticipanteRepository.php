<?php
declare(strict_types=1);

namespace EduHack\Repositories;

use EduHack\interfaces\RepositoryInterface;
use EduHack\entities\Estudiante;
use EduHack\entities\MentorTecnico;
use EduHack\config\Database;
use PDO;

class ParticipanteRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if ($entity instanceof Estudiante) {
            $stmt = $this->db->prepare(
                "INSERT INTO estudiantes (id, nombre, email, nivel_habilidad, grado, institucion, tiempo_disponible_semanal, habilidades) 
                 VALUES (:id, :nombre, :email, :nivel, :grado, :institucion, :tiempo, :habilidades)"
            );
            return $stmt->execute([
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':email' => $entity->getEmail(),
                ':nivel' => $entity->getNivelHabilidad(),
                ':grado' => $entity->getGrado(),
                ':institucion' => $entity->getInstitucion(),
                ':tiempo' => $entity->getTiempoDisponibleSemanal(),
                ':habilidades' => json_encode($entity->getHabilidades())
            ]);
        } elseif ($entity instanceof MentorTecnico) {
            $stmt = $this->db->prepare(
                "INSERT INTO mentores (id, nombre, email, nivel_habilidad, especialidad, experiencia, disponibilidad_horaria) 
                 VALUES (:id, :nombre, :email, :nivel, :especialidad, :experiencia, :disponibilidad)"
            );
            return $stmt->execute([
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':email' => $entity->getEmail(),
                ':nivel' => $entity->getNivelHabilidad(),
                ':especialidad' => $entity->getEspecialidad(),
                ':experiencia' => $entity->getExperiencia(),
                ':disponibilidad' => $entity->getDisponibilidadHoraria()
            ]);
        }
        return false;
    }

    public function findById(string $id): ?object
    {
        $stmt = $this->db->prepare("SELECT * FROM estudiantes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new Estudiante(
                $row['id'], $row['nombre'], $row['email'], $row['nivel_habilidad'],
                $row['grado'], $row['institucion'], (int)$row['tiempo_disponible_semanal'],
                json_decode($row['habilidades'], true)
            );
        }

        $stmt = $this->db->prepare("SELECT * FROM mentores WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new MentorTecnico(
                $row['id'], $row['nombre'], $row['email'], $row['nivel_habilidad'],
                $row['especialidad'], (int)$row['experiencia'], $row['disponibilidad_horaria']
            );
        }
        return null;
    }

    public function findAll(): array
    {
        $result = [];

        $stmt = $this->db->query("SELECT * FROM estudiantes");
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new Estudiante(
                $row['id'], $row['nombre'], $row['email'], $row['nivel_habilidad'],
                $row['grado'], $row['institucion'], (int)$row['tiempo_disponible_semanal'],
                json_decode($row['habilidades'], true)
            );
        }

        $stmt = $this->db->query("SELECT * FROM mentores");
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new MentorTecnico(
                $row['id'], $row['nombre'], $row['email'], $row['nivel_habilidad'],
                $row['especialidad'], (int)$row['experiencia'], $row['disponibilidad_horaria']
            );
        }

        return $result;
    }

    public function update(object $entity): bool
    {
        // Implementar si es necesario para la prueba
        return false;
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM estudiantes WHERE id = :id");
        if ($stmt->execute([':id' => $id])) return true;

        $stmt = $this->db->prepare("DELETE FROM mentores WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
