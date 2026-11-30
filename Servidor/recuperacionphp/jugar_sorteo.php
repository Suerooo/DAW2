<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<?php
function validarFormulario() {
  
}

?>
<body>
  
  <?php if (!empty($_SESSION['errores'])): ?>
    <ul style="color: red;">
      <?php foreach ($_SESSION['errores'] as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
    </ul>
    <?php unset($_SESSION['errores']); ?>
  <?php endif; ?>
  
  <form method="post">
    <label>Numero 1 <input name="n1" required></label>
    <br>
    <label>Numero 2 <input name="n2" required></label>
    <br>
    <label>Numero 3 <input name="n3" required></label>
    <br>
    <label>Numero 4 <input name="n4" required></label>
    <br>
    <label>Numero 5 <input name="n5" required></label>
    <br>
    <label>Estrella 1 <input name="e1" required></label>
    <br>
    <label>Estrella 2 <input name="e2" required></label>
    <br>
    <label>Reintegro <input name="reintegro" required></label>
    <br>
    <button type="submit">Enviar</button>
  </form>
  
  <a href="crear_sorteo.php">Crear sorteo</a>
</body>

</html>