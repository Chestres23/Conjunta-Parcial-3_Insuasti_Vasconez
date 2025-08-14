<?php
declare(strict_types=1);

namespace EduHack\Controllers;

use EduHack\repositories\ParticipanteRepository;
use EduHack\repositories\RetoRepository;
use EduHack\repositories\EquipoRepository;
use EduHack\entities\Equipo;

class MatchController
{
    private ParticipanteRepository $partRepo;
    private RetoRepository $retoRepo;
    private EquipoRepository $equipoRepo;

    public function __construct()
    {
        $this->partRepo = new ParticipanteRepository();
        $this->retoRepo = new RetoRepository();
        $this->equipoRepo = new EquipoRepository();
    }

    public function generarMatch(array $data): array
    {
        if (!isset($data['hackathonId'])) {
            return ['error' => 'Hackathon no especificado'];
        }

        $participantes = $this->partRepo->findAll();
        $retos = $this->retoRepo->findAll();

        // 💡 Lógica simple: agrupa en equipos de 3 (2 estudiantes + 1 mentor)
        $equipos = [];
        $bufferEstudiantes = [];
        $bufferMentores = [];

        foreach ($participantes as $p) {
            if (method_exists($p, 'getGrado')) {
                $bufferEstudiantes[] = $p;
            } else {
                $bufferMentores[] = $p;
            }
        }

        $countEquipos = min(floor(count($bufferEstudiantes) / 2), count($bufferMentores));

        for ($i = 0; $i < $countEquipos; $i++) {
            $id = uniqid('equipo_');
            $integrantes = [
                $bufferEstudiantes[$i * 2]->getId(),
                $bufferEstudiantes[$i * 2 + 1]->getId(),
                $bufferMentores[$i]->getId()
            ];

            $retoAsignado = $retos[array_rand($retos)]->getId();

            $equipo = new Equipo($id, "AutoTeam " . ($i + 1), $data['hackathonId'], $integrantes, [$retoAsignado]);
            $this->equipoRepo->create($equipo);
            $equipos[] = $equipo;
        }

        return ['success' => true, 'equiposGenerados' => $equipos];
    }
}
