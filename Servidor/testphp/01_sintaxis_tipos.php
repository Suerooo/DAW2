<?php
// Manual https://www.php.net/manual/es/langref.php
// PHP se ejecuta en el servidor. echo envía texto, que puede incluir HTML.

// Variables, constantes y salida.
const MODULO = 'DWES';
define('CURSO', 2);

$nombre = 'Ari';
$edad = 20;               // int
$nota = 7.5;              // float
$matriculado = true;      // bool
$observacion = null;      // null
$temas = ['PHP', 'HTML']; // array

echo "Hola, $nombre.\n";               // Comillas dobles: interpolación.
echo 'Hola, $nombre.' . PHP_EOL;       // Comillas simples: texto literal.
print 'Salida con print' . PHP_EOL;    // Un argumento. Devuelve 1.
printf("%s · %d.º · Nota %.1f\n", MODULO, CURSO, $nota);
$etiqueta = sprintf('%s (%.2f)', $nombre, $nota); // Devuelve la cadena formateada.
echo $etiqueta, PHP_EOL;
var_dump($matriculado, $observacion, $temas);

// Conversión y comparación de tipos.
$texto = '12';
$numero = (int) $texto;
var_dump(gettype($texto), is_string($texto), is_int($numero), is_numeric($texto));
var_dump($texto == 12, $texto === 12);  // true, false
var_dump($texto !== 12);                // true
settype($texto, 'integer');             // Modifica la variable.
var_dump($texto === 12);                // true

// Operadores.
echo 2 ** 3, PHP_EOL;                   // Potencia: 8
echo 7 % 2, PHP_EOL;                    // Resto: 1
echo intdiv(7, 2), PHP_EOL;              // Cociente entero: 3
$edad += 1;
$puedeMatricularse = $edad >= 18 && $matriculado;
var_dump($puedeMatricularse, !$matriculado);
echo $observacion ?? 'Sin observaciones', PHP_EOL;

// Superglobales: disponibles también dentro de una función.
// $_GET (consulta de la URL), $_POST (datos de formulario POST), $_FILES (archivos).
// $_COOKIE (cookies), $_SESSION (sesión iniciada), $_ENV (entorno), $GLOBALS (ámbito global).
// $_REQUEST puede combinar entradas según la configuración. Para un formulario, elige GET o POST.
echo $_SERVER['REQUEST_METHOD'] ?? 'CLI', PHP_EOL;
