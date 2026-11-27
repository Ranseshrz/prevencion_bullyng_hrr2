<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contacto</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<h1>Comparte un mensaje de apoyo</h1>
<form method="post">
<input type="text" name="nombre" placeholder="Tu nombre" required><br><br>
<textarea name="mensaje" placeholder="Escribe tu mensaje" required></textarea><br><br>
<button type="submit">Enviar</button>
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  echo "<p>Gracias " . htmlspecialchars($_POST['nombre']) . ", tu mensaje fue recibido.</p>";
}
?>
<br><a href="index.php">Volver</a>
</body>
</html>
