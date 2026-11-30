<?php
// Manual https://www.php.net/manual/es/language.types.array.php
// Manual https://www.php.net/manual/es/ref.array.php

// Array indexado, asociativo y multidimensional.
$temas = ['PHP', 'HTML'];
$temas[] = 'CSS';           // Añadir al final.
$temas[1] = 'Formularios';  // Actualizar por índice.
echo $temas[0], PHP_EOL;    // PHP

$notas = ['DWES' => 8, 'DWEC' => 7, 'BD' => 9];
$alumnado = [
    'Ari' => ['DWES' => 8, 'DWEC' => 7],
    'Noa' => ['DWES' => 9, 'DWEC' => 8],
];
echo $alumnado['Ari']['DWES'], PHP_EOL;
foreach ($alumnado as $nombre => $modulos) {
    foreach ($modulos as $modulo => $nota) {
        echo "$nombre · $modulo: $nota\n";
    }
}

// Búsqueda y ordenación.
echo count($notas), PHP_EOL;
var_dump(in_array(8, $notas, true));  // true. El tercer argumento exige mismo tipo.
$indice = array_search('PHP', $temas, true);
if ($indice !== false) {
    echo "Encontrado en el índice $indice\n"; // Puede ser 0.
}

asort($notas); // Orden por valor. Conserva claves. arsort() invierte el orden.
print_r($notas);
ksort($notas); // Orden por clave. krsort() invierte el orden.
print_r($notas);
sort($temas);  // Orden por valor. Renumera índices. rsort() invierte el orden.
print_r($temas);

unset($temas[0]);              // Quita el elemento y deja un hueco en los índices.
$temas = array_values($temas); // Renumera los índices desde 0.
print_r($temas);

$cuentas = [];
foreach (['a', 'b', 'a'] as $letra) {
    $cuentas[$letra] = ($cuentas[$letra] ?? 0) + 1;
}
print_r($cuentas); // a => 2, b => 1

// Puntero interno de un array. Para un recorrido normal basta foreach.
$valores = ['a' => false, 'b' => 7];
reset($valores);
while (($clave = key($valores)) !== null) {
    echo $clave, ': ', var_export(current($valores), true), PHP_EOL;
    next($valores);
}
// current() puede devolver false si ese es el valor actual.
// each() se eliminó en PHP 8. Usa foreach.
// Manual https://www.php.net/manual/es/function.each.php
