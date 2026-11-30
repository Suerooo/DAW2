<?php
// Manual https://www.php.net/manual/es/ref.strings.php
// Manual https://www.php.net/manual/es/function.preg-match.php
// Manual https://www.php.net/manual/es/datetime.format.php
// Manual https://www.php.net/manual/es/datetimeimmutable.createfromformat.php

// Cadenas. Buscar, recortar, separar y unir.
$texto = trim('  PHP y HTML  ');
echo $texto, PHP_EOL;
echo strlen($texto), PHP_EOL;      // Bytes. Para caracteres UTF-8 usa mb_strlen con mbstring.
echo substr($texto, 0, 3), PHP_EOL;
echo str_replace('HTML', 'CSS', $texto), PHP_EOL;

$posicion = strpos($texto, 'PHP');
if ($posicion !== false) {
    echo "PHP empieza en $posicion\n"; // 0: es un resultado válido.
}

$temas = explode(',', 'PHP,HTML,CSS');
echo implode(' / ', $temas), PHP_EOL;

// preg_match devuelve 1 si coincide, 0 si no coincide y false si falla.
$codigo = 'DWES-02';
var_dump(preg_match('/\A[A-Z]{4}-[0-9]{2}\z/', $codigo) === 1);

// Fechas. Formato de presentación, validación y formato de MySQL.
$zona = new DateTimeZone('Atlantic/Canary');
$fecha = new DateTimeImmutable('2026-03-12 09:05', $zona);
echo $fecha->format('d/m/Y H:i'), PHP_EOL; // 12/03/2026 09:05, i son minutos.
echo $fecha->modify('+1 day')->format('Y-m-d'), PHP_EOL; // 2026-03-13
var_dump(checkdate(2, 29, 2024), checkdate(2, 29, 2026)); // true, false. Orden mes, día, año.

date_default_timezone_set('Atlantic/Canary');
$marca = $fecha->getTimestamp();
echo date('d/m/Y', $marca), PHP_EOL; // Si omites la marca, usa la fecha y hora actuales.
$partes = getdate($marca);
echo $partes['mday'], '/', $partes['mon'], '/', $partes['year'], PHP_EOL;

$entrada = '12/03/2026';
$leida = DateTimeImmutable::createFromFormat('!d/m/Y', $entrada, $zona);
// PHP puede normalizar fechas desbordadas. La comparación comprueba el día introducido.
if ($leida !== false && $leida->format('d/m/Y') === $entrada) {
    echo $leida->format('Y-m-d'), PHP_EOL; // 2026-03-12, formato de MySQL.
}
// strftime() está obsoleta desde PHP 8.1. Para nombres de días y meses en español
// usa IntlDateFormatter con la extensión intl.
// Manual https://www.php.net/manual/es/function.strftime.php
