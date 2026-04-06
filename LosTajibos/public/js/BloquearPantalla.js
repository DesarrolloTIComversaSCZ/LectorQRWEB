// helpers.js

// Definición de las funciones
function BloquearPantalla(mensaje = "Cargando...") {
    document.getElementById("mensaje").innerText = mensaje;
    document.getElementById("bloqueoPantalla").style.display = "flex";
}

function DesbloquearPantalla() {
    document.getElementById("bloqueoPantalla").style.display = "none";
}

// Asignar las funciones a `window` para que sean globales
window.BloquearPantalla = BloquearPantalla;
window.DesbloquearPantalla = DesbloquearPantalla;
