<?php
/* =====================================================================
   TABLA PERIÓDICA INTERACTIVA - index.php
   ---------------------------------------------------------------------
   PHP se encarga de GUARDAR los datos de los 118 elementos y de
   GENERAR (con un ciclo foreach) cada casilla de la tabla en HTML.
   El diseño está en estilos.css y la función del click en script.js
   ===================================================================== */

/* ---------------------------------------------------------------------
   ARREGLO DE ELEMENTOS
   Cada elemento tiene el siguiente orden:
   [ número atómico, símbolo, nombre, masa atómica, categoría, fila, columna ]

   - "categoría" se usa como clase CSS para darle color a la casilla
     (los colores se cambian en estilos.css).
   - "fila" y "columna" indican en qué lugar de la cuadrícula va el elemento.
     Las filas 9 y 10 son los lantánidos y actínidos (abajo de la tabla).
   --------------------------------------------------------------------- */
$elementos = [
    [  1, "H", "Hidrógeno", "1.008", "nometal", 1, 1],
    [  2, "He", "Helio", "4.0026", "gasnoble", 1, 18],
    [  3, "Li", "Litio", "6.94", "alcalino", 2, 1],
    [  4, "Be", "Berilio", "9.0122", "alcalinoterreo", 2, 2],
    [  5, "B", "Boro", "10.81", "metaloide", 2, 7],
    [  6, "C", "Carbono", "12.011", "nometal", 2, 8],
    [  7, "N", "Nitrógeno", "14.007", "nometal", 2, 9],
    [  8, "O", "Oxígeno", "15.999", "nometal", 2, 10],
    [  9, "F", "Flúor", "18.998", "halogeno", 2, 11],
    [ 10, "Ne", "Neón", "20.180", "gasnoble", 2, 12],
    [ 11, "Na", "Sodio", "22.990", "alcalino", 3, 1],
    [ 12, "Mg", "Magnesio", "24.305", "alcalinoterreo", 3, 2],
    [ 13, "Al", "Aluminio", "26.982", "postransicion", 3, 7],
    [ 14, "Si", "Silicio", "28.085", "metaloide", 3, 8],
    [ 15, "P", "Fósforo", "30.974", "nometal", 3, 9],
    [ 16, "S", "Azufre", "32.06", "nometal", 3, 10],
    [ 17, "Cl", "Cloro", "35.45", "halogeno", 3, 11],
    [ 18, "Ar", "Argón", "39.948", "gasnoble", 3, 12],
    [ 19, "K", "Potasio", "39.098", "alcalino", 4, 1],
    [ 20, "Ca", "Calcio", "40.078", "alcalinoterreo", 4, 2],
    [ 21, "Sc", "Escandio", "44.956", "transicion", 4, 3],
    [ 22, "Ti", "Titanio", "47.867", "transicion", 4, 4],
    [ 23, "V", "Vanadio", "50.942", "transicion", 4, 5],
    [ 24, "Cr", "Cromo", "51.996", "transicion", 4, 6],
    [ 25, "Mn", "Manganeso", "54.938", "transicion", 4, 7],
    [ 26, "Fe", "Hierro", "55.845", "transicion", 4, 8],
    [ 27, "Co", "Cobalto", "58.933", "transicion", 4, 9],
    [ 28, "Ni", "Níquel", "58.693", "transicion", 4, 10],
    [ 29, "Cu", "Cobre", "63.546", "transicion", 4, 11],
    [ 30, "Zn", "Zinc", "65.38", "transicion", 4, 12],
    [ 31, "Ga", "Galio", "69.723", "postransicion", 4, 13],
    [ 32, "Ge", "Germanio", "72.630", "metaloide", 4, 14],
    [ 33, "As", "Arsénico", "74.922", "metaloide", 4, 15],
    [ 34, "Se", "Selenio", "78.971", "nometal", 4, 16],
    [ 35, "Br", "Bromo", "79.904", "halogeno", 4, 17],
    [ 36, "Kr", "Kriptón", "83.798", "gasnoble", 4, 18],
    [ 37, "Rb", "Rubidio", "85.468", "alcalino", 5, 1],
    [ 38, "Sr", "Estroncio", "87.62", "alcalinoterreo", 5, 2],
    [ 39, "Y", "Itrio", "88.906", "transicion", 5, 3],
    [ 40, "Zr", "Circonio", "91.224", "transicion", 5, 4],
    [ 41, "Nb", "Niobio", "92.906", "transicion", 5, 5],
    [ 42, "Mo", "Molibdeno", "95.95", "transicion", 5, 6],
    [ 43, "Tc", "Tecnecio", "98", "transicion", 5, 7],
    [ 44, "Ru", "Rutenio", "101.07", "transicion", 5, 8],
    [ 45, "Rh", "Rodio", "102.91", "transicion", 5, 9],
    [ 46, "Pd", "Paladio", "106.42", "transicion", 5, 10],
    [ 47, "Ag", "Plata", "107.87", "transicion", 5, 11],
    [ 48, "Cd", "Cadmio", "112.41", "transicion", 5, 12],
    [ 49, "In", "Indio", "114.82", "postransicion", 5, 13],
    [ 50, "Sn", "Estaño", "118.71", "postransicion", 5, 14],
    [ 51, "Sb", "Antimonio", "121.76", "metaloide", 5, 15],
    [ 52, "Te", "Telurio", "127.60", "metaloide", 5, 16],
    [ 53, "I", "Yodo", "126.90", "halogeno", 5, 17],
    [ 54, "Xe", "Xenón", "131.29", "gasnoble", 5, 18],
    [ 55, "Cs", "Cesio", "132.91", "alcalino", 6, 1],
    [ 56, "Ba", "Bario", "137.33", "alcalinoterreo", 6, 2],
    [ 57, "La", "Lantano", "138.91", "lantanido", 9, 3],
    [ 58, "Ce", "Cerio", "140.12", "lantanido", 9, 4],
    [ 59, "Pr", "Praseodimio", "140.91", "lantanido", 9, 5],
    [ 60, "Nd", "Neodimio", "144.24", "lantanido", 9, 6],
    [ 61, "Pm", "Prometio", "145", "lantanido", 9, 7],
    [ 62, "Sm", "Samario", "150.36", "lantanido", 9, 8],
    [ 63, "Eu", "Europio", "151.96", "lantanido", 9, 9],
    [ 64, "Gd", "Gadolinio", "157.25", "lantanido", 9, 10],
    [ 65, "Tb", "Terbio", "158.93", "lantanido", 9, 11],
    [ 66, "Dy", "Disprosio", "162.50", "lantanido", 9, 12],
    [ 67, "Ho", "Holmio", "164.93", "lantanido", 9, 13],
    [ 68, "Er", "Erbio", "167.26", "lantanido", 9, 14],
    [ 69, "Tm", "Tulio", "168.93", "lantanido", 9, 15],
    [ 70, "Yb", "Iterbio", "173.05", "lantanido", 9, 16],
    [ 71, "Lu", "Lutecio", "174.97", "lantanido", 9, 17],
    [ 72, "Hf", "Hafnio", "178.49", "transicion", 6, 4],
    [ 73, "Ta", "Tantalio", "180.95", "transicion", 6, 5],
    [ 74, "W", "Wolframio", "183.84", "transicion", 6, 6],
    [ 75, "Re", "Renio", "186.21", "transicion", 6, 7],
    [ 76, "Os", "Osmio", "190.23", "transicion", 6, 8],
    [ 77, "Ir", "Iridio", "192.22", "transicion", 6, 9],
    [ 78, "Pt", "Platino", "195.08", "transicion", 6, 10],
    [ 79, "Au", "Oro", "196.97", "transicion", 6, 11],
    [ 80, "Hg", "Mercurio", "200.59", "transicion", 6, 12],
    [ 81, "Tl", "Talio", "204.38", "postransicion", 6, 13],
    [ 82, "Pb", "Plomo", "207.2", "postransicion", 6, 14],
    [ 83, "Bi", "Bismuto", "208.98", "postransicion", 6, 15],
    [ 84, "Po", "Polonio", "209", "postransicion", 6, 16],
    [ 85, "At", "Astato", "210", "halogeno", 6, 17],
    [ 86, "Rn", "Radón", "222", "gasnoble", 6, 18],
    [ 87, "Fr", "Francio", "223", "alcalino", 7, 1],
    [ 88, "Ra", "Radio", "226", "alcalinoterreo", 7, 2],
    [ 89, "Ac", "Actinio", "227", "actinido", 10, 3],
    [ 90, "Th", "Torio", "232.04", "actinido", 10, 4],
    [ 91, "Pa", "Protactinio", "231.04", "actinido", 10, 5],
    [ 92, "U", "Uranio", "238.03", "actinido", 10, 6],
    [ 93, "Np", "Neptunio", "237", "actinido", 10, 7],
    [ 94, "Pu", "Plutonio", "244", "actinido", 10, 8],
    [ 95, "Am", "Americio", "243", "actinido", 10, 9],
    [ 96, "Cm", "Curio", "247", "actinido", 10, 10],
    [ 97, "Bk", "Berkelio", "247", "actinido", 10, 11],
    [ 98, "Cf", "Californio", "251", "actinido", 10, 12],
    [ 99, "Es", "Einstenio", "252", "actinido", 10, 13],
    [100, "Fm", "Fermio", "257", "actinido", 10, 14],
    [101, "Md", "Mendelevio", "258", "actinido", 10, 15],
    [102, "No", "Nobelio", "259", "actinido", 10, 16],
    [103, "Lr", "Lawrencio", "266", "actinido", 10, 17],
    [104, "Rf", "Rutherfordio", "267", "transicion", 7, 4],
    [105, "Db", "Dubnio", "268", "transicion", 7, 5],
    [106, "Sg", "Seaborgio", "269", "transicion", 7, 6],
    [107, "Bh", "Bohrio", "270", "transicion", 7, 7],
    [108, "Hs", "Hasio", "277", "transicion", 7, 8],
    [109, "Mt", "Meitnerio", "278", "desconocido", 7, 9],
    [110, "Ds", "Darmstatio", "281", "desconocido", 7, 10],
    [111, "Rg", "Roentgenio", "282", "desconocido", 7, 11],
    [112, "Cn", "Copernicio", "285", "transicion", 7, 12],
    [113, "Nh", "Nihonio", "286", "desconocido", 7, 13],
    [114, "Fl", "Flerovio", "289", "desconocido", 7, 14],
    [115, "Mc", "Moscovio", "290", "desconocido", 7, 15],
    [116, "Lv", "Livermorio", "293", "desconocido", 7, 16],
    [117, "Ts", "Teneso", "294", "desconocido", 7, 17],
    [118, "Og", "Oganesón", "294", "desconocido", 7, 18],
];

