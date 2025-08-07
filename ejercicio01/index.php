<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>EJERCICIO 1</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="formulario">
    <h2>¿Eres mayor o menor de edad?</h2>
    <form method="POST">
      <label for="edad">Introduce tu edad:</label>
      <input type="number" name="edad" id="edad" required>
      <button type="submit">Enviar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
      $edad = (int) $_POST["edad"];
      if ($edad >= 18) {
        echo "<p class='mayor'>Eres mayor de edad.</p>";
      } else {
        echo "<p class='menor'>Eres menor de edad.</p>";
      }
    }
    ?>
  </div>
</body>
</html>