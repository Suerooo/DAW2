<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mostrar Pedidos</title>
</head>
<?php
function mostrarPedidos(PDO $pdo)
{
  $consulta = $pdo->prepare('SELECT * FROM pedidos');
  $consulta->execute();
  $pedidos = $consulta->fetchAll(PDO::FETCH_ASSOC);

  if ($pedidos === false) {
    echo 'No hay sorteo para esa fecha.';
  } else {
    foreach ($pedidos as $pedido) {
      echo "Pedido ID: " . $pedido["IDPedido"] . "<br>";
      echo "Precio: " . $pedido["Precio"] . " Gastos de envío: " . $pedido["GastosEnvio"] . "<br><br>";
    }
  }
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
  if ($_POST["action"] == "mostrar") {
    mostrarPedidos($pdo);
  }

  if ($_POST["action"] == "ocultar") {
    header("Location: 05MostrarPedidos.php");
    exit;
  }
}
?>

<body>
  <h1>Mostrar Pedidos</h1>
  <form method="post">
    <button type="submit" name="action" value="mostrar">Mostrar</button>
    <button type="submit" name="action" value="ocultar">Ocultar</button>
  </form>
</body>

</html>