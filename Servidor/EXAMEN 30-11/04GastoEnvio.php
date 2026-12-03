<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gasto envío</title>
</head>
<?php

function calcularGastosEnvio(float $precio)
{
  if (!is_numeric($precio)) {
    echo "Introduce un precio valido";
    return false;
  }

  $gastos_envio = 0;

  if ($precio >= 200) {
    $gastos_envio = 0;
  } elseif ($precio < 100) {
    $gastos_envio = 30;
  } else {
    $gastos_envio = 30 + ((5 / 100) * $precio);
  }

  return $gastos_envio;
}

function guardarPedidoBBDD(float $precio, float $gastos_envio, PDO $pdo)
{
  $sql = "INSERT INTO pedidos (Precio, GastosEnvio)
          VALUES (?, ?)";

  $consulta = $pdo->prepare($sql);
  $consulta->execute([$precio, $gastos_envio]);
}

$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=examenut2dsw;charset=utf8mb4';
$usuario = 'root';
$clave = '';

$pdo = new PDO($dsn, $usuario, $clave, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
]);


if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $entrada = $_POST['precio'] ?? '';
  $precio = is_numeric($entrada) ? trim($entrada) : '';

  if ($_POST["action"] == "mostrar") {
    if ($precio === '') {
      echo "Introduce un precio válido";
    } else {
      $gastos_envio = calcularGastosEnvio($precio);
      echo "Gastos de envio:" . $gastos_envio;
      guardarPedidoBBDD($precio, $gastos_envio, $pdo);
    }
  }

  if ($_POST["action"] == "ocultar") {
    header("Location: 04GastoEnvio.php");
    exit;
  }
}
?>

<body>
  <h1>Calcular gasto de envio</h1>
  <form method="post">
    <label for="precio">Precio</label>
    <input type="text" name="precio" id="precio">
    <br>
    <button type="submit" name="action" value="mostrar">Calcular</button>
    <button type="submit" name="action" value="ocultar">Ocultar</button>
  </form>
</body>

</html>