<?php
// Parte 2. Validar los grupos -> SELECT por fecha -> contar los aciertos.
// array_intersect y la comparación del reintegro están en apoyo/euromillones.php.

declare(strict_types=1);

require_once __DIR__ . '/apoyo/euromillones.php';
require_once __DIR__ . '/apoyo/sorteos_bd.php';

function valorCasilla(mixed $grupo, int $indice): string
{
    $valor = is_array($grupo) ? ($grupo[$indice] ?? '') : '';
    return is_string($valor) ? $valor : '';
}

$enviado = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$fecha = $enviado ? validarFecha($_POST['fecha'] ?? null) : hoyEnCanarias();
$entradaNumeros = $_POST['numeros'] ?? [];
$entradaEstrellas = $_POST['estrellas'] ?? [];
$entradaReintegro = $_POST['reintegro'] ?? '';
$errores = [];
$aciertos = null;

if ($enviado) {
    $numeros = validarGrupo($entradaNumeros, 5, 50);
    $estrellas = validarGrupo($entradaEstrellas, 2, 12);
    $reintegro = enteroEnRango($entradaReintegro, 0, 9);

    if ($fecha === null) {
        $errores[] = 'Introduce una fecha válida.';
    }
    if ($numeros === null) {
        $errores[] = 'Introduce cinco números distintos del 1 al 50.';
    }
    if ($estrellas === null) {
        $errores[] = 'Introduce dos estrellas distintas del 1 al 12.';
    }
    if ($reintegro === null) {
        $errores[] = 'Introduce un reintegro del 0 al 9.';
    }

    if ($errores === []) {
        try {
            $sorteo = buscarSorteo(abrirBD(), $fecha);
            if ($sorteo === null) {
                $errores[] = 'No hay sorteo para esa fecha.';
            } else {
                $apuesta = ['numeros' => $numeros, 'estrellas' => $estrellas, 'reintegro' => $reintegro];
                $aciertos = comprobarAciertos($apuesta, $sorteo);
            }
        } catch (RuntimeException $error) {
            error_log($error->getMessage());
            $errores[] = 'No se pudo consultar el sorteo. Revisa la conexión e importa euromillones.sql.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Comprobar apuesta</title>
<p><a href="10_generar_sorteo.php">Generar sorteo</a></p>
<h1>Comprobar apuesta</h1>
<form method="post">
    <p><label>Fecha <input type="date" name="fecha" value="<?= h($fecha ?? '') ?>" required></label></p>
    <fieldset>
        <legend>Cinco números distintos del 1 al 50</legend>
        <?php for ($i = 0; $i < 5; $i++): ?>
            <label>Número <?= $i + 1 ?>
                <input type="number" name="numeros[]" min="1" max="50" required
                    value="<?= h(valorCasilla($entradaNumeros, $i)) ?>">
            </label>
        <?php endfor; ?>
    </fieldset>
    <fieldset>
        <legend>Dos estrellas distintas del 1 al 12</legend>
        <?php for ($i = 0; $i < 2; $i++): ?>
            <label>Estrella <?= $i + 1 ?>
                <input type="number" name="estrellas[]" min="1" max="12" required
                    value="<?= h(valorCasilla($entradaEstrellas, $i)) ?>">
            </label>
        <?php endfor; ?>
    </fieldset>
    <p><label>Reintegro
        <input type="number" name="reintegro" min="0" max="9" required
            value="<?= h(is_string($entradaReintegro) ? $entradaReintegro : '') ?>">
    </label></p>
    <button type="submit">Comprobar</button>
</form>
<?php if ($errores !== []): ?>
    <ul>
        <?php foreach ($errores as $error): ?>
            <li><?= h($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($aciertos !== null): ?>
    <h2>Aciertos del <?= h($fecha) ?></h2>
    <p>Números acertados: <?= $aciertos['numeros'] ?> de 5.</p>
    <p>Estrellas acertadas: <?= $aciertos['estrellas'] ?> de 2.</p>
    <p>Reintegro: <?= $aciertos['reintegro'] ? 'Sí' : 'No' ?>.</p>
<?php endif; ?>
</html>
