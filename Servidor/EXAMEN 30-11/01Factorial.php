<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Factorial</title>
</head>
<?php
function calcularFactorial(string $factorial)
{
  $factorial = trim($factorial);

  if (!comprobarFactorial($factorial)) {
    echo "Eso no es una expresión factorial
    ";
    return false;
  }

  $numero_factorial = obtenerNumeroFactorial($factorial);
  $resultado = 1;

  for ($i = 1; $i <= $numero_factorial; $i++) {
    if ($i == $numero_factorial) {
      echo $i . " = ";
    } elseif ($i < $numero_factorial) {
      echo $i . " * ";
    }

    $resultado *= $i;
  }

  echo $resultado;
}

function comprobarFactorial(string $factorial)
{
  $factorial = trim($factorial);

  if ($factorial[strlen($factorial) - 1] != "!") {
    return false;
  }

  for ($i = 0; $i < strlen($factorial) - 1; $i++) {
    if (!is_numeric($factorial[$i])) {
      return false;
    }
  }

  return true;
}

function obtenerNumeroFactorial(string $factorial)
{
  $factorial = trim($factorial);
  $numero_factorial = str_replace("!", "", $factorial);

  if (!is_numeric($numero_factorial)) {
    return false;
  }

  return (int) $numero_factorial;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $entrada = $_POST['factorial'] ?? '';
  $factorial = is_string($entrada) ? trim($entrada) : '';

  if ($_POST["action"] == "mostrar") {
    if ($factorial === '') {
      echo "Introduce una expresión factorial";
    } else {
      calcularFactorial($factorial);
    }
  }

  if ($_POST["action"] == "ocultar") {
    header("Location: 01Factorial.php");
    exit;
  }
}

?>

<body>
  <h1>Calcular factorial</h1>
  <form method="post">
    <label for="factorial">Factorial</label>
    <input type="text" name="factorial" id="factorial">
    <br>
    <button type="submit" name="action" value="mostrar">Calcular</button>
    <button type="submit" name="action" value="ocultar">Ocultar</button>
  </form>

</body>

</html>