<?php
// Manual https://www.php.net/manual/es/language.control-structures.php

// Elegir qué código se ejecuta.
$nota = 7.5;
if ($nota >= 9) {
    echo "Sobresaliente\n";
} elseif ($nota >= 5) {
    echo "Aprobado\n";
} else {
    echo "Suspenso\n";
}
echo $nota >= 5 ? "Superado\n" : "Pendiente\n";

$opcion = 'listar';
switch ($opcion) {
    case 'listar':
        echo "Listar\n";
        break; // Sin break, la ejecución puede continuar en el caso siguiente.
    case 'crear':
        echo "Crear\n";
        break;
    default:
        echo "Opción desconocida\n";
}

// for: cuando conoces el número de repeticiones.
for ($i = 1; $i <= 5; $i++) {
    if ($i === 2) {
        continue; // Salta esta vuelta.
    }
    if ($i === 5) {
        break; // Termina el bucle.
    }
    echo "$i "; // 1 3 4
}
echo PHP_EOL;

$contador = 2;
while ($contador > 0) {
    echo $contador--, PHP_EOL;
}
do {
    echo "do...while se ejecuta al menos una vez.\n";
} while ($contador > 0);

foreach (['DWES' => 8, 'DWEC' => 7] as $modulo => $calificacion) {
    echo "$modulo: $calificacion\n";
}
