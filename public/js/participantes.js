function registrarEstudiante() {
    const data = {
        tipo: "estudiante",
        nombre: document.getElementById("estudianteNombre").value,
        email: document.getElementById("estudianteEmail").value,
        nivelHabilidad: document.getElementById("estudianteNivel").value,
        grado: document.getElementById("estudianteGrado").value,
        institucion: document.getElementById("estudianteInstitucion").value,
        tiempoDisponibleSemanal: parseInt(document.getElementById("estudianteTiempo").value),
        habilidades: document.getElementById("estudianteHabilidades").value.split(",")
    };

    postData("api/participantes.php", data).then(console.log);
}

function registrarMentor() {
    const data = {
        tipo: "mentorTecnico",
        nombre: document.getElementById("mentorNombre").value,
        email: document.getElementById("mentorEmail").value,
        nivelHabilidad: document.getElementById("mentorNivel").value,
        especialidad: document.getElementById("mentorEspecialidad").value,
        experiencia: parseInt(document.getElementById("mentorExperiencia").value),
        disponibilidadHoraria: document.getElementById("mentorDisponibilidad").value
    };

    postData("api/participantes.php", data).then(console.log);
}
