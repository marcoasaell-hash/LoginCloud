<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv("DB_HOST");
$port = (int)(getenv("DB_PORT") ?: 4018);
$usuario = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$base_datos = getenv("DB_NAME");

try {
    $conexion = mysqli_init();

    $conexion->ssl_set(NULL, NULL, NULL, NULL, NULL);
    $conexion->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);

    $conexion->real_connect(
        $host,
        $usuario,
        $password,
        $base_datos,
        $port,
        NULL,
        MYSQLI_CLIENT_SSL
    );

    $conexion->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die("Error de conexión a la base de datos.");
}
?>