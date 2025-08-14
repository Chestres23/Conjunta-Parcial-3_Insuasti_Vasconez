function crearRetoReal() {
    const data = {
        tipo: "retoReal",
        titulo: document.getElementById("retoRealTitulo").value,
        descripcion: document.getElementById("retoRealDescripcion").value,
        complejidad: document.getElementById("retoRealComplejidad").value,
        areasConocimiento: document.getElementById("retoRealAreas").value.split(","),
        entidadColaboradora: document.getElementById("retoRealEntidad").value
    };
    postData("api/retos.php", data).then(console.log);
}

function crearRetoExperimental() {
    const data = {
        tipo: "retoExperimental",
        titulo: document.getElementById("retoExpTitulo").value,
        descripcion: document.getElementById("retoExpDescripcion").value,
        complejidad: document.getElementById("retoExpComplejidad").value,
        areasConocimiento: document.getElementById("retoExpAreas").value.split(","),
        enfoquePedagogico: document.getElementById("retoExpEnfoque").value
    };
    postData("api/retos.php", data).then(console.log);
}
