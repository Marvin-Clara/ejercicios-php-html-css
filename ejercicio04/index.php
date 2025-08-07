<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Ejercicio 4</title>
</head>
<body>
<form method="POST">
    <label for="numero">Ingresa un número entero:</label><br>
    <input type="number" name="numero" id="numero" required><br><br>

    <button type="submit">Verificar</button>

    <div class="resultado">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $numero = intval($_POST["numero"]);

            if ($numero % 2 == 0) {
                echo "<p class='par'>El número $numero es par.</p>";
            } else {
                echo "<p class='impar'>El número $numero es impar.</p>";
            }
        }
        ?>
    </div>
</form>
</body>
</html>