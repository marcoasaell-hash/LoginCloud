<?php
session_start();

if (isset($_POST["salir"])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

require "cone.php";

$mensaje = "";

if (isset($_GET["registro"])) {
    $mensaje = "Usuario registrado correctamente.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $password = $_POST["password"];

    $sql = $conexion->prepare(
        "SELECT id, nombre, password
        FROM usuarios WHERE nombre = ?"
    );

    $sql->bind_param("s", $nombre);
    $sql->execute();

    $resultado = $sql->get_result();
    $usuario = $resultado->fetch_assoc();

    if ($usuario &&
        password_verify($password, $usuario["password"])) {

        session_regenerate_id(true);
        $_SESSION["usuario"] = $usuario["nombre"];

        header("Location: login.php");
        exit;
    } else {
        $mensaje = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LoginCloud</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="contenedor">
    <div class="logo">☁ LoginCloud</div>

    <?php if (isset($_SESSION["usuario"])): ?>

        <h1>Bienvenido</h1>

        <p>
        <?= htmlspecialchars($_SESSION["usuario"]) ?>
        </p>

        <p>Inicio de sesión exitoso.</p>

        <form method="POST">
            <button name="salir">Cerrar sesión</button>
        </form>

    <?php else: ?>

        <h1>Bienvenido</h1>
        <p>Inicia sesión en tu cuenta</p>

        <form method="POST">
            <input type="text" name="nombre"
            placeholder="Nombre de usuario" required>

            <input type="password" name="password"
            placeholder="Contraseña" required>

            <button type="submit">Iniciar sesión</button>
        </form>

        <p><?= htmlspecialchars($mensaje) ?></p>

        <a href="registro.php">¿No tienes cuenta? Regístrate</a>

    <?php endif; ?>

    <footer>MariaDB Cloud | SSL/TLS</footer>
</div>

</body>
</html>