/* ---------------------------------------------------------------------
   NOMBRES DE LAS CATEGORÍAS
   Sirve para mostrar el nombre bonito de la categoría en la leyenda
   y en el cuadro de descripción.
   --------------------------------------------------------------------- */
$categorias = [
    "alcalino"       => "Metales alcalinos",
    "alcalinoterreo" => "Metales alcalinotérreos",
    "transicion"     => "Metales de transición",
    "postransicion"  => "Metales del bloque p",
    "metaloide"      => "Metaloides",
    "nometal"        => "No metales",
    "halogeno"       => "Halógenos",
    "gasnoble"       => "Gases nobles",
    "lantanido"      => "Lantánidos",
    "actinido"       => "Actínidos",
    "desconocido"    => "Propiedades desconocidas",
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título que aparece en la pestaña del navegador -->
    <title>Tabla Periódica Interactiva</title>
    <!-- Enlace al archivo de estilos (colores, tamaños, diseño) -->
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <!-- ===================== ENCABEZADO ===================== -->
    <header class="encabezado">
        <h1>Tabla Periódica de los Elementos</h1>
        <p>Da click en cualquier elemento para ver su descripción</p>
    </header>

    <!-- ===================== TABLA PERIÓDICA =====================
         Contenedor con CSS Grid de 18 columnas.
         PHP recorre el arreglo $elementos y crea una casilla por elemento. -->
    <main class="tabla">
        <?php foreach ($elementos as $e): ?>
            <?php
                // Separamos los datos del elemento en variables para que sea más fácil leerlos
                [$numero, $simbolo, $nombre, $masa, $categoria, $fila, $columna] = $e;
            ?>
            <!-- Cada casilla guarda sus datos en atributos data-* para que JavaScript los lea al dar click.
                 La clase de la categoría ($categoria) es la que le da el color. -->
            <div class="elemento <?= $categoria ?>"
                 style="grid-row: <?= $fila ?>; grid-column: <?= $columna ?>;"
                 data-numero="<?= $numero ?>"
                 data-simbolo="<?= $simbolo ?>"
                 data-nombre="<?= htmlspecialchars($nombre) ?>"
                 data-masa="<?= $masa ?>"
                 data-categoria="<?= $categorias[$categoria] ?>">
                <span class="numero"><?= $numero ?></span>
                <span class="simbolo"><?= $simbolo ?></span>
                <span class="nombre"><?= htmlspecialchars($nombre) ?></span>
            </div>
        <?php endforeach; ?>

        <!-- Casillas que indican dónde van los lantánidos (57-71) y actínidos (89-103) -->
        <div class="marcador lantanido" style="grid-row: 6; grid-column: 3;">57-71</div>
        <div class="marcador actinido"  style="grid-row: 7; grid-column: 3;">89-103</div>

        <!-- Fila vacía para separar la tabla principal de los lantánidos/actínidos -->
        <div class="separador" style="grid-row: 8; grid-column: 1 / 19;"></div>
    </main>

    <!-- ===================== LEYENDA DE COLORES =====================
         Muestra qué color corresponde a cada tipo de elemento. -->
    <section class="leyenda">
        <?php foreach ($categorias as $clase => $texto): ?>
            <div class="leyenda-item">
                <span class="cuadro <?= $clase ?>"></span> <?= $texto ?>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- ===================== VENTANA DE DESCRIPCIÓN (MODAL) =====================
         Está oculta al inicio. Cuando das click en un elemento, script.js
         llena los datos y la muestra. -->
    <div id="fondo-modal" class="fondo-modal">
        <div class="modal">
            <!-- Botón para cerrar la ventana -->
            <button id="cerrar" class="cerrar" title="Cerrar">&times;</button>

            <!-- Casilla grande con el símbolo del elemento seleccionado -->
            <div id="modal-casilla" class="modal-casilla">
                <span id="modal-numero-chico"></span>
                <span id="modal-simbolo" class="modal-simbolo"></span>
            </div>

            <!-- Descripción del elemento -->
            <h2 id="modal-nombre"></h2>
            <table class="datos">
                <tr><th>Número atómico</th><td id="modal-numero"></td></tr>
                <tr><th>Masa atómica</th><td id="modal-masa"></td></tr>
                <tr><th>Símbolo químico</th><td id="modal-simbolo-texto"></td></tr>
                <tr><th>Nombre</th><td id="modal-nombre-texto"></td></tr>
                <tr><th>Categoría</th><td id="modal-categoria"></td></tr>
            </table>
        </div>
    </div>

    <!-- Pie de página -->
    <footer class="pie">
        Trabajo escolar &middot; Tabla periódica hecha con HTML, PHP, CSS y JavaScript
    </footer>

    <!-- Enlace al archivo de JavaScript (la función del click). Va al final para que la tabla ya exista. -->
    <script src="script.js"></script>
</body>
</html>
