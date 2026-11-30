<?php
// Manual https://www.php.net/manual/es/language.functions.php
// Manual https://www.php.net/manual/es/function.include.php

declare(strict_types=1);

// __DIR__ es la carpeta de este archivo.
// require detiene el script si falta el archivo. include avisa y permite continuar.
// require_once e include_once se usan para cargar un archivo una sola vez.
$config = require __DIR__ . '/apoyo/configuracion.php';

// Los parámetros se pasan por valor de forma predeterminada.
function aprobado(float $nota, float $minimo = 5): bool
{
    return $nota >= $minimo;
}

function sumarPunto(float &$nota): void
{
    $nota += 1; // & permite modificar la variable de quien llama.
}

function siguienteNumero(): int
{
    static $contador = 0; // Conserva el valor entre llamadas.
    return ++$contador;
}

function media(float ...$notas): ?float
{
    return $notas === [] ? null : array_sum($notas) / count($notas);
}

$nota = 4.5;
var_dump(aprobado($nota, $config['nota_minima'])); // false
sumarPunto($nota);
var_dump($nota, aprobado($nota));                // 5.5, true
var_dump(siguienteNumero(), siguienteNumero());  // 1, 2
var_dump(media(6, 8), media());                   // 7, null

// Una variable de fuera de la función no entra sola en su ámbito.
// Pásala como parámetro, como $config['nota_minima'] en la primera llamada.
