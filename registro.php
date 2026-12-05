<?php
require "cone.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $paterno = trim($_POST["apellido_paterno"]);
    $materno = trim($_POST["apellido_materno"]);
    $clave = $_POST["password"];

    if (!$nombre || !$paterno || !$materno ||
        strlen($clave) < 8 || strlen($clave) > 72) {
        $mensaje = "Completa los campos correctamente.";
    } else {
        $password = password_hash($clave, PASSWORD_BCRYPT);

        try {
            $sql = $conexion->prepare(
                "INSERT INTO usuarios
                (nombre, apellido_paterno, apellido_materno, password)
                VALUES (?, ?, ?, ?)"
            );

            $sql->bind_param(
                "ssss", $nombre, $paterno, $materno, $password
            );

            $sql->execute();
            header("Location: login.php?registro=ok");
            exit;

        } catch (mysqli_sql_exception $e) {
            $mensaje = $e->getCode() == 1062
                ? "El usuario ya existe."
                : "No se pudo completar el registro.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro | LoginCloud</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="contenedor">
    <div class="logo">☁ LoginCloud</div>

    <h1>Crear cuenta</h1>
    <p>Completa tus datos para registrarte</p>

    <form method="POST">
        <input type="text" name="nombre"
        placeholder="Nombre" maxlength="100" required>

        <input type="text" name="apellido_paterno"
        placeholder="Apellido paterno" maxlength="100" required>

        <input type="text" name="apellido_materno"
        placeholder="Apellido materno" maxlength="100" required>

        <input type="password" name="password"
        placeholder="Contraseña" minlength="8"
        maxlength="72" required>

        <button type="submit">Registrarme</button>
    </form>

    <p><?= htmlspecialchars($mensaje) ?></p>

    <a href="login.php">Ya tengo una cuenta</a>
</div>

</body>
</html>