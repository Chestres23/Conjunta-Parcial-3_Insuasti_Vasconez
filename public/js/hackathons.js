function crearHackathon() {
    const data = {
        nombre: document.getElementById("hackathonNombre").value,
        fecha_inicio: document.getElementById("hackathonInicio").value,
        fecha_fin: document.getElementById("hackathonFin").value,
        lugar: document.getElementById("hackathonLugar").value
    };
    postData("api/hackathons.php", data).then(console.log);
}
