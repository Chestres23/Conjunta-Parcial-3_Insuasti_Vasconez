function generarMatcheo() {
    const data = {
        hackathonId: document.getElementById("matchHackathonId").value
    };
    postData("api/matcheos.php", data).then(console.log);
}
