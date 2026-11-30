<?php
// Manual https://www.php.net/manual/es/language.variables.external.php
// Manual https://www.php.net/manual/es/function.filter-var.php
// Manual https://www.php.net/manual/es/function.htmlspecialchars.php

// Sigue el mismo campo en el código: name="cantidad" -> $_POST['cantidad'].
// Con name="temas[]" se recibe un array en $_POST['temas'].

// Los datos de la URL y del formulario pueden llegar como arrays.
function leerTexto(array $entrada, string $campo): string
{
    $valor = $entrada[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

// Escapa al mostrar texto en HTML o dentro de un atributo entre comillas.
function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$busqueda = leerTexto($_GET, 'q'); // Los datos GET aparecen en la URL.
$nombre = leerTexto($_POST, 'nombre');
$correo = leerTexto($_POST, 'correo');
$cantidadTexto = leerTexto($_POST, 'cantidad');
$opciones = ['PHP', 'HTML']; // Valores admitidos en las casillas.
$temas = [];
$errores = [];
$enviado = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if ($enviado) {
    // POST envía los datos en el cuerpo de la petición. Valida también en PHP.
    if ($nombre === '') { // Acepta '0' como texto.
        $errores[] = 'Introduce un nombre.';
    }
    if (filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = 'Introduce un correo válido.';
    }
    $cantidad = filter_var($cantidadTexto, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 10],
    ]);
    if ($cantidad === false) { // El entero 0 también es válido.
        $errores[] = 'La cantidad debe ser un entero de 0 a 10.';
    }

    $seleccion = $_POST['temas'] ?? [];
    if (is_array($seleccion)) {
        foreach ($opciones as $opcion) {
            if (in_array($opcion, $seleccion, true)) {
                $temas[] = $opcion;
            }
        }
    }
    if ($temas === []) {
        $errores[] = 'Elige al menos un tema de la lista.';
    }
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Formularios GET y POST</title>
<h1>Formularios GET y POST</h1>

<form method="get" action="07_formularios_get_post.php">
    <label>Buscar <input name="q" value="<?= h($busqueda) ?>"></label>
    <button>Buscar</button>
</form>
<?php if ($busqueda !== ''): ?>
    <p>Has buscado «<?= h($busqueda) ?>».</p>
<?php endif; ?>

<h2>Validación de un formulario POST</h2>
<?php if ($errores !== []): ?>
    <ul>
        <?php foreach ($errores as $error): ?>
            <li><?= h($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($enviado): ?>
    <p>Datos válidos para <?= h($nombre) ?> (<?= h($correo) ?>).</p>
    <p>Cantidad <?= $cantidad ?>. Temas <?= h(implode(', ', $temas)) ?>.</p>
<?php endif; ?>

<form method="post" action="07_formularios_get_post.php">
    <p><label>Nombre <input name="nombre" value="<?= h($nombre) ?>" required></label></p>
    <p><label>Correo <input name="correo" type="email" value="<?= h($correo) ?>" required></label></p>
    <p><label>Cantidad <input name="cantidad" type="number" min="0" max="10" value="<?= h($cantidadTexto) ?>" required></label></p>
    <fieldset>
        <legend>Temas</legend>
        <?php foreach ($opciones as $opcion): ?>
            <label>
                <input type="checkbox" name="temas[]" value="<?= h($opcion) ?>"
                    <?= in_array($opcion, $temas, true) ? 'checked' : '' ?>>
                <?= h($opcion) ?>
            </label>
        <?php endforeach; ?>
    </fieldset>
    <p><button type="submit">Enviar</button></p>
</form>
</html>
