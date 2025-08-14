<?php
declare(strict_types=1);

namespace EduHack\Repositories;

use EduHack\interfaces\RepositoryInterface;
use EduHack\entities\Hackathon;
use EduHack\config\Database;
use PDO;

class HackathonRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof Hackathon) return false;
        $stmt = $this->db->prepare(
            "INSERT INTO hackathons (id, nombre, fecha_inicio, fecha_fin, lugar)
             VALUES (:id, :nombre, :inicio, :fin, :lugar)"
        );
        return $stmt->execute([
            ':id' => $entity->getId(),
            ':nombre' => $entity->getNombre(),
            ':inicio' => $entity->getFechaInicio(),
            ':fin' => $entity->getFechaFin(),
            ':lugar' => $entity->getLugar()
        ]);
    }

    public function findById(string $id): ?object
    {
        $stmt = $this->db->prepare("SELECT * FROM hackathons WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) return null;

        return new Hackathon(
            $row['id'],
            $row['nombre'],
            $row['fecha_inicio'],
            $row['fecha_fin'],
            $row['lugar']
        );
    }

    public function findAll(): array
    {
        $result = [];
        $stmt = $this->db->query("SELECT * FROM hackathons");
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new Hackathon(
                $row['id'],
                $row['nombre'],
                $row['fecha_inicio'],
                $row['fecha_fin'],
                $row['lugar']
            );
        }
        return $result;
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof Hackathon) return false;
        $stmt = $this->db->prepare(
            "UPDATE hackathons
             SET nombre = :nombre,
                 fecha_inicio = :inicio,
                 fecha_fin = :fin,
                 lugar = :lugar
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $entity->getId(),
            ':nombre' => $entity->getNombre(),
            ':inicio' => $entity->getFechaInicio(),
            ':fin' => $entity->getFechaFin(),
            ':lugar' => $entity->getLugar()
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM hackathons WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
