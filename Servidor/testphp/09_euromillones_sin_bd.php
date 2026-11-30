<?php
// Abre apoyo/euromillones.php para ver cómo se eligen las bolas y se cuentan
// los aciertos. Al final de esta ficha hay un ejemplo con resultados fijos.

require_once __DIR__ . '/apoyo/euromillones.php';

header('Content-Type: text/plain; charset=UTF-8');

$sorteo = generarSorteo();
echo "Sorteo de práctica\n";
echo 'Números: ', implode(', ', $sorteo['numeros']), PHP_EOL;
echo 'Estrellas: ', implode(', ', $sorteo['estrellas']), PHP_EOL;
echo 'Reintegro: ', $sorteo['reintegro'], PHP_EOL;

// Con datos fijos se puede verificar a mano el resultado de array_intersect.
$sorteoDeEjemplo = ['numeros' => [3, 14, 22, 41, 48], 'estrellas' => [2, 9], 'reintegro' => 7];
$apuesta = ['numeros' => [3, 14, 22, 35, 45], 'estrellas' => [2, 8], 'reintegro' => 7];
$aciertos = comprobarAciertos($apuesta, $sorteoDeEjemplo);

echo "\nComprobación con datos fijos\n";
echo 'Números acertados: ', $aciertos['numeros'], PHP_EOL;     // 3
echo 'Estrellas acertadas: ', $aciertos['estrellas'], PHP_EOL; // 1
echo 'Reintegro: ', $aciertos['reintegro'] ? 'Sí' : 'No', PHP_EOL;
