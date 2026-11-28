
document.getElementById("formulario")
    .addEventListener("submit", function(evento) {

        const nombre = document.getElementById("nombre")
            .value.trim();

        const comentario = document.getElementById("comentario")
            .value.trim();

        if (nombre.length < 2 || comentario.length < 3) {
            evento.preventDefault();

            alert("Escribe un nombre y un comentario válidos.");
        }
    });
