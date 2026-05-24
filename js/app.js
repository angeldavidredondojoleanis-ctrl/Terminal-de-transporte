document.getElementById("formDisponibilidad").addEventListener("submit", function(e){
    e.preventDefault();
    const personas = document.getElementById("personas").value;
    let mensaje = personas <= 10 ? "Disponibilidad inmediata en buseta." : "Se requiere bus o Aerovan.";
    document.getElementById("resultadoDisponibilidad").innerText = mensaje;
});

document.getElementById("formCotizacion").addEventListener("submit", function(e){
    e.preventDefault();
    const destino = document.getElementById("destino").value;
    const pasajeros = document.getElementById("pasajeros").value;
    let costoBase = destino === "Barranquilla" ? 30000 : 120000;
    let total = costoBase * pasajeros;
    document.getElementById("resultadoCotizacion").innerText = `Costo total: $${total}`;
});

document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form");
    form.addEventListener("submit", function(e) {
        const nombre = form.nombre.value.trim();
        if (nombre.length < 3) {
            alert("El nombre debe tener al menos 3 caracteres.");
            e.preventDefault();
        }
    });
});