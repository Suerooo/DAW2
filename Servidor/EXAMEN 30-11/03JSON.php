<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JSON</title>
</head>
<?php
session_start();

if (!isset($_SESSION["json"])) {
  $_SESSION["json"] = "";
}

function guardarJSON(string $texto)
{
  $entrada = [
    "Texto" => $texto,
    "Fecha y hora" => new DateTime("now")
  ];

  $entrada_JSON = json_encode($entrada);
  $_SESSION["json"] = $_SESSION["json"] . $entrada_JSON;
}

function mostrarJSON()
{
  echo $_SESSION["json"];
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $entrada = $_POST['texto'] ?? '';
  $texto = is_string($entrada) ? trim($entrada) : '';

  if ($_POST["action"] == "guardar") {
    guardarJSON($texto);
  }

  if ($_POST["action"] == "mostrar") {
    mostrarJSON();
  }

  if ($_POST["action"] == "ocultar") {
    header("Location: 03JSON.php");
    exit;
  }
}
?>

<body>
  <h1>Guardar texto</h1>
  <form method="post">
    <label for="texto">texto</label>
    <input type="text" name="texto" id="texto">
    <br>
    <button type="submit" name="action" value="guardar">Guardar</button>
    <button type="submit" name="action" value="mostrar">Mostrar</button>
    <button type="submit" name="action" value="ocultar">Ocultar</button>
  </form>
</body>


</html>