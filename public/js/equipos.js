function crearEquipo() {
    const data = {
        nombre: document.getElementById("equipoNombre").value,
        hackathonId: document.getElementById("equipoHackathonId").value,
        participanteIds: document.getElementById("equipoParticipantes").value.split(",")
    };
    postData("api/equipos.php", data).then(console.log);
}

function asignarReto() {
    const data = {
        equipoId: document.getElementById("asignarEquipoId").value,
        retoId: document.getElementById("asignarRetoId").value
    };
    putData("api/equipos.php", data).then(console.log);
}
