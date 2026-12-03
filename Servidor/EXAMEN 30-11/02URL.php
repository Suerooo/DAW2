<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>URL</title>
</head>
<?php

function segmentarURL(string $url)
{
  if (!is_string($url)) {
    echo "Introduce un url válido";
    return false;
  }

  $pos_subdominio = stripos($url, ".");
  $subdominio = substr($url, 0, $pos_subdominio);

  $pos_dominio = stripos($url, ".", $pos_subdominio + 1);
  $dominio = substr($url, $pos_subdominio + 1, ($pos_dominio - $pos_subdominio) - 1);

  $pos_dominio_superior = stripos($url, "/", $pos_dominio + 1);
  $dominio_superior = substr($url, $pos_dominio + 1, ($pos_dominio_superior - $pos_dominio) - 1);

  if (str_contains($url, "?")) {
    $pos_ruta = stripos($url, "?", $pos_dominio_superior + 1);
    $ruta = substr($url, $pos_dominio_superior + 1, ($pos_ruta - $pos_dominio_superior) - 1);

    $param = substr($url, $pos_ruta + 1);
  } else {
    $ruta = substr($url, $pos_dominio_superior + 1);

    $param = "";
  }

  return [
    "Subdominio" => $subdominio,
    "Dominio" => $dominio,
    "TLD" => $dominio_superior,
    "Ruta" => $ruta,
    "Parametros" => $param
  ];
}

function mostrarDetallesURL(string $url)
{
  $url_array = segmentarURL($url);

  foreach ($url_array as $key => $value) {
    echo $key . ": " . $value . "<br>";
  }
}

/*
EJEMPLOS
mostrarDetallesURL("www.example.com/docs/example3.php?nav=2&lang=en");
mostrarDetallesURL("www.test.es/DAW2/Servidor/EXAMEN%2030-11/02URL.php"); 
*/

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $entrada = $_POST['url'] ?? '';
  $url = is_string($entrada) ? trim($entrada) : '';

  if ($_POST["action"] == "mostrar") {
    if ($url === '') {
      echo "Introduce un url válido";
    } else {
      mostrarDetallesURL($url);
    }
  }

  if ($_POST["action"] == "ocultar") {
    header("Location: 02URL.php");
    exit;
  }
}
?>

<body>
  <h1>Mostrar detalles URL</h1>
  <form method="post">
    <label for="url">URL</label>
    <input type="text" name="url" id="url">
    <br>
    <button type="submit" name="action" value="mostrar">Mostrar</button>
    <button type="submit" name="action" value="ocultar">Ocultar</button>
  </form>
</body>


</html>