<?php
declare(strict_types=1);

namespace EduHack\Repositories;

use EduHack\interfaces\RepositoryInterface;
use EduHack\entities\Equipo;
use EduHack\config\Database;
use PDO;

class EquipoRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof Equipo) return false;

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO equipos (id, nombre, hackathon_id)
                 VALUES (:id, :nombre, :hackathon_id)"
            );
            $ok = $stmt->execute([
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':hackathon_id' => $entity->getHackathonId()
            ]);
            if (!$ok) { $this->db->rollBack(); return false; }

            // Inserta participantes en tabla intermedia
            $ips = $entity->getParticipanteIds();
            if (!empty($ips)) {
                $stmtEP = $this->db->prepare(
                    "INSERT INTO equipo_participante (equipo_id, participante_id)
                     VALUES (:equipo_id, :participante_id)"
                );
                foreach ($ips as $pid) {
                    $stmtEP->execute([
                        ':equipo_id' => $entity->getId(),
                        ':participante_id' => $pid
                    ]);
                }
            }

            // Los retos se asignan con asignarReto(); no en create()
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function findById(string $id): ?object
    {
        $stmt = $this->db->prepare("SELECT * FROM equipos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) return null;

        // Participantes
        $stmtP = $this->db->prepare(
            "SELECT participante_id FROM equipo_participante WHERE equipo_id = :id"
        );
        $stmtP->execute([':id' => $id]);
        $participantes = array_map(fn($r) => $r['participante_id'], $stmtP->fetchAll());

        // Retos
        $stmtR = $this->db->prepare(
            "SELECT reto_id FROM equipo_reto WHERE equipo_id = :id"
        );
        $stmtR->execute([':id' => $id]);
        $retos = array_map(fn($r) => $r['reto_id'], $stmtR->fetchAll());

        return new Equipo(
            $row['id'],
            $row['nombre'],
            $row['hackathon_id'],
            $participantes,
            $retos
        );
    }

    public function findAll(): array
    {
        $result = [];
        $stmt = $this->db->query("SELECT * FROM equipos");
        foreach ($stmt->fetchAll() as $row) {
            $result[] = $this->findById($row['id']);
        }
        return $result;
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof Equipo) return false;

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "UPDATE equipos
                 SET nombre = :nombre,
                     hackathon_id = :hackathon_id
                 WHERE id = :id"
            );
            $ok = $stmt->execute([
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':hackathon_id' => $entity->getHackathonId()
            ]);
            if (!$ok) { $this->db->rollBack(); return false; }

            // Reemplaza participantes
            $stmtDel = $this->db->prepare("DELETE FROM equipo_participante WHERE equipo_id = :id");
            $stmtDel->execute([':id' => $entity->getId()]);

            $ips = $entity->getParticipanteIds();
            if (!empty($ips)) {
                $stmtEP = $this->db->prepare(
                    "INSERT INTO equipo_participante (equipo_id, participante_id)
                     VALUES (:equipo_id, :participante_id)"
                );
                foreach ($ips as $pid) {
                    $stmtEP->execute([
                        ':equipo_id' => $entity->getId(),
                        ':participante_id' => $pid
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM equipos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ---- Relaciones y consultas específicas ----

    public function asignarReto(string $equipoId, string $retoId): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO equipo_reto (equipo_id, reto_id, estado)
             VALUES (:equipo_id, :reto_id, 'en_progreso')
             ON DUPLICATE KEY UPDATE reto_id = reto_id"
        );
        return $stmt->execute([':equipo_id' => $equipoId, ':reto_id' => $retoId]);
    }

    /** Retorna SOLO IDs de retos (compatibilidad) */
    public function obtenerRetosPorEquipo(string $equipoId): array
    {
        $stmt = $this->db->prepare(
            "SELECT reto_id FROM equipo_reto WHERE equipo_id = :id"
        );
        $stmt->execute([':id' => $equipoId]);
        return array_map(fn($r) => $r['reto_id'], $stmt->fetchAll());
    }

    /** Retorna detalle de retos como pide la consigna */
    public function obtenerRetosDetallePorEquipo(string $equipoId): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.id, r.titulo, r.tipo, r.complejidad, er.estado
             FROM equipo_reto er
             JOIN retos r ON r.id = er.reto_id
             WHERE er.equipo_id = :id"
        );
        $stmt->execute([':id' => $equipoId]);
        return $stmt->fetchAll();
    }

    /** Equipos (objetos) que trabajan un reto dado */
    public function obtenerEquiposPorReto(string $retoId): array
    {
        $stmt = $this->db->prepare(
            "SELECT e.* FROM equipos e
             JOIN equipo_reto er ON e.id = er.equipo_id
             WHERE er.reto_id = :reto"
        );
        $stmt->execute([':reto' => $retoId]);
        $equipos = [];
        foreach ($stmt->fetchAll() as $row) {
            $equipos[] = $this->findById($row['id']);
        }
        return $equipos;
    }

    /** Resumen {id,nombre,miembros} por reto (para la respuesta formateada) */
    public function obtenerEquiposResumenPorReto(string $retoId): array
    {
        $stmt = $this->db->prepare(
            "SELECT e.id, e.nombre, COUNT(ep.participante_id) AS miembros
             FROM equipos e
             JOIN equipo_reto er ON e.id = er.equipo_id
             LEFT JOIN equipo_participante ep ON e.id = ep.equipo_id
             WHERE er.reto_id = :reto
             GROUP BY e.id, e.nombre
             ORDER BY miembros DESC"
        );
        $stmt->execute([':reto' => $retoId]);
        return $stmt->fetchAll();
    }

    /** Retos populares dentro de un hackathon */
    public function retosPopularesPorHackathon(string $hackathonId, int $limit = 5): array
    {
        $sql = "SELECT r.id, r.titulo, r.tipo, COUNT(*) AS equipos
                FROM equipo_reto er
                JOIN equipos e ON e.id = er.equipo_id
                JOIN retos r ON r.id = er.reto_id
                WHERE e.hackathon_id = :hack
                GROUP BY r.id, r.titulo, r.tipo
                ORDER BY equipos DESC
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':hack', $hackathonId, PDO::PARAM_STR);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
