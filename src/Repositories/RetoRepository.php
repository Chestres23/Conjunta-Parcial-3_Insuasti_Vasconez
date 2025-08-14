<?php
declare(strict_types=1);

namespace EduHack\Repositories;

use EduHack\interfaces\RepositoryInterface;
use EduHack\entities\RetoReal;
use EduHack\entities\RetoExperimental;
use EduHack\config\Database;
use PDO;

class RetoRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if ($entity instanceof RetoReal) {
            $stmt = $this->db->prepare(
                "INSERT INTO retos (id, tipo, titulo, descripcion, complejidad, areas_conocimiento, entidad_colaboradora) 
                 VALUES (:id, 'retoReal', :titulo, :descripcion, :complejidad, :areas, :entidad)"
            );
            return $stmt->execute([
                ':id' => $entity->getId(),
                ':titulo' => $entity->getTitulo(),
                ':descripcion' => $entity->getDescripcion(),
                ':complejidad' => $entity->getComplejidad(),
                ':areas' => json_encode($entity->getAreasConocimiento()),
                ':entidad' => $entity->getEntidadColaboradora()
            ]);
        } elseif ($entity instanceof RetoExperimental) {
            $stmt = $this->db->prepare(
                "INSERT INTO retos (id, tipo, titulo, descripcion, complejidad, areas_conocimiento, enfoque_pedagogico) 
                 VALUES (:id, 'retoExperimental', :titulo, :descripcion, :complejidad, :areas, :enfoque)"
            );
            return $stmt->execute([
                ':id' => $entity->getId(),
                ':titulo' => $entity->getTitulo(),
                ':descripcion' => $entity->getDescripcion(),
                ':complejidad' => $entity->getComplejidad(),
                ':areas' => json_encode($entity->getAreasConocimiento()),
                ':enfoque' => $entity->getEnfoquePedagogico()
            ]);
        }
        return false;
    }

    public function findById(string $id): ?object
    {
        $stmt = $this->db->prepare("SELECT * FROM retos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        if ($row['tipo'] === 'retoReal') {
            return new RetoReal(
                $row['id'], $row['titulo'], $row['descripcion'], $row['complejidad'],
                json_decode($row['areas_conocimiento'], true), $row['entidad_colaboradora']
            );
        } else {
            return new RetoExperimental(
                $row['id'], $row['titulo'], $row['descripcion'], $row['complejidad'],
                json_decode($row['areas_conocimiento'], true), $row['enfoque_pedagogico']
            );
        }
    }

    public function findAll(): array
    {
        $result = [];
        $stmt = $this->db->query("SELECT * FROM retos");
        foreach ($stmt->fetchAll() as $row) {
            $result[] = $this->findById($row['id']);
        }
        return $result;
    }

    public function update(object $entity): bool { return false; }
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM retos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
