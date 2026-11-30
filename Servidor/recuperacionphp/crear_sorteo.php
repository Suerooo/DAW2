<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<?php
session_start();

function generarSorteo(DateTime $fecha): array
{
  $numeros = [];
  while (count($numeros) < 5) {
    $num = random_int(1, 50);
    if (!in_array($num, $numeros, true)) {
      $numeros[] = $num;
    }
  }
  sort($numeros);

  $estrellas = [];
  while (count($estrellas) < 2) {
    $num = random_int(1, 12);
    if (!in_array($num, $estrellas, true)) {
      $estrellas[] = $num;
    }
  }
  sort($estrellas);

  $reintegro = random_int(0, 9);

  return [
    "numeros" => $numeros,
    "estrellas" => $estrellas,
    "reintegro" => $reintegro,
    "fecha" => $fecha
  ];
}

function sorteoBBDD(array $sorteo, PDO $pdo)
{
  $sql = 'INSERT INTO sorteo (n1, n2, n3, n4, n5, e1, e2, reintegro, fecha)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';

  $consulta = $pdo->prepare($sql);
  $consulta->execute([
    ...$sorteo['numeros'],
    ...$sorteo['estrellas'],
    $sorteo['reintegro'],
    $sorteo['fecha']->format("Y-m-d")
  ]);
}

$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=euromillones;charset=utf8mb4';
$usuario = 'root';
$clave = "";

$pdo = new PDO($dsn, $usuario, $clave, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
]);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $entrada = $_POST['fecha'] ?? '';

  if (empty($entrada)) {
    $_SESSION["errores"][] = "El campo fecha es obligatorio";
  } else {
    $fecha = new DateTime($entrada);
    $sorteo = generarSorteo($fecha);
    sorteoBBDD($sorteo, $pdo);
  }
  header("Location: crear_sorteo.php");
  exit;
}
?>

<body>
  <?php if (!empty($_SESSION['sorteos'])): ?>
    <ul> NUMEROS:
      <?php foreach ($_SESSION['sorteos']["numeros"] as $numero): ?>
        <li><?= htmlspecialchars($numero) ?></li>
      <?php endforeach; ?>
    </ul>
    <ul> ESTRELLAS:
      <?php foreach ($_SESSION['sorteos']["estrellas"] as $estrella): ?>
        <li><?= htmlspecialchars($estrella) ?></li>
      <?php endforeach; ?>
    </ul>
    <ul> REINTEGRO:
      <li><?= htmlspecialchars($_SESSION['sorteos']["reintegro"]) ?></li>
    </ul>
    <ul> FECHA:
      <li><?= htmlspecialchars($_SESSION['sorteos']["fecha"]) ?></li>
    </ul>
    <?php unset($_SESSION['sorteos']); ?>
  <?php endif; ?>

  <?php if (!empty($_SESSION['errores'])): ?>
    <ul style="color: red;"> ERRORES:
      <?php foreach ($_SESSION['errores'] as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
    </ul>
    <?php unset($_SESSION['errores']); ?>
  <?php endif; ?>

  <form method="post">
    <label for="fecha">Fecha</label>
    <input type="date" name="fecha" id="fecha">
    <br>
    <button type="submit">Crear sorteo</button>
  </form>

  <a href="jugar_sorteo.php">Jugar sorteo</a>
</body>

</html>