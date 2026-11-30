<?php
// Parte 1. Validar fecha -> generar números -> guardar -> recuperar y mostrar.
// El INSERT preparado está en apoyo/sorteos_bd.php.

declare(strict_types=1);

require_once __DIR__ . '/apoyo/euromillones.php';
require_once __DIR__ . '/apoyo/sorteos_bd.php';

$fecha = hoyEnCanarias();
$sorteo = null;
$mensaje = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $fecha = validarFecha($_POST['fecha'] ?? null);
    if ($fecha === null) {
        $mensaje = 'Introduce una fecha válida.';
    } else {
        try {
            $pdo = abrirBD();
            guardarSorteo($pdo, $fecha, generarSorteo());
            // Muestra la fila guardada, incluso si ya había un sorteo en esa fecha.
            $sorteo = buscarSorteo($pdo, $fecha);
        } catch (RuntimeException $error) {
            error_log($error->getMessage());
            $mensaje = 'No se pudo guardar el sorteo. Revisa la conexión e importa euromillones.sql.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Generador de sorteos</title>
<p><a href="11_comprobar_apuesta.php">Comprobar apuesta</a></p>
<h1>Generar sorteo</h1>
<form method="post">
    <label>Fecha <input type="date" name="fecha" value="<?= h($fecha ?? '') ?>" required></label>
    <button type="submit">Generar y guardar</button>
</form>
<?php if ($mensaje !== null): ?>
    <p><?= h($mensaje) ?></p>
<?php elseif ($sorteo !== null): ?>
    <h2>Sorteo del <?= h($fecha) ?></h2>
    <p>Números: <?= h(implode(', ', $sorteo['numeros'])) ?></p>
    <p>Estrellas: <?= h(implode(', ', $sorteo['estrellas'])) ?></p>
    <p>Reintegro: <?= $sorteo['reintegro'] ?></p>
<?php endif; ?>
</html>
