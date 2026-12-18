<?php

require 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $gmail = trim($_POST["gmail"]);
    $contrasena = $_POST["contrasena"];

    if (
        empty($nombre) ||
        empty($gmail) ||
        empty($contrasena)
    ) {

        $mensaje = "Por favor, completa todos los campos.";

    } elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "El gmail ingresado no es válido.";

    } else {

        try {

            $verificar = $conexion->prepare(
                "SELECT id_usuario
                FROM usuarios
                WHERE gmail = ?"
            );

            $verificar->execute([$gmail]);

            if ($verificar->rowCount() > 0) {

                $mensaje = "Este gmail ya está registrado.";

            } else {

                $hash = password_hash(
                    $contrasena,
                    PASSWORD_BCRYPT
                );

                $insertar = $conexion->prepare(
                    "INSERT INTO usuarios
                    (
                        nombre,
                        gmail,
                        contrasena
                    )
                    VALUES
                    (?, ?, ?)"
                );

                $insertar->execute([
                    $nombre,
                    $gmail,
                    $hash
                ]);

                header("Location: login.php");
                exit();
            }

        } catch(PDOException $e) {

            $mensaje = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registro</title>

    <link rel="stylesheet" href="estilo.css">

</head>

<body>

<div class="login-container">

    <h2>Crear Cuenta</h2>

    <?php if(!empty($mensaje)): ?>

        <div class="error-box">
            <?php echo $mensaje; ?>
        </div>

    <?php endif; ?>

    <form action="register.php" method="POST">

        <div class="input-group">

            <input
                type="text"
                name="nombre"
                placeholder="Nombre"
                required>

        </div>

        <div class="input-group">

            <input
                type="email"
                name="gmail"
                placeholder="Gmail"
                required>

        </div>

        <div class="input-group">

            <input
                type="password"
                name="contrasena"
                placeholder="Contraseña"
                required>

        </div>

        <button type="submit">
            Registrarse
        </button>

        <button
            type="button"
            class="btn-signup"
            onclick="window.location.href='login.php';">

            Iniciar Sesión

        </button>

    </form>

</div>

</body>
</html>