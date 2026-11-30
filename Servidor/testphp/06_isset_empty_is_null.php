<?php
// Lectura https://code.tutsplus.com/es/php-isset-vs-empty-vs-is_null--cms-37162t
// Manual https://www.php.net/manual/es/function.isset.php
// Manual https://www.php.net/manual/es/function.empty.php
// Manual https://www.php.net/manual/es/function.is-null.php
// Manual https://www.php.net/manual/es/function.array-key-exists.php

// isset($x): existe y su valor es distinto de null.
// empty($x): falta o se convierte a false. Incluye 0, '0', '', false, null y [].
// is_null($x): su valor es null. En una variable sin definir, leer $x genera un aviso.
// array_key_exists('x', $a): la clave existe, aunque su valor sea null.
//
// Valor        isset  empty  is_null  array_key_exists
// sin clave      no     sí     —             no
// null           no     sí     sí            sí
// false          sí     sí     no            sí
// 0 o '0'        sí     sí     no            sí
// '' o []        sí     sí     no            sí
// ' '            sí     no     no            sí

$datos = ['nota' => null, 'cantidad' => '0', 'activo' => false];

// Distinguir una clave que falta de otra que contiene null.
var_dump(isset($datos['nota']));                 // false
var_dump(isset($datos['ausente']));              // false
var_dump(array_key_exists('nota', $datos));      // true
var_dump(array_key_exists('ausente', $datos));   // false
var_dump(is_null($datos['nota']));               // true
var_dump($datos['nota'] === null);               // true
// is_null($datos['ausente']) leería una clave sin definir y generaría un aviso.

// Comprobar valores presentes y elegir un valor por defecto.
var_dump(isset($datos['cantidad'], $datos['activo'])); // true
var_dump($datos['nota'] ?? 'Sin nota');                 // 'Sin nota'
var_dump($datos['ausente'] ?? 'Sin dato');              // 'Sin dato'
var_dump($datos['cantidad'] ?? 'Sin dato');             // '0'
var_dump($datos['activo'] ?? true);                     // false

// Validar un campo de texto en el que '0' es válido.
$entrada = $datos['cantidad'];
var_dump(empty($entrada));         // true
var_dump(trim($entrada) === '');   // false
var_dump(trim('   ') === '');      // true
