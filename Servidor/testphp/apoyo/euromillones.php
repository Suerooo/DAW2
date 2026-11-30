<?php
// Lógica del ejercicio de recuperación PHP + MySQL del 22/05/2026.
// PHP https://www.php.net/manual/es/function.shuffle.php
// PHP https://www.php.net/manual/es/function.array-intersect.php
// PHP https://www.php.net/manual/es/function.checkdate.php

declare(strict_types=1);

function sortearGrupo(int $cantidad, int $maximo): array
{
    $bolas = range(1, $maximo);
    shuffle($bolas);
    $seleccion = array_slice($bolas, 0, $cantidad); // Se extraen sin repetir.
    sort($seleccion, SORT_NUMERIC);
    return $seleccion;
}

function generarSorteo(): array
{
    return [
        'numeros' => sortearGrupo(5, 50),
        'estrellas' => sortearGrupo(2, 12),
        'reintegro' => random_int(0, 9),
    ];
}

function comprobarAciertos(array $apuesta, array $sorteo): array
{
    // La apuesta ya está validada: sin valores repetidos y con enteros.
    return [
        'numeros' => count(array_intersect($apuesta['numeros'], $sorteo['numeros'])),
        'estrellas' => count(array_intersect($apuesta['estrellas'], $sorteo['estrellas'])),
        'reintegro' => $apuesta['reintegro'] === $sorteo['reintegro'],
    ];
}

function validarFecha(mixed $valor): ?string
{
    // Formato que envía input type="date" y que espera una columna DATE de MySQL.
    if (!is_string($valor) || preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $valor) !== 1) {
        return null;
    }
    [$anio, $mes, $dia] = array_map('intval', explode('-', $valor));
    return checkdate($mes, $dia, $anio) ? $valor : null;
}

function enteroEnRango(mixed $valor, int $minimo, int $maximo): ?int
{
    if (!is_string($valor) && !is_int($valor)) {
        return null;
    }
    $numero = filter_var($valor, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $minimo, 'max_range' => $maximo],
    ]);
    return $numero === false ? null : $numero; // Conserva el 0 del reintegro.
}

function validarGrupo(mixed $entrada, int $cantidad, int $maximo): ?array
{
    if (!is_array($entrada) || count($entrada) !== $cantidad) {
        return null;
    }
    $grupo = [];
    foreach ($entrada as $valor) {
        $numero = enteroEnRango($valor, 1, $maximo);
        if ($numero === null || in_array($numero, $grupo, true)) {
            return null;
        }
        $grupo[] = $numero;
    }
    return $grupo; // El orden de la apuesta no afecta al número de aciertos.
}

function hoyEnCanarias(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Atlantic/Canary')))->format('Y-m-d');
}

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
