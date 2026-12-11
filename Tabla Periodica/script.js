/* =====================================================================
   FUNCIONES DE LA TABLA PERIÓDICA - script.js
   Aquí está la FUNCIÓN DEL CLICK: al dar click en un elemento se abre
   una ventana con su descripción (número atómico, masa atómica,
   símbolo químico y nombre).
   ===================================================================== */

// ---------------------------------------------------------------------
// 1. OBTENER LOS ELEMENTOS DEL HTML que vamos a usar
// ---------------------------------------------------------------------
const casillas   = document.querySelectorAll(".elemento");   // todas las casillas de la tabla
const fondoModal = document.getElementById("fondo-modal");   // ventana de descripción
const botonCerrar = document.getElementById("cerrar");       // botón X

// ---------------------------------------------------------------------
// 2. FUNCIÓN QUE MUESTRA LA DESCRIPCIÓN DEL ELEMENTO
//    Recibe la casilla a la que se le dio click y lee sus datos
//    guardados en los atributos data-* (que creó PHP).
// ---------------------------------------------------------------------
function mostrarDescripcion(casilla) {
    // Leemos los datos del elemento
    const numero    = casilla.dataset.numero;
    const simbolo   = casilla.dataset.simbolo;
    const nombre    = casilla.dataset.nombre;
    const masa      = casilla.dataset.masa;
    const categoria = casilla.dataset.categoria;

    // Escribimos los datos dentro de la ventana
    document.getElementById("modal-numero-chico").textContent  = numero;
    document.getElementById("modal-simbolo").textContent       = simbolo;
    document.getElementById("modal-nombre").textContent        = nombre;
    document.getElementById("modal-numero").textContent        = numero;
    document.getElementById("modal-masa").textContent          = masa + " u";
    document.getElementById("modal-simbolo-texto").textContent = simbolo;
    document.getElementById("modal-nombre-texto").textContent  = nombre;
    document.getElementById("modal-categoria").textContent     = categoria;

    // La casilla grande toma el MISMO COLOR que el elemento en la tabla.
    // (El color se cambia en estilos.css, en la sección "COLORES DE CADA CATEGORÍA")
    const colorElemento = getComputedStyle(casilla).backgroundColor;
    document.getElementById("modal-casilla").style.backgroundColor = colorElemento;

    // Mostramos la ventana agregando la clase "activo"
    fondoModal.classList.add("activo");
}

// ---------------------------------------------------------------------
// 3. FUNCIÓN QUE CIERRA LA VENTANA
// ---------------------------------------------------------------------
function cerrarDescripcion() {
    fondoModal.classList.remove("activo");
}

// ---------------------------------------------------------------------
// 4. EVENTO CLICK: a cada casilla le agregamos la función del click
// ---------------------------------------------------------------------
casillas.forEach(function (casilla) {
    casilla.addEventListener("click", function () {
        mostrarDescripcion(casilla);
    });
});

// ---------------------------------------------------------------------
// 5. FORMAS DE CERRAR LA VENTANA
// ---------------------------------------------------------------------

// a) Click en el botón X
botonCerrar.addEventListener("click", cerrarDescripcion);

// b) Click en el fondo oscuro (fuera de la caja blanca)
fondoModal.addEventListener("click", function (evento) {
    if (evento.target === fondoModal) {
        cerrarDescripcion();
    }
});

// c) Presionar la tecla Escape
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") {
        cerrarDescripcion();
    }
});
